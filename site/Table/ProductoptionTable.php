<?php
/**
* @version      5.11.1 03.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Factory;
defined('_JEXEC') or die();

class ProductOptionTable extends ShopbaseTable{

    const DISPLAY_HIDE = 0;
    const DISPLAY_FRONT = 1;

    function __construct( &$_db ){
        parent::__construct('#__jshopping_products_option', 'id', $_db);
    }
    
    function getProductOption($product_id, $key){
        $db = $this->getDatabase();
        $query = "SELECT `value` FROM `#__jshopping_products_option` WHERE product_id = '".$db->escape($product_id)."' AND `key`='".$db->escape($key)."' ";
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    function getProductOptions($product_id){
        $db = $this->getDatabase();
        $query = "SELECT `key`, `value` FROM `#__jshopping_products_option` WHERE product_id='".$db->escape($product_id)."'";
        $db->setQuery($query);
        $list = $db->loadObJectList();
        $rows = array();
        foreach($list as $k=>$v){
            $rows[$v->key] = $v->value;
        }
    return $rows;
    }
    
    function getProductOptionList($array_product_id, $key, $setforallproducts = 1){
        $db = $this->getDatabase();
        if (!count($array_product_id) || !is_array($array_product_id)){
            return array();
        }
		$ids = implode(',', $db->q($array_product_id));
        $query = "SELECT `product_id`, `value` FROM `#__jshopping_products_option` WHERE product_id IN (".$ids.") AND `key`=".$db->q($key);
        $db->setQuery($query);
        $list = $db->loadObJectList('product_id');         
        $rows = array();
        foreach($array_product_id as $pid){
            if (isset($list[$pid])){
                $rows[$pid] = $list[$pid]->value;
            }else{
                if ($setforallproducts){
                    $rows[$pid] = '';
                }
            }
        }
        return $rows;
    }

    public function getProductOptionsFull($product_id, $hide = 0){
        $db = $this->getDatabase();
        $query = "SELECT `id`, `key`, `value`, `display`, `hide` FROM `#__jshopping_products_option` WHERE `product_id`=".(int)$product_id;
        if (isset($hide)){
            $query .= " AND `hide`=".(int)$hide;
        }
        $query .= " ORDER BY `id`";
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getProductOptionsDisplay($product_id, $display = self::DISPLAY_FRONT){
        $db = $this->getDatabase();
        $query = "SELECT `key`, `value` FROM `#__jshopping_products_option` WHERE `product_id`=".(int)$product_id." AND `display`=".(int)$display." ORDER BY `id`";
        $db->setQuery($query);
        return $db->loadObjectList();
    }

}