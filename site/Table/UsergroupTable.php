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

class UserGroupTable extends ShopbaseTable{

    function __construct(&$_db){
        parent::__construct('#__jshopping_usergroups', 'usergroup_id', $_db);
    }
     
    function getDefaultUsergroup(){
        $db = $this->getDatabase(); 
        $query = "SELECT `usergroup_id` FROM `#__jshopping_usergroups` WHERE `usergroup_is_default`= '1'";
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    // $publish: 1 - only published, 0 - all except the trash
    function getList($publish = 0){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $where = $publish ? "publish = 1" : "publish >= 0";
        $query = "SELECT *, `".$lang->get("name")."` as name, `".$lang->get("description")."` as description FROM `#__jshopping_usergroups` WHERE ".$where;
        $db->setQuery($query);
        $list = $db->loadObjectList();
        foreach($list as $k=>$v){
            if ($v->name==''){
                $list[$k]->name = $v->usergroup_name;
            }
        }
        return $list;
    }
	
	function getName(){
        $lang = JSFactory::getLang();
        $field = $lang->get("name");
		$name = $this->$field;
		if ($name==''){
			$name = $this->usergroup_name;
		}
		return $name;
    }
}