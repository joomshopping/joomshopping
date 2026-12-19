<?php
/**
* @version      5.11.2 14.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;

defined('_JEXEC') or die();

class PaymentsModel extends BaseadminModel{
    
    protected $nameTable = 'paymentmethod';

    protected $formMarkers = [
        'pm_params_send' => ['pm_params'],
    ];
    protected $tableFieldOrdering = 'payment_ordering';
    protected $softDelete = ['table' => '#__jshopping_payment_method', 'key' => 'payment_id', 'field' => 'payment_publish'];

    /**
     * $params['publish']: 1 - only published, 0 (default) - all except the trash.
     * $filters: 'publish' - exact value (-1 = trash), 'with_trash' - include the trash,
     * 'active_id' - id or array of ids included even if they are in the trash (e.g. the payment of an edited order)
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $publish = $params['publish'] ?? 0;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query_where = '';
        if ($publish) {
            $query_where .= " AND payment_publish=1";
        }
        if (isset($filter['publish'])) {
            $query_where .= " AND payment_publish=".$db->q($filter['publish']);
        }elseif (!$publish && empty($filter['with_trash'])){
            $active_ids = array_filter(array_map('intval', (array)($filter['active_id'] ?? [])));
            $query_where .= " AND (payment_publish>=0".(count($active_ids) ? " OR payment_id IN (".implode(',', $active_ids).")" : "").")";
        }
        if (isset($filter['text_search'])) {
            $word = addcslashes($db->escape($filter['text_search']), "_%");
            $query_where .= " AND (LOWER(`".$lang->get("name")."`) LIKE ".$db->q('%'.$word.'%').")";
        }
        $lang = JSFactory::getLang();
        $ordering = 'payment_ordering';
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $query = "SELECT payment_id, `".$lang->get("name")."` as name, `".$lang->get("description")."` as description , payment_code, payment_class, scriptname, payment_publish, payment_ordering, payment_params, payment_type FROM `#__jshopping_payment_method`
                  WHERE 1 ".$query_where."
                  ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllPaymentMethods'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllPaymentMethods($publish = 1, $order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir], [], ['publish' => $publish]);
    }
    
    function getTypes(){
    	return array('1' => Text::_('JSHOP_TYPE_DEFAULT'),'2' => Text::_('JSHOP_PAYPAL_RELATED'));
    }
    
    function getMaxOrdering(){
        $db = $this->getDatabase();
        $query = "select max(payment_ordering) from `#__jshopping_payment_method`";
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    // id => name; with $publish = 0 trashed payments are included too (names for existing orders)
	function getListNamePaymens($publish = 1){
        $_list = $this->getListItems(['with_trash' => 1], [], [], ['publish' => $publish]);
        $list = array();
        foreach($_list as $v){
            $list[$v->payment_id] = $v->name;
        }
        return $list;
    }
    
    public function getPrepareDataSave($input){
        $post = $input->post->getArray();
        if (!isset($post['show_descr_in_email'])){
            $post['show_descr_in_email'] = 0;
        }
        if (isset($post['price'])){
            $post['price'] = Helper::saveAsPrice($post['price']);
        }
        $post['payment_class'] = $input->getCmd("payment_class");
        if (isset($post['scriptname'])){
            $post['scriptname'] = str_replace(array('.','/','\\'), '', (string)$post['scriptname']);
        }
        if (empty($post['payment_id']) && empty($post['payment_type'])){
            $post['payment_type'] = 1;
        }        
        $languages = JSFactory::getModel("languages")->getListItems(['publish' => 1]);
        foreach($languages as $lang){
            $post['description_'.$lang->language] = $input->get('description'.$lang->id, '', 'RAW');
        }
        return $this->prepareFormMarkers($post);
    }
    
    public function save(array $post){
        $dispatcher = Factory::getApplication();
        $payment = JSFactory::getTable('paymentMethod');
        $dispatcher->triggerEvent('onBeforeSavePayment', array(&$post));
		$payment->bind($post);
        if (!$payment->payment_id){
            $payment->payment_ordering = $payment->getNextOrder();
        }
        if (isset($post['pm_params'])){
            $payment->setConfigs((array)$post['pm_params']);
        }
        if ((!$payment->payment_id || isset($post['payment_class'])) && !$payment->check()){
            print $payment->getError();
            $this->setError($payment->getError());            
            return 0;
        }
		if (!$payment->store()){
            print $payment->getError();die();
        }
        $dispatcher->triggerEvent('onAfterSavePayment', array(&$payment));        
        return $payment;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemovePayment', array(&$cid));
		foreach($cid as $id){
            $this->delete($id);
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
		}
        $dispatcher->triggerEvent('onAfterRemovePayment', array(&$cid));
    }
    
    public function delete($id){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_payment_method` WHERE `payment_id`=".(int)$id;
        $db->setQuery($query);
        return $db->execute();
    }
    
    public function publish(array $cid, $flag){
        $db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishPayment', array(&$cid, &$flag));
		foreach($cid as $value){
			$query = "UPDATE `#__jshopping_payment_method`
					   SET `payment_publish` = '" . $db->escape($flag) . "'
					   WHERE `payment_id` = '" . $db->escape($value) . "'";
			$db->setQuery($query);
			$db->execute();
		}        
        $dispatcher->triggerEvent('onAfterPublishPayment', array(&$cid, &$flag));
    }

    public function copyList(array $cid){
        foreach($cid as $key=>$value){
            $payment = $this->copy($value);
        }
    }

    public function copy($id) {
        $app = Factory::getApplication();
        $table = JSFactory::getTable('paymentmethod');
        $table->load($id);
        $table->payment_id = 0;
        $table->payment_class = $table->payment_class."_".rand(0,1000);
        $app->triggerEvent('onBeforeCopyPayment', array(&$table));
        return $table->store();
    }
    
}