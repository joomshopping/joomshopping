<?php
/**
* @version      5.11.2 19.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Controller;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
use Joomla\Component\Jshopping\Site\Helper\Selects;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;

defined('_JEXEC') or die();

class OrdersController extends BaseadminController{

    public function init(){
        $this->registerTask('add', 'edit');
        $this->registerTask('apply', 'save');
        HelperAdmin::checkAccessController("orders");
        if (!$this->input->getVar("js_nolang")){
            HelperAdmin::addSubmenu("orders");
        }  
        PluginHelper::importPlugin('jshoppingorder');
    }

    function display($cachable = false, $urlparams = false){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();        
        $context = "jshopping.list.admin.orders";
        $limit = $app->getUserStateFromRequest( $context.'limit', 'limit', $app->getCfg('list_limit'), 'int' );
        $limitstart = $app->getUserStateFromRequest( $context.'limitstart', 'limitstart', 0, 'int' );
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        $client_id = $this->input->getInt('client_id',0);
        
        $status_id = $app->getUserStateFromRequest( $context.'status_id', 'status_id', 0 );
        $date_from = $app->getUserStateFromRequest( $context.'date_from', 'date_from', '');
		$date_to = $app->getUserStateFromRequest( $context.'date_to', 'date_to', '');
        $notfinished = $app->getUserStateFromRequest( $context.'notfinished', 'notfinished', $jshopConfig->order_notfinished_default);
        $text_search = $app->getUserStateFromRequest( $context.'text_search', 'text_search', '' );
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', $jshopConfig->admin_orders_default_order, 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', $jshopConfig->admin_orders_default_order_dir, 'cmd');
        $payment_id = $app->getUserStateFromRequest($context.'payment_id', 'payment_id', 0, 'int');
	    $shipping_id = $app->getUserStateFromRequest($context.'shipping_id', 'shipping_id', 0, 'int');
        if ($notfinished == 3 && !$jshopConfig->soft_delete){
            $notfinished = $jshopConfig->order_notfinished_default;
        }
        $publish = ($notfinished == 3) ? 3 : 0;
        $filter_notfinished = ($notfinished == 3) ? 1 : $notfinished;
  
        $filter = array("status_id"=>$status_id, 'user_id'=>$client_id, "date_from"=>$date_from, "date_to"=>$date_to, "text_search"=>$text_search, 'notfinished'=>$filter_notfinished, "payment_id"=>$payment_id, "shipping_id"=>$shipping_id, "publish"=>$publish);
        if ($id_vendor_cuser){
            $filter["vendor_id"] = $id_vendor_cuser;
        }
        
        $orders = JSFactory::getModel("orders");
        
        $total = $orders->getCountItems($filter);
        $pageNav = new Pagination($total, $limitstart, $limit);
        
        $_list_order_status = JSFactory::getModel('orderstatus')->getListItems(['with_trash' => 1]);
        $list_order_status = array();
        foreach($_list_order_status as $v){
            $list_order_status[$v->status_id] = $v->name;
        }
        $rows = $orders->getListItems($filter, ['order' => $filter_order, 'dir' => $filter_order_Dir], ['limitstart' => $pageNav->limitstart, 'limit' => $pageNav->limit]);

        $lists['status_orders'] = SelectOptions::getOrderStatus(0, 0, 1, array_column($rows, 'order_status'));
        $lists['changestatus'] = HTMLHelper::_('select.genericlist', SelectOptions::getOrderStatus(1, 0, 0, $status_id) ,'status_id','class="form-select middle2"','status_id','name', $status_id);
        $lists['notfinished'] = HTMLHelper::_('select.genericlist', SelectOptions::getNotFinshed($jshopConfig->soft_delete), 'notfinished','class="form-select middle2" title="'.Text::_('JSHOP_NOT_FINISHED').'" default-value="'.$jshopConfig->order_notfinished_default.'"','id','name', $notfinished);
        $lists['payments'] = HTMLHelper::_('select.genericlist', SelectOptions::getPayments('- '.Text::_('JSHOP_PAYMENTS').'-'), 'payment_id','class="form-select middle2"','payment_id','name', $payment_id);
        $lists['shippings'] = HTMLHelper::_('select.genericlist', SelectOptions::getShippings('- '.Text::_('JSHOP_SHIPPINGS').'-'), 'shipping_id','class="form-select middle2"','shipping_id','name', $shipping_id);

		$payments = JSFactory::getModel("payments");
        $payments_list = $payments->getListNamePaymens(0);
        
        $shippings = JSFactory::getModel("shippings");
        $shippings_list = $shippings->getListNameShippings(0);
        
        $show_vendor = $jshopConfig->admin_show_vendors;
        if ($id_vendor_cuser) $show_vendor = 0;
        $display_info_only_my_order = 0;
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser){
            $display_info_only_my_order = 1; 
        }
        
        $total = 0;
        foreach($rows as $k=>$row){
            if ($row->vendor_id>0 && isset($row->v_name)){
                $vendor_name = $row->v_fname." ".$row->v_name;
            }else{
                $vendor_name = "-";
            }
            $rows[$k]->vendor_name = $vendor_name;
            
            $display_info_order = 1;
            if ($display_info_only_my_order && $id_vendor_cuser!=$row->vendor_id) $display_info_order = 0;
            $rows[$k]->display_info_order = $display_info_order;
            
            $blocked = 0;
            $blocked_unlock = 0;
            if (!$display_info_order){
                $blocked = 1;
            }elseif (HelperAdmin::orderBlocked($row)){
                $blocked = 1;
                $blocked_unlock = 1;
            }
            $rows[$k]->blocked = $blocked;
            $rows[$k]->blocked_unlock = $blocked_unlock;
			
            $rows[$k]->payment_name = isset($payments_list[$row->payment_method_id]) ? $payments_list[$row->payment_method_id] : '';
            $rows[$k]->shipping_name = isset($shippings_list[$row->shipping_method_id]) ? $shippings_list[$row->shipping_method_id] : '';
			if ($row->currency_exchange==0){
				$row->currency_exchange = 1;
			}
            $total += $row->order_total / $row->currency_exchange;
			
            $row->_tmp_ext_info_order_number = "";
            $row->_tmp_cols_1 = "";
            $row->_tmp_cols_after_user = "";
            $row->_tmp_cols_3 = "";
            $row->_tmp_cols_4 = "";
            $row->_tmp_cols_5 = "";
            $row->_tmp_cols_6 = "";
            $row->_tmp_cols_7 = "";
            $row->_tmp_cols_8 = "";
            $row->_tmp_ext_info_status = "";
            $row->_tmp_ext_info_update = "";
            $row->_tmp_ext_info_order_total = "";
        }

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayListOrderAdmin', array(&$rows));
		
		$view=$this->getView("orders", 'html');
        $view->setLayout("list");
        $view->trash_view = ($publish == 3);
        $view->set('rows', $rows); 
        $view->set('lists', $lists); 
        $view->set('pageNav', $pageNav); 
        $view->set('text_search', $text_search); 
        $view->set('filter', $filter);        
        $view->set('show_vendor', $show_vendor);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->set('list_order_status', $list_order_status);
        $view->set('client_id', $client_id);
        $view->set('total', $total);
        $view->config = $jshopConfig;
        $view->_tmp_order_list_html_end = '';
        $view->tmp_html_start = "";
        $view->tmp_html_filter = "";
        $view->tmp_html_filter_end = "";
        $view->_tmp_cols_1 = "";
        $view->_tmp_cols_after_user = "";
        $view->_tmp_cols_3 = "";
        $view->_tmp_cols_4 = "";
        $view->_tmp_cols_5 = "";
        $view->_tmp_cols_6 = "";
        $view->_tmp_cols_7 = "";
        $view->_tmp_cols_8 = "";
        $view->_tmp_cols_foot_total = "";
        $view->tmp_html_col_before_td_foot = "";
        $view->tmp_html_col_after_td_foot = "";
        $view->tmp_html_end = "";
		$view->deltaColspan0 = 0;
		$view->deltaColspan = 0;
        $dispatcher->triggerEvent('onBeforeShowOrderListView', array(&$view));
		$view->displayList(); 
    }
    
    function show(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $order_id = $this->input->getInt("order_id");
        $jshopConfig = JSFactory::getConfig();
		
        $orders = JSFactory::getModel("orders");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        
		$order->prepareOrderPrint('order_show');
        
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        
		$order->loadItemsNewDigitalProducts();
        $order_items = $order->getAllItems();
		
        if ($jshopConfig->admin_show_vendors){
            $tmp_order_vendors = $order->getVendors();
            $order_vendors = array();
            foreach($tmp_order_vendors as $v){
                $order_vendors[$v->id] = $v;
            }
        }

        $lists['status'] = SelectOptions::getOrderStatus(0, 0, 1, $order->order_status);

        $order_lang_name = $order->lang;
        foreach(SelectOptions::getLanguages() as $language){
            if ($language->language == $order->lang){
                $order_lang_name = $language->name;
            }
        }

        $tmp_fields = $jshopConfig->getListFieldsRegister();
        $config_fields = $tmp_fields["address"];
        $count_filed_delivery = $jshopConfig->getEnableDeliveryFiledRegistration('address');
        
        $display_info_only_product = 0;
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser){
            if ($order->vendor_id!=$id_vendor_cuser) $display_info_only_product = 1; 
        }
        
        $display_block_change_order_status = $order->order_created;
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser){
            if ($order->vendor_id!=$id_vendor_cuser) $display_block_change_order_status = 0;
            foreach($order_items as $k=>$v){
                if ($v->vendor_id!=$id_vendor_cuser){
                    unset($order_items[$k]);
                }
            }
        }
        		
		$stat_download = $order->getFilesStatDownloads(1);
        
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayOrderAdmin', array(&$order, &$order_items));
        
        $print = $this->input->getInt("print");
        
        $view = $this->getView("orders", 'html');
        $view->setLayout("show");
        $view->set('config', $jshopConfig);
        $view->set('order', $order); 
        $view->set('order_history', $order->history);
        $view->set('order_items', $order_items); 
        $view->set('lists', $lists); 
        $view->set('print', $print);
        $view->set('order_lang_name', $order_lang_name);
        $view->set('config_fields', $config_fields);
        $view->set('count_filed_delivery', $count_filed_delivery);
        $view->set('display_info_only_product', $display_info_only_product);
        $view->set('current_vendor_id', $id_vendor_cuser);
        $view->set('display_block_change_order_status', $display_block_change_order_status);
        $view->_tmp_ext_discount = '';
        $view->_tmp_ext_shipping_package = '';
        $view->tmp_html_start = "";
        $view->tmp_html_info = "";
        $view->tmp_html_order_pdf = "";
        $view->tmp_html_table_history_field = "";
        $view->tmp_fields = "";
        $view->tmp_d_fields = "";
        $view->_tmp_html_after_customer_info = "";
        $view->_tmp_ext_subtotal = "";
        $view->_tmp_html_after_subtotal = "";
        $view->_tmp_ext_discount_text = "";
        $view->_tmp_ext_discount = "";
        $view->_tmp_ext_shipping_package = "";
        $view->_tmp_html_after_total = "";
        $view->_ext_end_html = "";
        $view->tmp_html_end = "";
        $view->_update_status_html = "";
        $view->set('stat_download', $stat_download);
        if ($jshopConfig->admin_show_vendors){ 
            $view->set('order_vendors', $order_vendors);
        }
        $dispatcher->triggerEvent('onBeforeShowOrder', array(&$view));
        $view->displayShow();
    }

    function printOrder(){
        $this->input->set("print", 1);
        $this->show();
    }
    
    function update_one_status(){
        $input = $this->input;
        $this->_updateStatus($input->getVar('order_id'),$input->getVar('order_status'),$input->getVar('status_id'),$input->getVar('notify',0),$input->getVar('comments',''),$input->getVar('include',''),1);
    }
    
    function update_status(){
        $input = $this->input;
        $this->_updateStatus($input->getVar('order_id'),$input->getVar('order_status'),$input->getVar('status_id'),$input->getVar('notify',0),$input->getVar('comments',''),$input->getVar('include',''),0);        
    }    
    
    function _updateStatus($order_id, $status, $status_id, $notify, $comments, $include, $view_order){
        $client_id = $this->input->getInt('client_id', 0);
		$sendmessage = $notify;
		
		$model = JSFactory::getModel('orderchangestatus', 'Site');
		$model->setData($order_id, $status, $sendmessage, $status_id, $notify, $comments, $include, $view_order);
		$model->setAppAdmin(1);
		$model->store();
		
		JSFactory::loadAdminLanguageFile();
        
        if ($view_order){
            $this->setRedirect("index.php?option=com_jshopping&controller=orders&task=show&order_id=".$order_id, Text::_('JSHOP_ORDER_STATUS_CHANGED'));
        }else{
            $this->setRedirect("index.php?option=com_jshopping&controller=orders&client_id=".$client_id, Text::_('JSHOP_ORDER_STATUS_CHANGED'));
		}
    }
    
    function finish(){
		$dispatcher = Factory::getApplication();
		$jshopConfig = JSFactory::getConfig();
		
        $order_id = $this->input->getInt("order_id");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        $order->order_created = 1;
        $dispatcher->triggerEvent('onBeforeAdminFinishOrder', array(&$order));
        $order->store();
		$order->updateProductsInStock(1);
		$order->saveOrderHistory(1, '');
        
        JSFactory::loadLanguageFile($order->getLang(), true);
		$lang = JSFactory::getLang($order->getLang());
        $checkout = JSFactory::getModel('checkout', 'Site');
        if ($jshopConfig->send_order_email){
            $checkout->sendOrderEmail($order_id, 1);
        }
        
        JSFactory::loadAdminLanguageFile();
        $this->setRedirect("index.php?option=com_jshopping&controller=orders", Text::_('JSHOP_ORDER_FINISHED'));
    }

    function remove(){
		Session::checkToken() or die('Invalid Token');
        $client_id = $this->input->getInt('client_id', 0);
        $cid = (array)$this->input->getVar("cid");
        $this->removeItems($cid);
        $this->setRedirect("index.php?option=com_jshopping&controller=orders&client_id=".$client_id);
    }

    function restore(){
		Session::checkToken() or die('Invalid Token');
        $client_id = $this->input->getInt('client_id', 0);
        $cid = (array)$this->input->getVar("cid");
        JSFactory::getModel("orders")->restoreList($cid);
        $this->setRedirect("index.php?option=com_jshopping&controller=orders&client_id=".$client_id);
    }
    
    function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $app = Factory::getApplication();
        $order_id = $this->input->getVar("order_id");
        $client_id = $this->input->getInt('client_id',0);
        $jshopConfig = JSFactory::getConfig();
        $orders = JSFactory::getModel("orders");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser){
            if ($order->vendor_id!=$id_vendor_cuser) {
				$app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'warning');
                $app->redirect('index.php');
                return 0;
            }
        }

        $order_items = $order->getAllItems();
        
        $select_language = HTMLHelper::_('select.genericlist', SelectOptions::getLanguages(), 'lang', 'class = "inputbox form-select" style="float:none"','language', 'name', $order->lang);
        
		$select_countries = Selects::getCountry($order->country, 'class="form-select"');
		$select_d_countries = Selects::getCountry($order->d_country, 'class = "inputbox ende form-select"', 'd_country');
		$select_titles = Selects::getTitle($order->title, 'class = "form-select"');
		$select_d_titles = Selects::getTitle($order->d_title, 'class = "inputbox endes form-select"', 'd_title');
		$select_client_types = Selects::getClientType($order->client_type, 'class = "form-select"');

        $order->prepareBirthdayFormat();
        
        $tmp_fields = $jshopConfig->getListFieldsRegister();
        $config_fields = $tmp_fields["address"];
        $count_filed_delivery = $jshopConfig->getEnableDeliveryFiledRegistration('address');
        
		$order->client_type_name = $order->getClientTypeName();
        $order->payment_name = $order->getPaymentName();
        $order->order_tax_list = $order->getTaxExt();
        $order->coupon_code = $order->getCouponCode();
        if (!$order->order_id){
            $order->display_price = $jshopConfig->display_price_front;
        }

        $_currency = JSFactory::getModel("Currencies");
        $currency_list = $_currency->getListItems([], [], [], ['publish' => 1]);
        $order_currency = 0;
        foreach($currency_list as $k=>$v){
            if ($v->currency_code_iso==$order->currency_code_iso) $order_currency = $v->currency_id;
        }
        $select_currency = HTMLHelper::_('select.genericlist', $currency_list, 'currency_id','class = "inputbox form-select"','currency_id','currency_code', $order_currency);
        $display_price_select = HTMLHelper::_('select.genericlist', SelectOptions::getPriceType(), 'display_price', 'class="form-select" onchange="jshopAdmin.updateOrderTotalValue();"', 'id', 'name', $order->display_price);
        $shippings_select = HTMLHelper::_('select.genericlist', SelectOptions::getShippings(1, $order->shipping_method_id), 'shipping_method_id', 'class="form-select" onchange="jshopAdmin.order_shipping_calculate()"', 'shipping_id', 'name', $order->shipping_method_id);
        $payments_select = HTMLHelper::_('select.genericlist', SelectOptions::getPayments(1, $order->payment_method_id), 'payment_method_id', 'class="form-select" onchange="jshopAdmin.order_payment_calculate()"', 'payment_id', 'name', $order->payment_method_id);
        $delivery_time_select = HTMLHelper::_('select.genericlist', SelectOptions::getDeliveryTimes('- - -', 0, 1, $order->delivery_times_id), 'order_delivery_times_id','class = "form-select"', 'id', 'name', $order->delivery_times_id);
        $users_list_select = HTMLHelper::_('select.genericlist', SelectOptions::getUsers(0, 1), 'user_id', 'class="form-select" onchange="jshopAdmin.updateBillingShippingForUser(this.value);"', 'user_id', 'name', $order->user_id);        

		$shippings_form = JSFactory::getModel("shippings")->getListForms([], $order);

        Helper::filterHTMLSafe($order);
        foreach($order_items as $k=>$v){
            OutputFilter::objectHTMLSafe($order_items[$k]);
            $v->_ext_attribute_html = "";
        }
		
        $view = $this->getView("orders", 'html');
        $view->setLayout("edit");
        $view->set('config', $jshopConfig); 
        $view->set('order', $order);  
        $view->set('order_items', $order_items); 
        $view->set('config_fields', $config_fields);
        $view->set('etemplatevar', '');
        $view->set('count_filed_delivery', $count_filed_delivery);
        $view->set('order_id',$order_id);
        $view->set('select_countries', $select_countries);
        $view->set('select_d_countries', $select_d_countries);
		$view->set('select_titles', $select_titles);
        $view->set('select_d_titles', $select_d_titles);
        $view->set('select_client_types', $select_client_types);
        $view->set('select_currency', $select_currency);
        $view->set('display_price_select', $display_price_select);
        $view->set('shippings_select', $shippings_select);
        $view->set('payments_select', $payments_select);
        $view->set('select_language', $select_language);
        $view->set('delivery_time_select', $delivery_time_select);
        $view->set('users_list_select', $users_list_select);
        $view->set('shippings_form', $shippings_form);
        $view->set('client_id', $client_id);
        $view->tmp_html_start = "";
        $view->display_info_only_product = "";
        $view->_tmp_html_after_customer_info = "";
        $view->tmp_fields = "";
        $view->tmp_d_fields = "";
        $view->_ext_attribute_html = "";
        $view->_tmp_html_after_subtotal = "";
        $view->_tmp_html_after_total = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditOrders', array(&$view));
        $view->displayEdit();
    }

    function save(){
		Session::checkToken() or die('Invalid Token');
        $client_id = $this->input->getInt('client_id', 0);
        $model = JSFactory::getModel("orders");
        $post = $model->getPrepareDataSave($this->input);
        if (!$order = $model->save($post)){
            JSError::raiseWarning("500", $model->getError());
            $this->setRedirect($this->getUrlListItems());
            return 0;
        }
        if ($this->getTask()=='apply'){
            $this->setRedirect("index.php?option=com_jshopping&controller=orders&task=edit&order_id=".$order->order_id.'&client_id='.$client_id);
        }else{
            $this->setRedirect("index.php?option=com_jshopping&controller=orders&client_id=".$client_id);
        }
    }
    
	function stat_file_download_clear(){
        $order_id = $this->input->getInt("order_id");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        $order->file_stat_downloads = '';
        $order->store();
        $this->setRedirect("index.php?option=com_jshopping&controller=orders&task=show&order_id=".$order_id);
    }
    
    function send(){
        $order_id = $this->input->getInt("order_id");
        $back = $this->input->getVar("back");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        JSFactory::loadLanguageFile($order->getLang());
        JSFactory::getLang($order->getLang());
        $checkout = JSFactory::getModel('checkout', 'Site');
        $checkout->sendOrderEmail($order_id, 1);
        JSFactory::loadAdminLanguageFile();
        if ($back=='orders'){
            $backurl = 'index.php?option=com_jshopping&controller=orders';
        }else{
            $backurl = "index.php?option=com_jshopping&controller=orders&task=show&order_id=".$order_id;
        }
        $this->setRedirect($backurl, Text::_('JSHOP_MAIL_HAS_BEEN_SENT'));
    }

    function regeneratepdf(){
        Session::checkToken('get') or die('Invalid Token');
        $order_id = $this->input->getInt("order_id");
        $res = JSFactory::getModel("orders")->regeneratePdf($order_id);
        JSFactory::loadAdminLanguageFile();
        $backurl = "index.php?option=com_jshopping&controller=orders&task=show&order_id=".$order_id;
        if ($res){
            $this->setRedirect($backurl, Text::_('JSHOP_PDF_UPDATED'));
        }else{
            $this->setRedirect($backurl, Text::_('JSHOP_ERROR_PDF_UPDATE'), 'error');
        }
    }

    public function pdf(){
        $jshopConfig = JSFactory::getConfig();
        $order_id = $this->input->getInt("order_id");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        $file = $order->getPdfFilePath();
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser && $order->vendor_id != $id_vendor_cuser){
            $file = '';
        }
        Factory::getApplication()->triggerEvent('onBeforeAdminDownloadOrderPdf', array(&$order, &$file));
        if ($file == ''){
            JSFactory::loadLanguageFile();
            throw new \Exception(Text::_('JSHOP_PAGE_NOT_FOUND'), 404);
        }
        Helper::outputPdfFile($file);
    }

    public function saveadmincomment(){
        if (!Session::checkToken()){
            print json_encode(['success' => 0, 'message' => Text::_('JINVALID_TOKEN')]);
            die();
        }
        $jshopConfig = JSFactory::getConfig();
        $order_id = $this->input->getInt("order_id");
        $admin_comment = $this->input->getRaw("admin_comment", '');
        $res = ['success' => 0, 'message' => ''];
        $order = JSFactory::getTable('order');
        if (!$order->load($order_id)){
            $res['message'] = Text::_('JSHOP_ERROR_SAVE_DATABASE');
            print json_encode($res);
            die();
        }
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        if ($jshopConfig->admin_show_vendors && $id_vendor_cuser && $order->vendor_id != $id_vendor_cuser){
            $res['message'] = Text::_('JERROR_ALERTNOAUTHOR');
            print json_encode($res);
            die();
        }
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveOrderAdminComment', array(&$order, &$admin_comment));
        $res['success'] = JSFactory::getModel("orders")->saveAdminComment($order, $admin_comment);
        if ($res['success']){
            $res['admin_comment'] = $order->admin_comment;
            $res['html'] = nl2br(htmlspecialchars($order->admin_comment));
        }else{
            $res['message'] = Text::_('JSHOP_ERROR_SAVE_DATABASE');
        }
        $dispatcher->triggerEvent('onAfterSaveOrderAdminComment', array(&$order, &$res));
        print json_encode($res);
        die();
    }

    function transactions(){
        $order_id = $this->input->getInt("order_id");
        $jshopConfig = JSFactory::getConfig();
        
        $orders = JSFactory::getModel("orders");
        $order = JSFactory::getTable('order');
        $order->load($order_id);
        $rows = $order->getListTransactions();

        $_list_order_status = JSFactory::getModel('orderstatus')->getListItems(['with_trash' => 1]);
        $list_order_status = array();
        foreach($_list_order_status as $v){
            $list_order_status[$v->status_id] = $v->name;
        }
        
        $view = $this->getView("orders", 'html');
        $view->setLayout("transactions");
        $view->set('config', $jshopConfig); 
        $view->set('order', $order);
        $view->set('rows', $rows);
        $view->set('list_order_status', $list_order_status);
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeShowOrderTransactions', array(&$view));
        $view->displayTrx();   
    }
    
    function cancel(){
        $client_id = $this->input->getInt('client_id',0);
        $this->setRedirect("index.php?option=com_jshopping&controller=orders&client_id=".$client_id);
    }
    
    function loadtaxorder(){
        $post = $this->input->post->getArray();
        $data_order = (array)($post['data_order'] ?? []);
        $products = (array)($data_order['product'] ?? []);

        $orders = JSFactory::getModel("orders");
        $taxes_array = $orders->loadtaxorder($data_order, $products);
        print json_encode($taxes_array);
        die;
    }
    
    function loadshippingprice(){
        $post = $this->input->post->getArray();
        $data_order = (array)$post['data_order'];
        $products = (array)($data_order['product'] ?? []);

        $orders = JSFactory::getModel("orders");
        $prices = $orders->loadshippingprice($data_order, $products);
        print json_encode($prices);
        die;
    }
    
    function loadpaymentprice(){
        $post = $this->input->post->getArray();
        $data_order = (array)$post['data_order'];
        $products = (array)($data_order['product'] ?? []);

        $orders = JSFactory::getModel("orders");
        $price = $orders->loadpaymentprice($data_order, $products);
        $prices = array('price'=>$price);
        print json_encode($prices);
        die;
    }

    function loaddiscountprice(){
        $post = $this->input->post->getArray();
        $data_order = (array)$post['data_order'];
        $products = (array)$data_order['product'];

        $orders = JSFactory::getModel("orders");
        $price = $orders->loaddiscountprice($data_order, $products);
        $prices = array('price'=>$price);
        print json_encode($prices);
        die;
    }
    
}