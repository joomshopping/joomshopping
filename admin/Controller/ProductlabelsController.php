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
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die();

class ProductLabelsController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $modelSaveItemFileName = 'image';
    
    function init(){
        HelperAdmin::checkAccessController("productlabels");
        HelperAdmin::addSubmenu("other");
    }

	function display($cachable = false, $urlparams = false){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.productlabels";
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "name", 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', "asc", 'cmd');
        $filter = array_filter($app->getUserStateFromRequest($context.'filter', 'filter', [], 'array'));
        $mfilter = $filter;
        unset($mfilter['publish']);
        $_publish = SelectOptions::getPublishFilterValue($filter['publish'] ?? 0);
        if (isset($_publish)) {
            $mfilter['publish'] = $_publish;
        }
        
		$_productLabels = JSFactory::getModel("productlabels");
		$rows = $_productLabels->getListItems($mfilter, ['order' => $filter_order, 'dir' => $filter_order_Dir]);
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $filter['publish'] ?? 0);
        
		$view = $this->getView("product_labels", 'html');
        $view->setLayout("list");		
        $view->trash_view = (($filter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);
        $view->set('filterinput', $filterinput);
        $view->set('config', $jshopConfig);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->filter = $filter;
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayProductLabels', array(&$view));		
		$view->displayList();
	}
	
	function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $jshopConfig = JSFactory::getConfig();
		$id = $this->input->getInt("id");
		$productLabel = JSFactory::getTable('productlabel');
		$productLabel->load($id);
		$edit = ($id)?(1):(0);
        if (!$id){
            $productLabel->publish = 1;
        }
		$_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;
        OutputFilter::objectHTMLSafe($productLabel, ENT_QUOTES);

		$view = $this->getView("product_labels", 'html');
        $view->setLayout("edit");
        $view->set('productLabel', $productLabel);
        $view->set('config', $jshopConfig);
        $view->set('edit', $edit);
		$view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->set('etemplatevar', '');
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditProductLabels', array(&$view));
		$view->displayEdit();
	}
    
    function delete_foto(){
        $jshopConfig = JSFactory::getConfig();
        $id = $this->input->getInt("id");
        $productLabel = JSFactory::getTable('productlabel');
        $productLabel->load($id);
        @unlink($jshopConfig->image_labels_path."/".Helper::getSafeFileName($productLabel->image));
        $productLabel->image = "";
        $productLabel->store();
        die();               
    }

}