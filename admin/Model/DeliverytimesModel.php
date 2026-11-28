<?php
/**
* @version      5.11.0 23.11.2026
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

class DeliveryTimesModel extends BaseadminModel{

    protected $nameTable = 'deliverytimes';
    protected $softDelete = ['table' => '#__jshopping_delivery_times', 'key' => 'id', 'field' => 'publish'];

    /**
    * @param array $filters text_search, publish (exact value, without it the trash is excluded),
    *   with_trash (1 - include the trash), current (id or ids, always included)
    */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();    
        
        $ordering = "name";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $where = '';        
        if (isset($filter['text_search'])) {
            $where .= " AND (`".$lang->get("name")."` LIKE ".$db->q('%'.$filter['text_search'].'%').")";
        }
        $where_publish = '';
        if (isset($filter['publish'])) {
            $where_publish = "`publish` = ".(int)$filter['publish'];
        } elseif (empty($filter['with_trash'])) {
            $where_publish = "`publish` >= 0";
        }
        $current = array_filter(array_map('intval', (array)($filter['current'] ?? [])));
        if ($where_publish && count($current)) {
            $where_publish = "(".$where_publish." OR `id` IN (".implode(',', $current)."))";
        }
        if ($where_publish) {
            $where .= " AND ".$where_publish;
        }
        $query = "SELECT id, `".$lang->get('name')."` as name, publish
        FROM `#__jshopping_delivery_times` 
        WHERE 1 ".$where."
        ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getDeliveryTimes'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []){
        unset($filters, $params);
        $db = $this->getDatabase();
        $query = "SELECT count(id) FROM `#__jshopping_delivery_times` WHERE publish >= 0";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getCountDeliveryTimes'));
        $db->setQuery($query);
        return $db->loadResult();
    }

    /**
     * @deprecated use getListItems()
     */
    function getDeliveryTimes($order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir]);
    }

    /**
     * @deprecated use getCountItems()
     */
    function getCountDeliveryTimes(){
        return $this->getCountItems();
    }
    
    public function save(array $post){
        $deliveryTimes = JSFactory::getTable('deliveryTimes');
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveDeliveryTime', array(&$post));
        $post['days'] = isset($post['days']) ? (float)$post['days'] : null;
        $post['min_days'] = isset($post['min_days']) ? (float)$post['min_days'] : null;
		$deliveryTimes->bind($post);
		if (!$deliveryTimes->store()){
			$this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')." ".$deliveryTimes->getError());
			return 0;
		}
        $dispatcher->triggerEvent('onAfterSaveDeliveryTime', array(&$deliveryTimes));
        return $deliveryTimes;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $db = $this->getDatabase();
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveDeliveryTime', array(&$cid));
        $res = array();
		foreach($cid as $id){
			$query = "DELETE FROM `#__jshopping_delivery_times` WHERE `id` = ".(int)$id;
			$db->setQuery($query);
			if ($db->execute()){
                $res[$id] = true;
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_DELIVERY_TIME_DELETED'), 'message');
                }
            }else{
                $res[$id] = false;
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_DELIVERY_TIME_DELETED_ERROR_DELETED'), 'error');
                }
            }
		}
        $dispatcher->triggerEvent('onAfterRemoveDeliveryTime', array(&$cid));
        return $res;
    }
    
}