<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Model; defined('_JEXEC') or die();
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class OrderstatusModel extends BaseadminModel{

    protected $nameTable = 'orderstatus';
    protected $softDelete = ['table' => '#__jshopping_order_status', 'key' => 'status_id', 'field' => 'publish'];

    /**
    * @param array $filters publish (exact value, without it the trash is excluded),
    *   with_trash (1 - include the trash, e.g. for names of statuses of existing orders),
    *   current (id or ids, always included)
    */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $ordering = "ordering, status_id";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $where = '';
        if (isset($filter['publish'])) {
            $where = "`publish` = ".(int)$filter['publish'];
        } elseif (empty($filter['with_trash'])) {
            $where = "`publish` >= 0";
        }
        $current = array_filter(array_map('intval', (array)($filter['current'] ?? [])));
        if ($where && count($current)) {
            $where = "(".$where." OR `status_id` IN (".implode(',', $current)."))";
        }
        if ($where) {
            $where = " WHERE ".$where;
        }
        $query = "SELECT status_id, status_code, `".$lang->get('name')."` as name, ordering, publish FROM `#__jshopping_order_status`".$where." ORDER BY ".$ordering;
        // legacy event name of OrdersModel::getAllOrderStatus()
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllOrderStatus', OrdersModel::class));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

	public function save(array $post){
        $order_status = JSFactory::getTable('orderStatus');        
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveOrderStatus', array(&$post));
		$order_status->bind($post);
		if (!$order_status->store()){
			$this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$order_status->getError());
			return 0;
		}
        $dispatcher->triggerEvent('onAfterSaveOrderStatus', array(&$order_status));
        return $order_status;
	}
    
    public function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveOrderStatus', array(&$cid));
        $res = array();
		foreach($cid as $id){
			$this->delete($id);
            $res[$id] = true;
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
		}
        $dispatcher->triggerEvent('onAfterRemoveOrderStatus', array(&$cid));
        return $res;
    }
    
    public function delete($id){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_order_status` WHERE `status_id`=".(int)$id;
        $db->setQuery($query);
        return $db->execute();
    }

}