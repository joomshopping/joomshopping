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
defined('_JEXEC') or die;

class UnitsModel extends BaseadminModel{
    
    protected $nameTable = 'unit';
    protected $softDelete = ['table' => '#__jshopping_unit', 'key' => 'id', 'field' => 'publish'];

    /**
     * $filters['publish'] - publish value (1, 0, -1 trash), not set - all except the trash
     * $filters['active_id'] - id (or array of ids) always listed, e.g. the current value of a select
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        if (isset($filter['publish'])) {
            $where = "publish=".(int)$filter['publish'];
        } else {
            $where = "publish>=0";
        }
        $active_id = array_filter(array_map('intval', (array)($filter['active_id'] ?? [])));
        if (count($active_id)) {
            $where = "(".$where." OR id IN (".implode(',', $active_id)."))";
        }
        $query = "SELECT id, `".$lang->get('name')."` as name, publish FROM `#__jshopping_unit` WHERE ".$where." ORDER BY name";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getUnits'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []){
        return count($this->getListItems($filters));
    }

    /**
     * @deprecated use getListItems()
     */
    function getUnits($filter = []){
        return $this->getListItems($filter);
    }

    function save(array $post){
		$unit = JSFactory::getTable('unit');
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveUnit', array(&$post));
		$unit->bind($post);
		if (!$unit->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')." ".$unit->getError());
			return 0;
		}
        $dispatcher->triggerEvent('onAfterSaveUnit', array(&$unit));
        return $unit;
    }

    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
		$db = $this->getDatabase();
        $cid = $this->checkDefaultUnits($cid);
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveUnit', array(&$cid));
		foreach($cid as $id){
			$query = "DELETE FROM `#__jshopping_unit` WHERE `id` = ".(int)$id;
			$db->setQuery($query);
			$db->execute();
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
		}
        $dispatcher->triggerEvent('onAfterRemoveUnit', array(&$cid));
    }

    public function trashList(array $cid, $msg = 1){
        parent::trashList($this->checkDefaultUnits($cid), $msg);
    }

    // units used in the shop configuration (weight unit, default unit for quantity prices) cannot be deleted / trashed
    public function checkDefaultUnits(array $cid){
        $jshopConfig = JSFactory::getConfig();
        $default_ids = [(int)$jshopConfig->main_unit_weight, (int)$jshopConfig->product_add_price_default_unit];
        $units = JSFactory::getAllUnits();
        $res = [];
        foreach($cid as $id){
            if (in_array((int)$id, $default_ids)){
                Factory::getApplication()->enqueueMessage(sprintf(Text::_('JSHOP_ERROR_DELETE_DEFAULT_UNIT'), $units[(int)$id]->name ?? $id), 'warning');
            }else{
                $res[] = $id;
            }
        }
        return $res;
    }

}