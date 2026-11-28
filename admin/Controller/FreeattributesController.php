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
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die();

class FreeAttributesController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $nameModel = 'freeattribut';
    
    function init(){
        HelperAdmin::checkAccessController("freeattributes");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.freeattributes";
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "ordering", 'cmd');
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
        
    	$freeattributes = JSFactory::getModel("freeattribut");    	
        $rows = $freeattributes->getListItems($filter, ['order' => $filter_order, 'dir' => $filter_order_Dir]);

        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);

        $view = $this->getView("freeattributes", 'html');
        $view->setLayout("list");
        $view->trash_view = (($ifilter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->ifilter = $ifilter;
        $view->filterinput = $filterinput;
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";        
        $app->triggerEvent('onBeforeDisplayFreeAttributes', array(&$view));
        $view->displayList();
    }
	
    function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $id = $this->input->getInt("id");
	
        $attribut = JSFactory::getTable('freeattribut');
        $attribut->load($id);
        if (!$id){
            $attribut->publish = 1;
        }

        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;
        
        OutputFilter::objectHTMLSafe($attribut, ENT_QUOTES);		

        $view = $this->getView("freeattributes", 'html');
        $view->setLayout("edit");
        $view->set('attribut', $attribut);
        $view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->set('etemplatevar', '');
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent( 'onBeforeEditFreeAtribut', array(&$view, &$attribut) );
        $view->displayEdit();
	}
	
}