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

class DeliveryTimesTable extends MultilangTable{
    
    function __construct( &$_db ){
        parent::__construct( '#__jshopping_delivery_times', 'id', $_db );
    }
    
    function getDeliveryTimes(){
        $db = $this->getDatabase();    
        $lang = JSFactory::getLang();     
        $query = "SELECT id, `".$lang->get('name')."` as name FROM `#__jshopping_delivery_times` WHERE publish >= 0 ORDER BY name";
        $db->setQuery($query);
        return $db->loadObJectList();
    }
        
}