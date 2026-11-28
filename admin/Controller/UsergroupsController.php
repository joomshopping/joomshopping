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
defined('_JEXEC') or die;

class UserGroupsController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);
    
    protected $urlEditParamId = 'usergroup_id';
    
    function init(){
        HelperAdmin::checkAccessController("usergroups");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.usergroups";
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "usergroup_id", 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', "asc", 'cmd');
        $filter = array_filter($app->getUserStateFromRequest($context.'filter', 'filter', [], 'array'));
        $mfilter = $filter;
        unset($mfilter['publish']);
        $_publish = SelectOptions::getPublishFilterValue($filter['publish'] ?? 0);
        if (isset($_publish)) {
            $mfilter['publish'] = $_publish;
        }

		$usergroups = JSFactory::getModel("usergroups");
		$rows = $usergroups->getListItems($mfilter, ['order' => $filter_order, 'dir' => $filter_order_Dir]);
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $filter['publish'] ?? 0);

        $view = $this->getView("usergroups", 'html');
        $view->setLayout("list");
        $view->trash_view = (($filter['publish'] ?? 0) == 3);
        $view->set("rows", $rows);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->filter = $filter;
        $view->filterinput = $filterinput;
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayUserGroups', array(&$view));
        $view->displayList();
    }

	function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
		$usergroup_id = $this->input->getInt("usergroup_id");
		$usergroup = JSFactory::getTable('usergroup');
		$usergroup->load($usergroup_id);
        if (!$usergroup_id){
            $usergroup->publish = 1;
        }
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;

        $edit = ($usergroup_id) ? 1 : 0;
        OutputFilter::objectHTMLSafe($usergroup, ENT_QUOTES, "usergroup_description");

		$view = $this->getView("usergroups", 'html');
        $view->setLayout("edit");
        $view->set("usergroup", $usergroup);
        $view->set('etemplatevar', '');
        $view->set('edit', $edit);
        $view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditUserGroups', array(&$view));
        $view->displayEdit();
	}

}