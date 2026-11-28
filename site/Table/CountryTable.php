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

class CountryTable extends MultilangTable{
    
    public $ordering = null;

    function __construct(&$_db){
        parent::__construct('#__jshopping_countries', 'country_id', $_db);
    }

    /**
    * @param int $publish 1 - only published, 0 - all except the trash
    * @param mixed $current id or ids of countries that are always included (current value of a select)
    */
    function getAllCountries($publish = 1, $current = null){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $JshopConfig = JSFactory::getConfig();
        $where = ($publish)?("country_publish = 1"):("country_publish >= 0");
        $current = array_filter(array_map('intval', (array)$current));
        if (count($current)){
            $where = "(".$where." OR country_id IN (".implode(',', $current)."))";
        }
        $where = " WHERE ".$where." ";
        $ordering = "ordering";
        if ($JshopConfig->sorting_country_in_alphabet) $ordering = "name";
        $query = "SELECT country_id, `".$lang->get("name")."` as name FROM `#__jshopping_countries` ".$where." ORDER BY ".$ordering;
        $db->setQuery($query);
        return $db->loadObJectList();
    }
	
	public function getCountryIdFromCode2($code2){
		$db = $this->getDatabase();			
		$query = "select country_id from `#__jshopping_countries` where country_code_2='".$db->escape($code2)."'";
		$db->setQuery($query);
        return $db->loadResult();
	}
	
	public function getCountryIdFromCode($code){
		$db = $this->getDatabase();			
		$query = "select country_id from `#__jshopping_countries` where country_code='".$db->escape($code)."'";
		$db->setQuery($query);
        return $db->loadResult();
	}

}