<?php
/**
* @version      5.11.2 14.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die();

class ProductfieldsModel extends BaseadminModel{
    
    protected $nameTable = 'productfield';

    protected $formMarkers = [
        'category_id_send' => ['category_id'],
    ];
    protected $softDelete = ['table' => '#__jshopping_products_extra_fields', 'key' => 'id', 'field' => 'publish'];

    /**
     * $filters['publish'] - publish value (1, 0, -1 trash), not set - all except the trash
     * $filters['with_trash'] = 1 - all fields, also the trashed ones (no publish filter)
     * $filters: group, text_search, category_id, used
     * $params: groupordering, printCatName, calculate_product_count
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $groupordering = $params['groupordering'] ?? 0;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        $printCatName = $params['printCatName'] ?? 0;
        unset($filters, $orderBy, $limit);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $ordering = "F.ordering";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        if ($groupordering){
            $ordering = "G.ordering, ".$ordering;
        }        
        $where = '';
		$_where = array();
		if (isset($filter['group']) && $filter['group']){
            $_where[] = " F.group = '".$db->escape($filter['group'])."' ";
        }
		if (isset($filter['text_search']) && $filter['text_search']){
            $text_search = $filter['text_search'];
            $word = addcslashes($db->escape($text_search), "_%");
            $_where[]=  "(LOWER(F.`".$lang->get('name')."`) LIKE '%" . $word . "%' OR LOWER(F.`".$lang->get('description')."`) LIKE '%" . $word . "%' OR F.id LIKE '%" . $word . "%')";
        }
        if (isset($filter['publish'])) {
            $_where[] = ' F.publish='.$db->q($filter['publish']);
        } elseif (empty($filter['with_trash'])) {
            $_where[] = ' F.publish>=0';
        }
		if (count($_where)>0){
			$where = " WHERE ".implode(" AND ",$_where);
		}
        $query = "SELECT F.id, F.`".$lang->get("name")."` as name, F.`".$lang->get("description")."` as description, F.allcats, F.type, F.cats, F.ordering, F.`group`, G.`".$lang->get("name")."` as groupname, multilist, F.publish 
                    FROM `#__jshopping_products_extra_fields` as F 
                    left join `#__jshopping_products_extra_field_groups` as G on G.id=F.group ".
                    $where." order by ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        if (isset($filter['category_id']) && $filter['category_id']){
            foreach($rows as $k=>$v){
                if (!$v->allcats){
                    $_cats = (array)(unserialize($v->cats, ['allowed_classes' => ['stdClass']]) ?? []);
                    if (!in_array($filter['category_id'], $_cats)){
                        unset($rows[$k]);
                    }
                }
            }
        }
        if ($printCatName){
            $_categories = JSFactory::getModel("categories");
            $listCats = $_categories->getAllList(1);
            foreach($rows as $k=>$v){
                if ($v->allcats){
                    $rows[$k]->printcat = Text::_('JSHOP_ALL');
                }else{
                    $printcat = '';
                    $catsnames = array();
                    $_cats = (array)(unserialize($v->cats, ['allowed_classes' => ['stdClass']]) ?? []);
                    foreach($_cats as $cat_id){
                        $catsnames[] = $listCats[$cat_id] ?? '';
                        $printcat = implode(", ", $catsnames);
                    }
                    $rows[$k]->printcat = $printcat;
                }
            }
        }
        if ($params['calculate_product_count'] ?? 0) {
            foreach ($rows as $k => $row){
                $rows[$k]->count_products = $this->getProductCount($row->id);
            }
            if (isset($filter['used'])) {
                foreach ($rows as $k => $row){
                    if ($filter['used'] && $row->count_products == 0) {
                        unset($rows[$k]);
                    } elseif (!$filter['used'] && $row->count_products > 0) {
                        unset($rows[$k]);
                    }
                }
            }
        }
        return $rows;
    }

    public function getCountItems(array $filters = [], array $params = []){
        return count($this->getListItems($filters));
    }

    /**
     * @deprecated use getListItems()
     */
    public function getList($groupordering = 0, $order = null, $orderDir = null, $filter = array(), $printCatName = 0, $params = []){
        $params = (array)$params;
        $params['groupordering'] = $groupordering;
        $params['printCatName'] = $printCatName;
        return $this->getListItems((array)$filter, ['order' => $order, 'dir' => $orderDir], [], $params);
    }

	public function getPrepareDataSave($input){
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $post = $input->post->getArray();
        foreach($languages as $lang){
            $post['description_'.$lang->language] = $input->get('description_'.$lang->language, '', 'RAW');
        }
        return $this->prepareFormMarkers($post);
    }
    
    public function save(array $post){
        $id = (int)($post["id"] ?? 0);
        $productfield = JSFactory::getTable('productfield');
        if (isset($post['type'])){
            $post['multilist'] = 0;
            if ($post['type']==-1){
                $post['type'] = 0;
                $post['multilist'] = 1;
            }
        }
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeSaveProductField', array(&$post));
        if ($id) {
            $productfield->load($id);
            $old_type = $productfield->type;
            $old_multilist = $productfield->multilist;
            if ($old_type == 1 && isset($post['type']) && $post['type'] != 1) {
                $this->converProductDataDeprecatedTextToList($id, $post['type']);
            }
        }
        $productfield->bind($post);
        if (isset($post['category_id'])){
            $categorys = $post['category_id'];
            if (!is_array($categorys)){
                $categorys = [];
            }
            $productfield->setCategorys($categorys);
        } elseif (!$id){
            $productfield->setCategorys([]);
        }
        if (!$id){
            $productfield->ordering = null;
            $productfield->ordering = $productfield->getNextOrder();
        }
        if (!$productfield->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')." ".$productfield->getError());
            return 0; 
        }
        if (!$id){
            $productfield->addNewFieldProducts();
        } else {
            if ($old_type != $productfield->type || $old_multilist != $productfield->multilist) {
                $productfield->updateFieldProducts();
            }
        }
        $app->triggerEvent('onAfterSaveProductField', array(&$productfield));
        return $productfield;
    }
    
    public function deleteList(array $cid, $msg = 1) {
        $app = Factory::getApplication();
        $res = array();
        $app->triggerEvent('onBeforeRemoveProductField', array(&$cid));
        foreach($cid as $id){
            $this->deleteAllValueFromField($id);
            $productfield = JSFactory::getTable('productfield');
            $productfield->id = $id;
            $productfield->deleteFieldProducts();
            if ($productfield->delete()) {
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
                }
                $res[$id] = true;
            } else {
                $res[$id] = false;
            }
        }
        $app->triggerEvent('onAfterRemoveProductField', array(&$cid, &$res));
        return $res;
    }

    public function deleteAllValueFromField($field_id) {
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_products_extra_field_values` WHERE `field_id`=".$db->q($field_id);
        $db->setQuery($query);
        $db->execute();
    }

    public function getTypes($show_deprecated = 0){
        $types = [
            0 => Text::_('JSHOP_LIST'),
            -1 => Text::_('JSHOP_MULTI_LIST'),
            3 => Text::_('JSHOP_TEXT')." (".Text::_('JSHOP_SAVE_UNIQUE').")",
            2 => Text::_('JSHOP_TEXT'),
            1 => Text::_('JSHOP_TEXT')." (".Text::_('JSHOP_DEPRECATED').")",
        ];
        if (!$show_deprecated) {
            unset($types[1]);
        }
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeGetTypesProductField', array(&$types, &$show_deprecated));
        return $types;
    }

    public function getListProducsValueByExtraFieldId($id) {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $field = 'extra_field_'.(int)$id;
        $query->select($db->qn(['product_id', $field]))
            ->from($db->qn('#__jshopping_products_to_extra_fields'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function converProductDataDeprecatedTextToList($id, $new_type) {
        $modelVal = JSFactory::getModel('ProductFieldValues');
        $field = 'extra_field_'.(int)$id;
        $list = $this->getListProducsValueByExtraFieldId($id);
        $langs = JSFactory::getModel('Languages')->getAllTags();
        foreach ($list as $item) {
            if ($item->$field !== '') {
                Helper::saveToLog('convert_extrafield_dep_text.log', 'pid: '.$item->product_id.' efid: '.$id.' val: '.$item->$field);
                $data = ['id' => 0, 'field_id' => $id];
                foreach($langs as $lang) {
                    $data['name_'.$lang] = $item->$field;
                }
                if ($new_type != 2) {
                    $data['_save_unique'] = 1;
                }
                $productfieldvalue = $modelVal->save($data);
                $modelVal->updateProductValue($item->product_id, $id, $productfieldvalue->id);
                Helper::saveToLog('convert_extrafield_dep_text.log', 'new vid: '.$productfieldvalue->id);
            }
        }
    }

    public function getListForCats($categorys = []) {
        $list = $this->getListItems([], [], [], ['groupordering' => 1]);
        $res = [];
        foreach($list as $v){
            $insert = 0;
            if ($v->allcats==1){
                $insert = 1;
            } else {
                $cats = (array)(unserialize($v->cats, ['allowed_classes' => ['stdClass']]) ?? []);
                foreach($categorys as $catid){
                    if (in_array($catid, $cats)) $insert = 1;
                }
            }
            if ($insert) {
                $res[$v->id] = $v;
            }
        }
        return $res;
    }

    public function getListIdByType($type) {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $query->select('id')
            ->from($db->qn('#__jshopping_products_extra_fields'))
            ->where($db->qn('type').' = '.(int)$type);
        $db->setQuery($query);
        return $db->loadColumn();
    }

	public function getProductCount($field_id, $product_ids = []) {
		$productfield = JSFactory::getTable('productfield');
		$productfield->load($field_id);
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		$field = 'extra_field_' . $field_id;

		$query->select('COUNT(product_id)')
		      ->from($db->qn('#__jshopping_products_to_extra_fields'))
		      ->where($db->qn($field) . ' != ' . $db->q(''));
		if ($productfield->type != 1) {
			$query->where($db->qn($field) . ' != 0');
		}
        if ($product_ids) {
            $product_ids = array_map(function($item){return intval($item);}, $product_ids);
            $query->where($db->qn('product_id')." IN (".implode(',', $product_ids).")");
        }
		$db->setQuery($query);
		return $db->loadResult();
	}

	public function getProductsFieldValues($field_id, $product_ids = [], $ret = '') {
		$productfield = JSFactory::getTable('productfield');
		$productfield->load($field_id);
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		$field = 'extra_field_' . (int)$field_id;

		$query->select('DISTINCT ' . $db->qn($field))
		      ->from($db->qn('#__jshopping_products_to_extra_fields'));
		if ($product_ids) {
			$product_ids = array_map(function($item){return intval($item);}, $product_ids);
			$query->where($db->qn('product_id') . " IN (" . implode(',', $product_ids) . ")");
		}
		$db->setQuery($query);
		$rows = $db->loadColumn();

		// products without a row in the table have no value for this field
		$empty = false;
		if ($product_ids) {
			$product_ids = array_unique($product_ids);
			$query = $db->getQuery(true);
			$query->select('COUNT(DISTINCT ' . $db->qn('product_id') . ')')
			      ->from($db->qn('#__jshopping_products_to_extra_fields'))
			      ->where($db->qn('product_id') . " IN (" . implode(',', $product_ids) . ")");
			$db->setQuery($query);
			$empty = $db->loadResult() < count($product_ids);
		}

		$values = [];
		if ($productfield->type == 1) {
			foreach ($rows as $row) {
				$values[] = (string)$row;
			}
			if ($empty) {
				$values[] = '';
			}
			return array_values(array_unique($values));
		}
		if ($empty) {
			$values[] = 0;
		}

		foreach ($rows as $row) {
			if ($productfield->multilist) {
				foreach (explode(',', (string)$row) as $value) {
					$values[] = (int)$value;
				}
			} else {
				$values[] = (int)$row;
			}
		}
		$values = array_values(array_unique($values));
		sort($values);
        if ($ret == 'name') {
            static $all_names;
            if (!isset($all_names)) {
                // also unpublished / trashed values: the products keep them
                $all_names = JSFactory::getModel('productfieldvalues')->getAllList(1, 'ordering', ['with_trash' => 1]);
            }
            $names = $all_names;
            $res = [];
            foreach ($values as $value) {
                $res[] = $names[$value] ?? '';
            }
            return $res;
        }
        return $values;
	}

}