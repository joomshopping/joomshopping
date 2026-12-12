<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Model; 
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die;

class VendorsModel extends BaseadminModel{
    
    protected $nameTable = 'vendor';
    
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $limitstart = $limit['limitstart'] ?? null;
        $limit = $limit['limit'] ?? null;
        $text_search = $filters['text_search'] ?? '';
        $db = $this->getDatabase();
        $where = "";
        if ($text_search){
            $search = $db->escape($text_search);
            $where .= " and (f_name like '%".$search."%' or l_name like '%".$search."%' or email like '%".$search."%') ";
        }
        $query = "SELECT * FROM `#__jshopping_vendors` where 1 ".$where." ORDER BY id DESC";
        $db->setQuery($query, $limitstart, $limit);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []){
        $text_search = $filters['text_search'] ?? '';
        $db = $this->getDatabase();
        $where = "";
        if ($text_search){
            $search = $db->escape($text_search);
            $where .= " and (f_name like '%".$search."%' or l_name like '%".$search."%' or email like '%".$search."%') ";
        }
        $query = "SELECT COUNT(id) FROM `#__jshopping_vendors` where 1 ".$where;
        $db->setQuery($query);
        return $db->loadResult();
    }

    function getNamesVendors() {
        $db = $this->getDatabase();
        $query = "SELECT id, f_name, l_name FROM `#__jshopping_vendors` ORDER BY f_name, l_name DESC";
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllVendors($limitstart, $limit, $text_search = ""){
        return $this->getListItems(['text_search' => $text_search], [], ['limitstart' => $limitstart, 'limit' => $limit]);
    }

    /**
     * @deprecated use getCountItems()
     */
    function getCountAllVendors($text_search = ""){
        return $this->getCountItems(['text_search' => $text_search]);
    }

    function getAllVendorsNames($main_id_null = 0){
        $db = $this->getDatabase();
        $query = "SELECT id, concat(f_name, ' ', l_name) as name, `main` FROM `#__jshopping_vendors` ORDER BY name";
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        if ($main_id_null){
            foreach($rows as $k=>$v){
                if ($v->main) $rows[$k]->id = 0;
            }
        }
        return $rows;
    }

    function getIdVendorForUserId($id){
        $db = $this->getDatabase();
        $query = "SELECT id FROM `#__jshopping_vendors` where user_id='".$db->escape($id)."'";
        $db->setQuery($query);
        return $db->loadResult();
    }

    function save(array $post){
        $vendor = JSFactory::getTable('vendor');
        $dispatcher = Factory::getApplication();
        $vendor->load($post["id"]);
        if (isset($post['publish'])){
            $post['publish'] = (int)$post['publish'];
        }
        if (isset($post['user_id'])){
            $post['user_id'] = (int)$post['user_id'];
        }
        $dispatcher->triggerEvent('onBeforeSaveVendor', array(&$post));
        $vendor->bind($post);
        JSFactory::loadLanguageFile();
        if (!$vendor->check()){            
            $this->setError($vendor->getError());
            return 0;
        }
        if (!$vendor->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$vendor->getError());
            return 0;
        }
        $dispatcher->triggerEvent('onAfterSaveVendor', array(&$vendor));
        return $vendor;
    }

    function deleteList(array $cid, $msg = 1){
        $res = array();
        $app = Factory::getApplication();
        $vendor = JSFactory::getTable('vendor');
        $db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveVendor', array(&$cid));
        foreach($cid as $id) {
            $query = "select count(*) from `#__jshopping_products` where `vendor_id`=" . intval($id);
            $db->setQuery($query);
			if( !$db->loadResult() ){
                $query = "delete from `#__jshopping_vendors` where id='" . $db->escape($id) . "' and main=0";
                $db->setQuery($query);
                $db->execute();
                $res[ $id ] = true;
            } else {
                $vendor->load($id);
                if ($msg){
                    $app->enqueueMessage(sprintf(Text::_('JSHOP_ITEM_ALREADY_USE'), $vendor->f_name . " " . $vendor->l_name), 'error');
                }
                $res[ $id ] = false;
            }
        }
        $dispatcher->triggerEvent('onAfterRemoveVendor', array(&$cid));
        return $res;
    }

}