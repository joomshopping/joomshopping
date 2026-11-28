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
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die();

class CountriesController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $urlEditParamId = 'country_id';
    
    function init(){
        HelperAdmin::checkAccessController("countries");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
        $app = Factory::getApplication();
		$context = "jshoping.list.admin.countries";
        $limit = $app->getUserStateFromRequest( $context.'limit', 'limit', $app->getCfg('list_limit'), 'int' );
        $limitstart = $app->getUserStateFromRequest( $context.'limitstart', 'limitstart', 0, 'int' );
        $ifilter = $app->getUserStateFromRequest($context.'filter', 'filter', [], 'array');
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "ordering", 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', "asc", 'cmd');

        $filters = [];
        $_publish = SelectOptions::getPublishFilterValue($ifilter['publish'] ?? 0);
        if (isset($_publish)) {
            $filters['publish'] = $_publish;
        }
        if ($ifilter['text_search'] ?? '') {
            $filters['text_search'] = $ifilter['text_search'];
        }
		$countries = JSFactory::getModel("countries");
        $total = $countries->getCountItems($filters);
        $pageNav = new Pagination($total, $limitstart, $limit);		
        $rows = $countries->getListItems(
            $filters, 
            ['order' => $filter_order, 'dir' => $filter_order_Dir], 
            ['limitstart' =>$pageNav->limitstart, 'limit' => $pageNav->limit], 
            ['orderConfig' => 0]
        );
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);

		$view = $this->getView("countries", 'html');
        $view->setLayout("list");
        $view->trash_view = (($ifilter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);
        $view->set('pageNav', $pageNav);
        $view->set('filter', $filterinput['publish']);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->ifilter = $ifilter;
        $view->filterinput = $filterinput;
        $view->text_search = $ifilter['text_search'] ?? '';
        $view->tmp_html_start = "";
        $view->tmp_html_filter = "";
        $view->tmp_html_filter_end = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayCountries', array(&$view));
		$view->displayList(); 
    }
    
   	function edit() {
        Factory::getApplication()->input->set('hidemainmenu', true);
		$country_id = $this->input->getInt("country_id");
		$country = JSFactory::getTable('country');
		$country->load($country_id);
        if (!$country_id){
            $country->country_publish = 1;
        }
		$lists['order_countries'] = HTMLHelper::_('select.genericlist', SelectOptions::getCountryOrdering(), 'ordering','class="inputbox form-select"','ordering','name', $country->ordering);
        
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;        
        
		$edit = ($country_id)?($edit = 1):($edit = 0);                
        
        OutputFilter::objectHTMLSafe($country, ENT_QUOTES);

		$view=$this->getView("countries", 'html');
        $view->setLayout("edit");		
        $view->set('country', $country); 
        $view->set('lists', $lists);       
        $view->set('edit', $edit);
        $view->set('languages', $languages);
        $view->set('etemplatevar', '');
        $view->set('multilang', $multilang);
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditCountries', array(&$view));
		$view->displayEdit();
	}

}