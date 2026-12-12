<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model; defined('_JEXEC') or die();
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;

class TaxesModel extends BaseadminModel{
    
    protected $nameTable = 'tax';
    protected $softDelete = ['table' => '#__jshopping_taxes', 'key' => 'tax_id', 'field' => 'publish'];

    /**
    * @param array $filters publish (exact value, without it the trash is excluded),
    *   with_trash (1 - include the trash), current (id or ids, always included)
    */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $ordering = 'tax_name';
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
            $where = "(".$where." OR `tax_id` IN (".implode(',', $current)."))";
        }
        if ($where) {
            $where = " WHERE ".$where;
        }
        $query = "SELECT * FROM `#__jshopping_taxes`".$where." ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllTaxes'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllTaxes($order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir]);
    }

    function getExtTaxes($tax_id = 0, $order = null, $orderDir = null) {
        $db = $this->getDatabase();
        $where = "";
        if ($tax_id){
            $where = " where ET.tax_id=".(int)$tax_id;
        }
        $ordering = 'ET.id';
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $query = "SELECT ET.*, T.tax_name FROM `#__jshopping_taxes_ext` as ET left join #__jshopping_taxes as T on T.tax_id=ET.tax_id ".$where." ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    function getValue($id){
        $db = $this->getDatabase();
        $query = "select tax_value from #__jshopping_taxes where tax_id=".(int)$id;
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        return $db->loadResult();
    }

    function save(array $post){
        $tax = JSFactory::getTable('tax');
        if (isset($post['tax_value'])){
            $post['tax_value'] = Helper::saveAsPrice($post['tax_value']);
        }
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveTax', array(&$tax));
        $tax->bind($post);
        if (!$tax->hasPrimaryKey() && $tax->hasField('ordering')){
            $tax->ordering = $tax->getNextOrder();
        }
        $tax->store();
        $dispatcher->triggerEvent('onAfterSaveTax', array(&$tax));
        return $tax;
    }

    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveTax', array(&$cid));
        foreach($cid as $value) {
            $tax = JSFactory::getTable('tax');
            $tax->load($value);
            $query = "SELECT pr.product_id
                       FROM `#__jshopping_products` AS pr
                       WHERE pr.product_tax_id = '" . $db->escape($value) . "'";
            $db->setQuery($query);
            $res = $db->execute();
            if ($db->getNumRows($res)){
                continue;
            }
            $query = "DELETE FROM `#__jshopping_taxes` WHERE `tax_id` = '" . $db->escape($value) . "'";
            $db->setQuery($query);
            $db->execute();
            $query = "DELETE FROM `#__jshopping_taxes_ext` WHERE `tax_id` = '" . $db->escape($value) . "'";
            $db->setQuery($query);
            $db->execute();
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
        }
        $dispatcher->triggerEvent('onAfterRemoveTax', array(&$cid));
    }

}