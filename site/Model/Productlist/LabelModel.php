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

class LabelModel extends ListModel{

    // only products with a published label
    public $default_adv_query = " AND prod.label_id IN (SELECT id FROM `#__jshopping_product_labels` WHERE publish=1) ";
    
    function getCountProductsPerPage(){       
        return JSFactory::getConfig()->count_products_to_page_label;
    }
    
    function getCountProductsToRow(){
        return JSFactory::getConfig()->count_products_to_row_label;
    }
    
    function getProductFieldSorting($order){
        if ($order==4){
            $order = 1;
        }
        return JSFactory::getConfig()->sorting_products_field_s_select[$order ?? ''] ?? '';
    }
    
    public function getContext(){
        return "jshoping.list.front.product.label";
    }
    
    public function getContextFilter(){
        $context = "jshoping.list.front.product.label";
        $obj = $this;
        Factory::getApplication()->triggerEvent('onGetContextFilter', array(&$context, &$obj));
        return $context;
    }
    
    public function getProductListName(){
        return 'label';
    }

}