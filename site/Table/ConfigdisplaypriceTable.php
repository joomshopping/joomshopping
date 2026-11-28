<?php
/**
* @version      5.0.0 15.09.2018
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Factory;
defined('_JEXEC') or die();

class ConfigdisplaypriceTable extends ShopbaseTable{

    protected $_serialized_fields = ['zones'];
    
    function __construct(&$_db){
        parent::__construct('#__jshopping_config_display_prices', 'id', $_db);
    }
    
    function setZones($zones){
        $this->zones = serialize($zones);
    }
    
    function getZones(){
        if ($this->zones!=""){
            return unserialize($this->zones, ['allowed_classes' => ['stdClass']]);
        }else{
            return array();
        }
    }
    
    function getList(){
        $db = $this->getDatabase();        
        $query = "SELECT * FROM `#__jshopping_config_display_prices`";
        $db->setQuery($query);
        $list = $db->loadObJectList();
        foreach($list as $k=>$v){
            $list[$k]->countries = unserialize($v->zones, ['allowed_classes' => ['stdClass']]);
        }
        return $list;
    }
}