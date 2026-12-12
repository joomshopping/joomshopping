<?php
/**
* @version      5.11.2 12.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Model\Productlist;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
defined('_JEXEC') or die();

class VendorModel extends ListModel{

    function getCountProductsPerPage(){
        $count = isset($this->table->products_page) ? $this->table->products_page : 0;
        if (!$count){
		    $count = JSFactory::getConfig()->count_products_to_page;
        }
        return $count;
    }

    function getCountProductsToRow(){
		$count = isset($this->table->products_row) ? $this->table->products_row : 0;
        if (!$count){
		    $count = JSFactory::getConfig()->count_products_to_row;
        }
        return $count;
    }

    function getProductFieldSorting($order){
        if ($order==4) {
            $order = 1;
        }
        return JSFactory::getConfig()->sorting_products_field_s_select[$order ?? ''] ?? '';
    }

    public function getContext(){
        return "Jshoping.vendor.front.product";
    }

    public function getContextFilter(){
        $context = "Jshoping.list.front.product.vendor.".$this->table->id;
        $obj = $this;
        Factory::getApplication()->triggerEvent('onGetContextFilter', array(&$context, &$obj));
        return $context;
    }

    public function getStandartFilterListProduct(){
        return array('vendors');
    }

    public function getProductListName(){
        return 'vendor';
    }

}