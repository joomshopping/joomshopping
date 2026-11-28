<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
defined('_JEXEC') or die();

class ProductAttributTable extends ShopbaseTable{
    
    function __construct( &$_db ){
        parent::__construct('#__jshopping_products_attr', 'product_attr_id', $_db);
    }
    
    function check(){
        return 1;
    }
    
    function deleteAttributeForProduct(){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_products_attr` WHERE `product_id`=".(int)$this->product_id;
        $db->setQuery($query);
        $db->execute();    
    }
    
    function deleteAttribute($id){
        $db = $this->getDatabase();
        
        $this->load($id);
        if ($this->ext_attribute_product_id){
			JSFactory::getModel("products")->delete($this->ext_attribute_product_id);
        }
        
        $query = "DELETE FROM `#__jshopping_products_attr` WHERE `product_attr_id`=".(int)$id;
        $db->setQuery($query);
        $db->execute();
    }

    // soft delete: the combination stays in the DB with publish = -1
    function trashAttribute($id){
        $db = $this->getDatabase();
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeTrashProductAttribut', array(&$id));
        $query = "UPDATE `#__jshopping_products_attr` SET `publish`=-1 WHERE `product_attr_id`=".(int)$id;
        $db->setQuery($query);
        $db->execute();
        $app->triggerEvent('onAfterTrashProductAttribut', array(&$id));
    }

    function publishAttribute($id, $flag){
        $db = $this->getDatabase();
        $flag = $flag ? 1 : 0;
        $query = "UPDATE `#__jshopping_products_attr` SET `publish`=".$flag." WHERE `product_attr_id`=".(int)$id." AND `publish`>=0";
        $db->setQuery($query);
        $db->execute();
        return $flag;
    }

    // trashed combination of the product with the same attribute values
    function getTrashedIdByValues($product_id, array $values){
        return $this->getIdByValues($product_id, $values, "`publish`=-1");
    }

    // not trashed combination of the product with the same attribute values (except $exclude_id)
    public function getExistIdByValues($product_id, array $values, $exclude_id = 0){
        return $this->getIdByValues($product_id, $values, "`publish`>=0 AND `product_attr_id`!=".(int)$exclude_id);
    }

    protected function getIdByValues($product_id, array $values, $where_publish){
        $db = $this->getDatabase();
        $where = "";
        foreach($this->getAttrColumnIds() as $attr_id){
            $where .= " AND `attr_".$attr_id."`=".(int)($values[$attr_id] ?? 0);
        }
        $query = "SELECT `product_attr_id` FROM `#__jshopping_products_attr` WHERE `product_id`=".(int)$product_id." AND ".$where_publish.$where." ORDER BY `product_attr_id` DESC";
        $db->setQuery($query, 0, 1);
        return (int)$db->loadResult();
    }

    // ids of the dependent attributes = columns attr_N of the table
    public function getAttrColumnIds(){
        $db = $this->getDatabase();
        $ids = [];
        foreach($db->getTableColumns('#__jshopping_products_attr') as $field => $type){
            if (preg_match('/^attr_(\d+)$/', $field, $m)){
                $ids[] = (int)$m[1];
            }
        }
        return $ids;
    }

    public function isValueOfAttribute($attr_id, $value_id){
        $db = $this->getDatabase();
        $query = "SELECT COUNT(*) FROM `#__jshopping_attr_values` WHERE `value_id`=".(int)$value_id." AND `attr_id`=".(int)$attr_id;
        $db->setQuery($query);
        return (int)$db->loadResult() > 0;
    }

    // attribute column for all combinations of the product: 0 - the attribute is removed, value_id - added with this value
    public function setColumnValue($product_id, $attr_id, $value_id){
        $db = $this->getDatabase();
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeProductAttributSetColumnValue', array(&$product_id, &$attr_id, &$value_id));
        $query = "UPDATE `#__jshopping_products_attr` SET `attr_".(int)$attr_id."`=".(int)$value_id." WHERE `product_id`=".(int)$product_id;
        $db->setQuery($query);
        $db->execute();
        $app->triggerEvent('onAfterProductAttributSetColumnValue', array(&$product_id, &$attr_id, &$value_id));
    }

    // not trashed combinations with the same values as an earlier one (the first row is kept)
    public function getDuplicateIds($product_id){
        $db = $this->getDatabase();
        $fields = array_map(function($id){ return "`attr_".$id."`"; }, $this->getAttrColumnIds());
        if (!count($fields)){
            return [];
        }
        $query = "SELECT `product_attr_id`, ".implode(', ', $fields)." FROM `#__jshopping_products_attr` WHERE `product_id`=".(int)$product_id." AND `publish`>=0 ORDER BY `product_attr_id`";
        $db->setQuery($query);
        $exist = [];
        $ids = [];
        foreach($db->loadAssocList() as $row){
            $id = (int)$row['product_attr_id'];
            unset($row['product_attr_id']);
            $key = implode('_', $row);
            if (isset($exist[$key])){
                $ids[] = $id;
            }else{
                $exist[$key] = 1;
            }
        }
        return $ids;
    }
}