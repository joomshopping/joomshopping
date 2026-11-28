<?php
/**
* @version      5.11.0 22.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
defined('_JEXEC') or die();

class ProductLabelTable extends MultilangTable{
    
    function __construct( &$_db ){
        parent::__construct('#__jshopping_product_labels', 'id', $_db);
    }
    
	function getListLabels(){
		$lang = JSFactory::getLang();
		$db = $this->getDatabase();
		// all labels (also unpublished / trashed): products keep label_id, check publish before showing a label
		$query = "SELECT id, image, `".$lang->get("name")."` as name, publish FROM `#__jshopping_product_labels` ORDER BY name";
		$db->setQuery($query);
		$list = $db->loadObJectList();
		$rows = array();
		foreach($list as $row){
			$rows[$row->id] = $row;
		}
	return $rows;
    }

}