<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Controller;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die();

class AttributesController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $nameModel = 'attribut';
    protected $urlEditParamId = 'attr_id';
    
    function init(){
        HelperAdmin::checkAccessController("attributes");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.attributes";
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "A.attr_ordering", 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', "asc", 'cmd');
        $ifilter = $app->getUserStateFromRequest($context.'filter', 'filter', [], 'array');
        $filter = [];
        if ($ifilter['text_search'] ?? '') {
            $filter['text_search'] = $ifilter['text_search'];
        }
        $_publish = SelectOptions::getPublishFilterValue($ifilter['publish'] ?? 0);
        if (isset($_publish)) {
            $filter['publish'] = $_publish;
        }
        if ($ifilter['used'] ?? 0) {
            $filter['used'] = $ifilter['used'] % 2;
        }

    	$attributes = JSFactory::getModel("attribut");
    	$attributesvalue = JSFactory::getModel("attributvalue");
        $rows = $attributes->getListItems($filter, ['order' => $filter_order, 'dir' => $filter_order_Dir], [], ['calculate_product_count' => 1]);
        $jshopConfig = JSFactory::getConfig();
        foreach($rows as $key => $value){
            $values = $attributesvalue->getListItems([], [], [], ['attr_id' => $rows[$key]->attr_id]);
            $rows[$key]->count_values = count($values);
            $rows[$key]->values = HelperAdmin::getListValuesText(array_column($values, 'name'), $jshopConfig->admin_display_attribute_values_in_list_max, $jshopConfig->admin_display_values_in_list_show_first, $jshopConfig->admin_display_values_in_list_name_length);
        }
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);
        $filterinput['used'] = HTMLHelper::_('select.genericlist', SelectOptions::getUsed(), 'filter[used]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['used'] ?? 0);

        $view = $this->getView("attributes", 'html');
        $view->setLayout("list");
        $view->trash_view = (($ifilter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->ifilter = $ifilter;
        $view->filterinput = $filterinput;
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $app->triggerEvent('onBeforeDisplayAttributes', array(&$view));
        $view->displayList();
    }

    function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $attr_id = $this->input->getInt("attr_id");
        $attribut = JSFactory::getTable('attribut');
        $attribut->load($attr_id);
        if (!$attr_id) {
            $attribut->required = 1;
            $attribut->publish = 1;
        }
        if (!$attribut->independent){
            $attribut->independent = 0;
        }
        if (!isset($attribut->allcats)){
            $attribut->allcats = 1;
        }
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;

        $type_attribut = HTMLHelper::_('select.genericlist', SelectOptions::getAttributeType(), 'attr_type','class = "inputbox form-select"','attr_type_id','attr_type',$attribut->attr_type);
        $dependent_attribut = HTMLHelper::_('select.radiolist', SelectOptions::getAttributeDependent(), 'independent','class = "inputbox form-control"','id','name', $attribut->independent);
        $lists['allcats'] = HTMLHelper::_('select.radiolist', SelectOptions::getAttributeShowCategory(), 'allcats','onclick="jshopAdmin.PFShowHideSelectCats()"','id','value', $attribut->allcats);
        $categories_selected = $attribut->getCategorys();
        $lists['categories'] = HTMLHelper::_('select.genericlist', SelectOptions::getCategories(0), 'category_id[]','class="inputbox form-select" size="10" multiple = "multiple"','category_id','name', $categories_selected);
        $groups = SelectOptions::getAttributeGroups();
        if ($attribut->group && !in_array($attribut->group, array_column($groups, 'id'))){
            // the current group is in the trash - keep it in the select, otherwise the attribute loses its group on save
            $_group = JSFactory::getTable('attributesgroup');
            $_group->load($attribut->group);
            if ($_group->id){
                $groups[] = HTMLHelper::_('select.option', $_group->id, $_group->getName().' ('.Text::_('JTRASHED').')', 'id', 'name');
            }
        }
        $lists['group'] = HTMLHelper::_('select.genericlist', $groups,'group','class="inputbox form-select"','id','name', $attribut->group);
        
        OutputFilter::objectHTMLSafe($attribut, ENT_QUOTES);
	    
        $view = $this->getView("attributes", 'html');
        $view->setLayout("edit");
        $view->set('attribut', $attribut);
        $view->set('type_attribut', $type_attribut);
        $view->set('dependent_attribut', $dependent_attribut);
        $view->set('etemplatevar', '');    
        $view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->set('lists', $lists);
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditAtribut', array(&$view, &$attribut));
        $view->displayEdit();		
    }
    
    function addgroup(){
        $this->setRedirect("index.php?option=com_jshopping&controller=attributesgroups");
    }

}