<?php
/**
* @version      5.9.2 15.04.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Factory;
defined('_JEXEC') or die();

class ProductToFieldTable extends ShopbaseTable{
    
    function __construct(&$_db){
        parent::__construct('#__jshopping_products_to_extra_fields', 'product_id', $_db);
    }
	
	public function store($updateNulls = false) {
		$db = $this->getDatabase();
		$this->delete();
		return $db->insertObject($this->_tbl, $this, $this->_tbl_keys[0]);
	}

}