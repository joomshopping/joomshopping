<?php
/**
* @version      5.11.0 22.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
defined('_JEXEC') or die();

class ProductFieldGroupTable extends MultilangTable{
    
    function __construct( &$_db ){
        parent::__construct('#__jshopping_products_extra_field_groups', 'id', $_db );
    }
    
    // $publish = 1 - only published groups, otherwise all except the trash
    function getList($publish = 0){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang(); 
        $where = $publish ? "publish=1" : "publish>=0";
        $query = "SELECT id, `".$lang->get("name")."` as name, ordering, publish FROM `#__jshopping_products_extra_field_groups` WHERE ".$where." order by ordering";
        $db->setQuery($query);
        return $db->loadObJectList();
    }
    
}