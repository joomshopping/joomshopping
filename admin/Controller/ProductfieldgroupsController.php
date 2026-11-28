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
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die;

class ProductFieldGroupsController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);

    function init(){
        HelperAdmin::checkAccessController("productfieldgroups");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
        $app = Factory::getApplication();
        $context = "jshoping.list.admin.productfieldgroups";
        $ifilter = $app->getUserStateFromRequest($context.'filter', 'filter', [], 'array');
        $filter = [];
        $_publish = SelectOptions::getPublishFilterValue($ifilter['publish'] ?? 0);
        if (isset($_publish)) {
            $filter['publish'] = $_publish;
        }
        $_productfieldgroups = JSFactory::getModel("productfieldgroups");
        $rows = $_productfieldgroups->getListItems($filter);
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(1, 1), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);

        $view = $this->getView("product_field_groups", 'html');
        $view->setLayout("list");
        $view->trash_view = (($ifilter['publish'] ?? 0) == 3);
        $view->set('rows', $rows);
        $view->set('ifilter', $ifilter);
        $view->set('filterinput', $filterinput);

        $view->tmp_html_start = '';
        $view->tmp_html_filter = '';
        $view->tmp_html_filter_end = '';
        $view->tmp_html_end = '';
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayProductsFieldGroups', array(&$view));
        $view->displayList();
    }

    function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $id = $this->input->getInt("id");
        $productfieldgroup = JSFactory::getTable('productfieldgroup');
        $productfieldgroup->load($id);
        if (!$id){
            $productfieldgroup->publish = 1;
        }

        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $multilang = count($languages)>1;

        $view = $this->getView("product_field_groups", 'html');
        $view->setLayout("edit");
        OutputFilter::objectHTMLSafe($productfieldgroup, ENT_QUOTES);
        $view->set('row', $productfieldgroup);
        $view->set('languages', $languages);
        $view->set('multilang', $multilang);
        $view->tmp_html_start = '';
        $view->tmp_html_end = '';
        $view->etemplatevar = '';
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditProductFieldGroups', array(&$view));
        $view->displayEdit();
    }

    function back(){
        $this->setRedirect("index.php?option=com_jshopping&controller=productfields");
    }

}