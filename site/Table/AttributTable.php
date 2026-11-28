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

class AttributTable extends MultilangTable{

    protected $_serialized_fields = ['cats'];

    function __construct(&$_db){
        parent::__construct('#__jshopping_attr', 'attr_id', $_db);
    }

    function getAllAttributes($groupordering = 1, $filter = []){
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        $ordering = "A.attr_ordering";
        if ($groupordering){
            $ordering = "G.ordering, A.attr_ordering";
        }
        $where = '';
        $group_on = '';
        if (isset($filter['publish'])) {
            $where .= ' AND A.publish='.$db->q($filter['publish']);
            // only published attributes (frontend): an unpublished or trashed group is ignored, its attributes are shown without group
            if ($filter['publish'] == 1) {
                $group_on = ' AND G.publish=1';
            }
        }
        $query = "SELECT A.attr_id, A.`".$lang->get("name")."` as name, A.`".$lang->get("description")."` as description, A.attr_type, A.independent, A.allcats, A.cats, A.attr_ordering, G.`".$lang->get("name")."` as groupname, G.id as group_id, required, A.publish
                  FROM `#__jshopping_attr` as A left Join `#__jshopping_attr_groups` as G on A.`group`=G.id".$group_on."
                  WHERE 1 ".$where."
                  ORDER BY ".$ordering;
        $db->setQuery($query);
        $rows = $db->loadObJectList();
        foreach($rows as $k=>$v){
            if ($v->allcats){
                $rows[$k]->cats = array();
            }else{
                $rows[$k]->cats = unserialize($v->cats, ['allowed_classes' => ['stdClass']]);
            }
        }
    return $rows;
    }
    
    function getTypeAttribut($attr_id){
        $db = $this->getDatabase();
        $query = "select attr_type from #__jshopping_attr where `attr_id`='".$db->escape($attr_id)."'";
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    function setCategorys($cats){
        $this->cats = serialize($cats);
    }
      
    function getCategorys(){
        if ($this->cats!=""){
            return unserialize($this->cats, ['allowed_classes' => ['stdClass']]);
        }else{
            return array();
        }
    }
    
    public function getNextOrder($where = ''){
        $db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('MAX(attr_ordering)')
			->from($this->_tbl);

		if ($where){
			$query->where($where);
		}
		$db->setQuery($query);
		$max = (int) $db->loadResult();
		return ($max + 1);
	}
    
    public function addNewFieldProductsAttr(){
        $db = $this->getDatabase();
        $table = "#__jshopping_products_attr";
        $field = "attr_".$this->attr_id;
        $listfields = $db->getTableColumns($table);
        if (!isset($listfields[$field])){
            $query = "ALTER TABLE ".$db->qn($table)." ADD ".$db->qn($field)."  INT(11) NOT NULL";
            $db->setQuery($query);
            $db->execute();
        }
    }
    
    public function reorder($where = '', $fieldordering = 'ordering'){
		return parent::reorder($where, 'attr_ordering');
    }

    public function store($updateNulls = false) {
		$result = parent::store($updateNulls);
        if ($this->independent == 0){
            $this->addNewFieldProductsAttr();
        }
		return $result;
	}

}