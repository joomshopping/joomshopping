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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined( '_JEXEC' ) or die();

class StatisticController extends BaseadminController{

    function init(){
        HelperAdmin::addSubmenu("other");
        HelperAdmin::checkAccessController("statistic");
    }
    
    function display($cachable = false, $urlparams = false){        
        $jshopConfig = JSFactory::getConfig(); 
        $_statisctic = JSFactory::getModel("statistic");
        $rows = $_statisctic->getAllOrderStatus();

        $app = Factory::getApplication();
        $context = "jshopping.admin.statistic.";
        $date_from = $app->getUserStateFromRequest($context.'date_from', 'date_from', date('Y-m-01'));
        $date_to = $app->getUserStateFromRequest($context.'date_to', 'date_to', date('Y-m-d'));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) $date_from = '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) $date_to = '';
        $status_id = (int)$app->getUserStateFromRequest($context.'status_id', 'status_id', 0);
        $payment_id = (int)$app->getUserStateFromRequest($context.'payment_id', 'payment_id', 0);
        $period = $_statisctic->getOrderStatisticsPeriod($date_from, $date_to, $status_id, $payment_id);
        $orders_total = $orders_paid = 0;
        foreach($_statisctic->getOrderStatisticsPeriod() as $res){
            $orders_total += $res['amount'];
            if (in_array($res['order_status'], (array)$jshopConfig->payment_status_enable_download_sale_file)){
                $orders_paid += $res['amount'];
            }
        }
        if ($status_id){
            $rows = array_values(array_filter($rows, function($row) use ($status_id){
                return $row['status_id'] == $status_id;
            }));
        }
        $lists = array();
        $lists['payments'] = HTMLHelper::_('select.genericlist', SelectOptions::getPayments('- '.Text::_('JSHOP_PAYMENTS').' -'), 'payment_id', 'class="form-select form-select-sm" onchange="document.adminForm.submit();"', 'payment_id', 'name', $payment_id);
        $lists['status'] = HTMLHelper::_('select.genericlist', SelectOptions::getOrderStatus(1), 'status_id', 'class="form-select form-select-sm" onchange="document.adminForm.submit();"', 'status_id', 'name', $status_id);

        $category = $_statisctic->getCategoryStatistics(); 
        $manufacture = $_statisctic->getManufactureStatistics();     
        $product = $_statisctic->getProductStatistics() ; 
        $pr_instok = $_statisctic->getProductStatistics('1') ; 
        $pr_outstok = $_statisctic->getProductStatistics('2') ; 
        $pr_download = $_statisctic->getProductDownloadStatistics() ;
        
        $customer= $_statisctic->getUsersStatistics();  
        $customer_enabled= $_statisctic->getUsersStatistics('1'); 
        $customer_loggedin= $_statisctic->getUsersStatistics('2');  
        
        $stuff1= $_statisctic->getUsersStaffStatistics('1'); 
        $stuff2= $_statisctic->getUsersStaffStatistics('2'); 
        $stuff3= $_statisctic->getUsersStaffStatistics('3'); 

        $usergroups= $_statisctic->getUserGroupsStatistics();

        $view=$this->getView("statistic", 'html');        
        $view->set('rows', $rows);   
        $view->set('period', $period);
        $view->set('date_from', $date_from);
        $view->set('date_to', $date_to);
        $view->set('status_id', $status_id);
        $view->set('payment_id', $payment_id);
        $view->set('orders_total', $orders_total);
        $view->set('orders_paid', $orders_paid);
        $view->set('lists', $lists);
        $view->set('paid_status', $jshopConfig->payment_status_enable_download_sale_file);    
        $view->set('category', $category);  
        $view->set('manufacture', $manufacture);  
        $view->set('product', $product); 
        $view->set('pr_instok', $pr_instok);  
        $view->set('pr_outstok', $pr_outstok);  
        $view->set('pr_download', $pr_download); 
        $view->set('customer', $customer);  
        $view->set('customer_enabled', $customer_enabled); 
        $view->set('customer_loggedin', $customer_loggedin);  
        $view->set('stuff1', $stuff1);   
        $view->set('stuff2', $stuff2);  
        $view->set('stuff3', $stuff3); 
        $view->set('usergroups', $usergroups);
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayStatistic', array(&$view));
        $view->display();        
    }
    
    
}