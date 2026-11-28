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
use Joomla\CMS\Session\Session;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die();

class ShippingExtPriceController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);

    function init(){
        HelperAdmin::checkAccessController("shippingextprice");
        HelperAdmin::addSubmenu("other");
    }

    function display($cachable = false, $urlparams = false){
		$shippings = JSFactory::getModel("shippingextprice");
		$rows = $shippings->getListItems();

		$view = $this->getView("shippingext", 'html');
        $view->setLayout("list");
		$view->set('rows', $rows);

		$view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayShippingExtPrices', array(&$view));
		$view->displayList();
	}

	function edit() {
        Factory::getApplication()->input->set('hidemainmenu', true);
		$id = $this->input->getInt("id");
        $row = JSFactory::getTable('shippingext');
        $row->load($id);

        if (!$row->exec) {
            JSError::raiseError( 404, "Error load ShippingExt");
        }

        $shippings_conects = $row->getShippingMethod();

        $shippings = JSFactory::getModel("shippings");
        // with the trash: the saved settings of trashed shippings must not be lost on save
        $list_shippings = $shippings->getListItems(['with_trash' => 1]);

        $nofilter = array("params", "shipping_method");
        OutputFilter::objectHTMLSafe($row, ENT_QUOTES, $nofilter);

        $view = $this->getView("shippingext", 'html');
        $view->setLayout("edit");
        $view->set('row', $row);
        $view->set('list_shippings', $list_shippings);
        $view->set('shippings_conects', $shippings_conects);
		$view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $view->etemplatevar = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditShippingExtPrice', array(&$view));
        $view->displayEdit();
	}

    function remove(){
        if ($this->checkToken['remove']){
            (Session::checkToken() || Session::checkToken('get')) or die('Invalid Token');
        }
        $id = $this->input->getInt("id");
        JSFactory::getModel("shippingextprice")->delete($id);
        $this->setRedirect("index.php?option=com_jshopping&controller=shippingextprice", Text::_('JSHOP_ITEM_DELETED'));
    }

    function back(){
        $this->setRedirect("index.php?option=com_jshopping&controller=shippings");
    }

}