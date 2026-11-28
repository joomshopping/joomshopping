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
defined('_JEXEC') or die;

class ProductFieldGroupsModel extends BaseadminModel{
    
    protected $nameTable = 'productfieldgroup';
    protected $softDelete = ['table' => '#__jshopping_products_extra_field_groups', 'key' => 'id', 'field' => 'publish'];

    /**
     * $filters['publish'] - publish value (1, 0, -1 trash), not set - all except the trash
     * $filters['active_id'] - id (or array of ids) always listed, e.g. the current value of a select
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        if (isset($filter['publish'])) {
            $where = "publish=".(int)$filter['publish'];
        } else {
            $where = "publish>=0";
        }
        $active_id = array_filter(array_map('intval', (array)($filter['active_id'] ?? [])));
        if (count($active_id)) {
            $where = "(".$where." OR id IN (".implode(',', $active_id)."))";
        }
        $query = "SELECT id, `".$lang->get("name")."` as name, ordering, publish FROM `#__jshopping_products_extra_field_groups` WHERE ".$where." order by ordering";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []){
        return count($this->getListItems($filters));
    }

    /**
     * @deprecated use getListItems()
     */
    function getList($filter = []){
        return $this->getListItems((array)$filter);
    }

    function save(array $post) {
        $productfieldgroup = JSFactory::getTable('productFieldGroup');
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveProductFieldGroup', array(&$post));
        $productfieldgroup->bind($post);
        if( !$post['id'] ) {
            $productfieldgroup->ordering = null;
            $productfieldgroup->ordering = $productfieldgroup->getNextOrder();
        }
        if( !$productfieldgroup->store() ) {
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE'));
            return 0;
        }
        $dispatcher->triggerEvent('onAfterSaveProductFieldGroup', array(&$productfieldgroup));
        return $productfieldgroup;
    }

    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $db = $this->getDatabase();
        foreach($cid as $id){
            $query = "DELETE FROM `#__jshopping_products_extra_field_groups` WHERE `id` = ".(int)$id;
            $db->setQuery($query);
            $db->execute();
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
        }
        Factory::getApplication()->triggerEvent('onAfterRemoveProductFieldGroup', array(&$cid));
    }

}