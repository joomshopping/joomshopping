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
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die();

class AttributesGroupsModel extends BaseadminModel{
    
    protected $nameTable = 'attributesgroup';
    protected $softDelete = ['table' => '#__jshopping_attr_groups', 'key' => 'id', 'field' => 'publish'];

    // without $filters['publish'] trashed groups are excluded
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $where = '';
        if (isset($filter['publish'])) {
            $where .= ' AND publish='.(int)$filter['publish'];
        }else{
            $where .= ' AND publish>=0';
        }
        $query = "SELECT id, `".$lang->get("name")."` as name, ordering, publish FROM `#__jshopping_attr_groups` WHERE 1 ".$where." order by ordering";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    public function getList($filter = []){
        return $this->getListItems((array)$filter);
    }
    
    public function save(array $post){
        $row = JSFactory::getTable('attributesgroup');
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveAttributesGroups', array(&$post));
        $row->bind($post);
        if (!$post['id']){
            $row->ordering = null;
            $row->ordering = $row->getNextOrder();
        }        
        $row->store();
        $dispatcher->triggerEvent('onAfterSaveAttributesGroups', array(&$row));
        return $row;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        foreach($cid as $id){
            $this->delete($id);
        }
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onAfterRemoveAttributesGroups', array(&$cid));
        if ($msg){
            $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
        }
    }
    
    public function delete($id){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_attr_groups` WHERE `id`=".(int)$id;
        $db->setQuery($query);
        $db->execute();
    }
}