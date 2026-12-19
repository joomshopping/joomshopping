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

class AttributModel extends BaseadminModel{
    
    protected $tableFieldOrdering = 'attr_ordering';

    protected $formMarkers = [
        'category_id_send' => ['category_id'],
    ];
    protected $softDelete = ['table' => '#__jshopping_attr', 'key' => 'attr_id', 'field' => 'publish'];

    public function getNameAttribut($attr_id) {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = "SELECT `".$lang->get("name")."` as name FROM `#__jshopping_attr` WHERE attr_id=".$db->q($attr_id);
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    /**
     * $filters: text_search, publish (without it trashed attributes are excluded), used, categorys
     * $params: result (0 - list, 1 - [attr_id => obj], 2 - ['independent' => [], 'dependent' => []]),
     *   categorys (replaces $filters['categorys']), show_trash (1 - include the trash),
     *   calculate_product_count, not_delete_for_category
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $result = $params['result'] ?? null;
        $categorys = array_key_exists('categorys', $params) ? $params['categorys'] : ($filters['categorys'] ?? null);
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit);
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        $ordering = "A.attr_ordering asc";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $where = '';
        if (isset($filter['text_search'])) {
            $where .= " AND (A.`".$lang->get("name")."` LIKE ".$db->q('%'.$filter['text_search'].'%').")";
        }
        if (isset($filter['publish'])) {
            $where .= ' AND A.publish='.$db->q($filter['publish']);
        }elseif (!($params['show_trash'] ?? 0)) {
            $where .= ' AND A.publish>=0';
        }
        $query = "SELECT A.attr_id, A.`".$lang->get("name")."` as name, A.attr_type, A.attr_ordering, A.independent, A.allcats, A.cats, A.required, A.publish, G.`".$lang->get("name")."` as groupname
                  FROM `#__jshopping_attr` as A left join `#__jshopping_attr_groups` as G on A.`group`=G.id
                  WHERE 1 ".$where."
                  ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllAttributes'));
        $db->setQuery($query);
        $list = $db->loadObjectList();

        if ($params['calculate_product_count'] ?? 0) {
            foreach ($list as $k => $row){
                $list[$k]->count_products = $this->getProductCount($row->attr_id);
            }
            if (isset($filter['used'])) {
                foreach ($list as $k => $row){
                    if ($filter['used'] && $row->count_products == 0) {
                        unset($list[$k]);
                    } elseif (!$filter['used'] && $row->count_products > 0) {
                        unset($list[$k]);
                    }
                }
            }
        }
                
        if (is_array($categorys) && count($categorys)){
            foreach($list as $k=>$v){
                if (!$v->allcats){
                    if ($v->cats!=""){
                        $cats = unserialize($v->cats, ['allowed_classes' => ['stdClass']]);
                    }else{
                        $cats = array();
                    }
                    $enable = 0;
                    foreach($categorys as $cid){
                        if (in_array($cid, $cats)) $enable = 1;
                    }
                    if (!$enable){
                        if (isset($params['not_delete_for_category']) && $params['not_delete_for_category'] == 1) {
                            $list[$k]->hidden_for_category = 1;
                        } else {
                            unset($list[$k]);
                        }
                    }
                }
            } 
        }
        
        if ($result==0){
            return $list;
        }
        if ($result==1){
            $attributes_format1 = array();
            foreach($list as $v){
                $attributes_format1[$v->attr_id] = $v;
            }
            return $attributes_format1;
        }
        if ($result==2){
            $attributes_format2 = array();
            $attributes_format2['independent']= array();
            $attributes_format2['dependent']= array();
            foreach($list as $v){
                if ($v->independent) $key_dependent = "independent"; else $key_dependent = "dependent";
                $attributes_format2[$key_dependent][$v->attr_id] = $v;
            }
            return $attributes_format2;
        }
    }

    /**
     * @deprecated use getListItems()
     */
    public function getAllAttributes($result = 0, $categorys = null, $order = null, $orderDir = null, $params = [], $filter = []){
        $params = (array)$params;
        $params['result'] = $result;
        $params['categorys'] = $categorys;
        return $this->getListItems((array)$filter, ['order' => $order, 'dir' => $orderDir], [], $params);
    }

    function getPrepareDataSave($input){
        $post = $input->post->getArray();
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        foreach($languages as $lang){
            $post['description_'.$lang->language] = $input->get('description_'.$lang->language, '', 'RAW');
        }
        return $this->prepareFormMarkers($post);
    }
    
    public function save(array $post){
		$attr_id = $post['attr_id'];
        $dispatcher = Factory::getApplication();
        $attribut = JSFactory::getTable('attribut');
        $dispatcher->triggerEvent('onBeforeSaveAttribut', array(&$post));
        if (!$attr_id){
            $post['attr_ordering'] = $attribut->getNextOrder();
        }
        $attribut->bind($post);
        if (isset($post['category_id'])){
            $categorys = $post['category_id'];
            if (!is_array($categorys)){
                $categorys = array();
            }
            $attribut->setCategorys($categorys);
        }
        if (!$attribut->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE'));
            return 0;
        }
        $dispatcher->triggerEvent('onAfterSaveAttribut', array(&$attribut));
        return $attribut;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();	
        $dispatcher->triggerEvent('onBeforeRemoveAttribut', array(&$cid));
		foreach($cid as $value){
			$this->delete(intval($value));
		}
        $dispatcher->triggerEvent('onAfterRemoveAttribut', array(&$cid));
        if ($msg){
            $app->enqueueMessage(Text::_('JSHOP_ATTRIBUT_DELETED'), 'message');
        }
    }
	
	public function delete($id){
		$this->deleteAttribute($id);
		$this->deleteAttributeValues($id);
		$this->deleteProductAttribute($id);
	}
	
	public function deleteAttribute($id){
		$db = $this->getDatabase();		
		$query = "DELETE FROM `#__jshopping_attr` WHERE `attr_id`='".$db->escape($id)."'";
		$db->setQuery($query);
		$db->execute();
	}
	
	public function deleteAttributeValues($id){
		$db = $this->getDatabase();
		
		$attr_values = $this->getListAttributeValues($id);
		foreach($attr_values as $attr_val){
			if ($attr_val->image){
				@unlink(JSFactory::getConfig()->image_attributes_path."/".Helper::getSafeFileName($attr_val->image));
			}
		}
		
		$query = "delete from `#__jshopping_attr_values` where `attr_id` = '".$db->escape($id)."' ";
		$db->setQuery($query);
		$db->execute();
	}
	
	public function getListAttributeValues($id){
		$db = $this->getDatabase();
		$query = "select * from `#__jshopping_attr_values` where `attr_id` = '".$db->escape($id)."' ";
		$db->setQuery($query);
		return $db->loadObjectList();
	}
	
	public function deleteProductAttribute($id){
		$this->deleteProductAttributeDependent($id);
		$this->deleteProductAttributeNotDependent($id);
	}
	
	public function deleteProductAttributeDependent($id){
		$db = $this->getDatabase();
		$query="ALTER TABLE `#__jshopping_products_attr` DROP `attr_".(int)$id."`";
		$db->setQuery($query);
		$db->execute();
	}
	
	public function deleteProductAttributeNotDependent($id){
		$db = $this->getDatabase();
		$query = "delete from `#__jshopping_products_attr2` where `attr_id` = '".$db->escape($id)."' ";
		$db->setQuery($query);
		$db->execute();
	}

	public function getProductCount($attr_id) {
		$attribut = JSFactory::getTable('attribut');
		$attribut->load($attr_id);
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		if($attribut->independent){
			$query->select('COUNT(DISTINCT ' . $db->quoteName('product_id') . ')')
			      ->from($db->quoteName('#__jshopping_products_attr2'))
			      ->where($db->quoteName('attr_id') . ' = ' . $db->quote($attr_id));
		}else{
			$field = 'attr_' . $attr_id;
			$query->select('COUNT(DISTINCT ' . $db->quoteName('product_id') . ')')
			      ->from($db->quoteName('#__jshopping_products_attr'))
			      ->where($db->quoteName($field) . ' != 0');
		}
		$db->setQuery($query);
		return $db->loadResult();
	}
    
}