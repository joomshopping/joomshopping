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
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
defined('_JEXEC') or die();

class CurrenciesModel extends BaseadminModel{
    
    protected $nameTable = 'currency';
    protected $tableFieldOrdering = 'currency_ordering';
    protected $tableFieldPublish = 'currency_publish';
    protected $softDelete = ['table' => '#__jshopping_currencies', 'key' => 'currency_id', 'field' => 'currency_publish'];

    /**
     * $params['publish']: 1 - only published, 0 (default) - all except the trash.
     * $filters: 'publish' - exact value (-1 = trash), 'with_trash' - include the trash,
     * 'active_id' - id or array of ids included even if they are in the trash (e.g. the currency of an edited product)
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $publish = $params['publish'] ?? 0;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $query_where = ($publish)?("WHERE currency_publish = '1'"):("WHERE 1");
        if (isset($filter['publish'])) {
            $query_where .= " AND currency_publish=".(int)$filter['publish'];
        }elseif (!$publish && empty($filter['with_trash'])){
            $active_ids = array_filter(array_map('intval', (array)($filter['active_id'] ?? [])));
            $query_where .= " AND (currency_publish>=0".(count($active_ids) ? " OR currency_id IN (".implode(',', $active_ids).")" : "").")";
        }
        $ordering = 'currency_ordering';
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $query = "SELECT * FROM `#__jshopping_currencies` $query_where ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllCurrencies'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllCurrencies($publish = 1, $order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir], [], ['publish' => $publish]);
    }
    
    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveCurrencie', array(&$cid));
        $res = array();
        foreach($cid as $id){
            if ($this->delete($id)){
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_CURRENCY_DELETED'), 'message');
                }
                $res[$id] = true;
            }else{
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_CURRENCY_ERROR_DELETED'), 'error');
                }
                $res[$id] = false;
            }
        }        
        $dispatcher->triggerEvent('onAfterRemoveCurrencie', array(&$cid));
        return $res;
    }
    
    // the main currency can not be moved to the trash
    public function trashList(array $cid, $msg = 1){
        $mainCurrency = (int)JSFactory::getConfig()->mainCurrency;
        $cid = array_map('intval', $cid);
        if (in_array($mainCurrency, $cid)){
            $cid = array_values(array_diff($cid, [$mainCurrency]));
            Factory::getApplication()->enqueueMessage(Text::_('JSHOP_CURRENCY_ERROR_DELETED').' ('.Text::_('JSHOP_MAIN_CURRENCY').')', 'error');
        }
        parent::trashList($cid, $msg);
    }

    function getCountProduct($id){
        $db = $this->getDatabase();
        $query = "select count(*) from #__jshopping_products where currency_id=".intval($id);
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    function delete($id, $check = 1){
        if ($check){
            if ($this->getCountProduct($id)){
                return 0;
            }
        }
        $row = JSFactory::getTable('currency');
        return $row->delete($id);
    }
    
    public function getPrepareDataSave($input){
        $post = $input->post->getArray();
        if (isset($post['currency_value'])){
            $post['currency_value'] = Helper::saveAsPrice($post['currency_value']);
        }
        return $post;
    }
    
    public function save(array $post){
        $dispatcher = Factory::getApplication();
        $currency = JSFactory::getTable('currency');
        $dispatcher->triggerEvent('onBeforeSaveCurrencie', array(&$post));
        $currency->bind($post);
        if ((!$currency->currency_id || isset($post['currency_value'])) && $currency->currency_value==0){
            $currency->currency_value = 1;
        }
        $db = $this->getDatabase();
        $currency_id = (int)$currency->currency_id;
        if (isset($post['currency_ordering'])){
            $old_ordering = null;
            if ($currency_id){
                $db->setQuery("SELECT `currency_ordering` FROM `#__jshopping_currencies` WHERE `currency_id` = ".$currency_id);
                $old_ordering = $db->loadResult();
            }
            // the passed ordering is "after the item with this ordering"; the own ordering keeps the position
            if ($old_ordering === null || (int)$old_ordering != (int)$currency->currency_ordering){
                $this->_reorderCurrency($currency);
            }
        } elseif (!$currency_id){
            $currency->currency_ordering = $currency->getNextOrder();
        }
        if (!$currency->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE'));
            return 0;
        }
        $dispatcher->triggerEvent('onAfterSaveCurrencie', array(&$currency));
        return $currency;
    }
    
    public function publish(array $cid, $flag){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishCurrencie', array(&$cid, &$flag));
        parent::publish($cid, $flag);
        $dispatcher->triggerEvent('onAfterPublishCurrencie', array(&$cid, &$flag));
    }
    
    protected function _reorderCurrency(&$currency) {
        $db = $this->getDatabase();
        $query = "UPDATE `#__jshopping_currencies`
                    SET `currency_ordering` = currency_ordering + 1
                    WHERE `currency_ordering` > " . (int)$currency->currency_ordering;
        $db->setQuery($query);
        $db->execute();
        $currency->currency_ordering++;
    }
}