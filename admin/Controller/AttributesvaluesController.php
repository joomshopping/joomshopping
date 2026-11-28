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
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die();

class AttributesValuesController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $nameModel = 'attributvalue';
    protected $modelSaveItemFileName = 'image';

    function init(){
        HelperAdmin::checkAccessController("attributesvalues");
        HelperAdmin::addSubmenu("other");
    }
    
    public function getUrlListItems(){
        $attr_id = $this->input->getInt("attr_id");
        return "index.php?option=com_jshopping&controller=".$this->getNameController()."&attr_id=".$attr_id;
    }
    
    public function getUrlEditItem($id = 0){
        $attr_id = $this->input->getInt("attr_id");    
        return "index.php?option=com_jshopping&controller=".$this->getNameController()."&task=edit&attr_id=".$attr_id."&value_id=".$id;
    }

    function display($cachable = false, $urlparams = false){
		$attr_id = $this->input->getInt("attr_id");
        $jshopConfig = JSFactory::getConfig();
        
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.attr_values";
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "value_ordering", 'cmd');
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
        
		$attributValues = JSFactory::getModel("attributvalue");
		$rows = $attributValues->getListItems($filter, ['order' => $filter_order, 'dir' => $filter_order_Dir], [], ['attr_id' => $attr_id, 'calculate_product_count' => 1]);
	    // foreach ($rows as $k => $row) {
		//     $rows[$k]->count_products = $attributValues->getProductCount($attr_id, $row->value_id);
	    // }
		$attribut = JSFactory::getModel("attribut");
		$attr_name = $attribut->getNameAttribut($attr_id);
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);
        $filterinput['used'] = HTMLHelper::_('select.genericlist', SelectOptions::getUsed(), 'filter[used]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['used'] ?? 0);

		$view = $this->getView("attributesvalues", 'html');
        $view->setLayout("list");
        $view->trash_view = (($ifilter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);        
        $view->set('attr_id', $attr_id);
        $view->set('config', $jshopConfig);
        $view->set('attr_name', $attr_name);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->ifilter = $ifilter;
        $view->filterinput = $filterinput;
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayAttributesValues', array(&$view));
		$view->displayList(); 
	}
	
	function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
		$value_id = $this->input->getInt("value_id");
		$attr_id = $this->input->getInt("attr_id");
        
		$jshopConfig = JSFactory::getConfig();	
        
        $attributValue = JSFactory::getTable('attributValue');
        $attributValue->load($value_id);
        if (!$value_id){
            $attributValue->publish = 1;
        }

        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;	
        
        OutputFilter::objectHTMLSafe($attributValue, ENT_QUOTES);
		
		$view = $this->getView("attributesvalues", 'html');
        $view->setLayout("edit");		
        $view->set('attributValue', $attributValue);        
        $view->set('attr_id', $attr_id);        
        $view->set('config', $jshopConfig);
        $view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->set('etemplatevar', '');
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditAtributesValues', array(&$view));
		$view->displayEdit();
	}
    
    function back(){
        $this->setRedirect("index.php?option=com_jshopping&controller=attributes");
    }
    
    function delete_foto(){
        $id = $this->input->getInt("id");
        $this->getAdminModel()->deleteFoto($id);
        die();               
    }
    
    public function clear_double() {
        $attr_id = $this->input->getInt("attr_id");
        $model = JSFactory::getModel('attributvalue');
        if ($model->clearDoubleValues($attr_id)) {
            JSError::raiseMessage(100, Text::_('JSHOP_DATA_SUCC_UPDATED'));
        }
        $this->setRedirect("index.php?option=com_jshopping&controller=attributesvalues&attr_id=".$attr_id);
    }

    protected function getOrderWhere(){
        $attr_id = $this->input->getInt("attr_id");
        return 'attr_id='.(int)$attr_id;
    }
    
    protected function getSaveOrderWhere(){
        $field_id = $this->input->getInt("attr_id");
        return 'attr_id='.(int)$field_id;
    }

}