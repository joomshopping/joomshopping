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
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die;

class UsergroupsModel extends BaseadminModel{
    
    protected $nameTable = 'usergroup';
    protected $softDelete = ['table' => '#__jshopping_usergroups', 'key' => 'usergroup_id', 'field' => 'publish'];

    /**
    * @param array $filters text_search, publish (exact value, without it the trash is excluded),
    *   with_trash (1 - include the trash), current (id or ids, always included)
    */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $ordering = "usergroup_id";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $where = '';
        if (isset($filter['text_search'])) {
            $where .= " AND (`".$lang->get("name")."` LIKE ".$db->q('%'.$filter['text_search'].'%').")";
        }
        $where_publish = '';
        if (isset($filter['publish'])) {
            $where_publish = "`publish` = ".(int)$filter['publish'];
        } elseif (empty($filter['with_trash'])) {
            $where_publish = "`publish` >= 0";
        }
        $current = array_filter(array_map('intval', (array)($filter['current'] ?? [])));
        if ($where_publish && count($current)) {
            $where_publish = "(".$where_publish." OR `usergroup_id` IN (".implode(',', $current)."))";
        }
        if ($where_publish) {
            $where .= " AND ".$where_publish;
        }
        $query = "SELECT * FROM `#__jshopping_usergroups` WHERE 1 ".$where." ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllUsergroups'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllUsergroups($order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir]);
    }

    function resetDefaultUsergroup(){
        $db = $this->getDatabase();
        $query = "SELECT `usergroup_id` FROM `#__jshopping_usergroups` WHERE `usergroup_is_default`= '1'";
        $db->setQuery($query);
        $usergroup_default = $db->loadResult();
        $query = "UPDATE `#__jshopping_usergroups` SET `usergroup_is_default` = '0'";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        $db->execute();
    }

    function setDefaultUsergroup($usergroup_id){
        $db = $this->getDatabase();
        $query = "UPDATE `#__jshopping_usergroups` SET `usergroup_is_default` = '1' WHERE `usergroup_id`= '".$db->escape($usergroup_id)."'";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        $db->execute();
    }

    function getDefaultUsergroup(){
        $db = $this->getDatabase();
        $query = "SELECT `usergroup_id` FROM `#__jshopping_usergroups` WHERE `usergroup_is_default`= '1'";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        return $db->loadResult();
    }

    public function getPrepareDataSave($input){
        $post = $input->post->getArray();
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $lang = JSFactory::getLang();
        foreach($languages as $v){
            $post['name_' . $v->language] = trim($post['name_' . $v->language]);
            $post['description_' . $v->language] = $input->get('description' . $v->id, '', 'RAW');
        }
        $post['usergroup_name'] = $post[$lang->get("name")];
        $post['usergroup_description'] = $post[$lang->get("description")];
        return $post;
    }

    function save(array $post){
		$usergroup = JSFactory::getTable('userGroup');
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveUserGroup', array(&$post));
        if (isset($post['usergroup_discount'])){
            $post['usergroup_discount'] = Helper::saveAsPrice($post['usergroup_discount']);
        }
		$usergroup->bind($post);
		if ($usergroup->usergroup_is_default && $usergroup->publish != 1){
            $usergroup->publish = 1;
        }
		if ($usergroup->usergroup_is_default){
			$default_usergroup_id = $this->resetDefaultUsergroup();
		}
		if (!$usergroup->store()){
			$this->setDefaultUsergroup($default_usergroup_id);
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$usergroup->getError());
            return 0;
		}
        $dispatcher->triggerEvent('onAfterSaveUserGroup', array(&$usergroup));
        return $usergroup;
    }

    // the default group can not be unpublished or moved to the trash
    protected function removeDefaultUsergroupFromList(array $cid){
        $default_id = (int)$this->getDefaultUsergroup();
        $list = [];
        foreach($cid as $id){
            if ($default_id && (int)$id == $default_id){
                Factory::getApplication()->enqueueMessage(Text::_('JSHOP_USERGROUP_DEFAULT_CANNOT_UNPUBLISH'), 'warning');
                continue;
            }
            $list[] = $id;
        }
        return $list;
    }

    public function publish(array $cid, $flag){
        if ($flag < 1){
            $cid = $this->removeDefaultUsergroupFromList($cid);
        }
        parent::publish($cid, $flag);
    }

    public function trashList(array $cid, $msg = 1){
        $cid = $this->removeDefaultUsergroupFromList($cid);
        parent::trashList($cid, $msg);
    }

    function deleteList(array $cid, $msg = 1){
		$db = $this->getDatabase();
        $app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveUserGroup', array(&$cid));
		$res = array();
		foreach($cid as $id){
			$query = "SELECT `usergroup_name` FROM `#__jshopping_usergroups` WHERE `usergroup_id` = ".(int)$id;
			$db->setQuery($query);
			$usergroup_name = $db->loadResult();
            
			$query = "DELETE FROM `#__jshopping_usergroups` WHERE `usergroup_id` = ".(int)$id;
			$db->setQuery($query);
			$db->execute();
            
            if ($msg){
                $app->enqueueMessage(sprintf(Text::_('JSHOP_USERGROUP_DELETED'), $usergroup_name), 'message');
            }
            $res[$id] = true;
		}
        $dispatcher->triggerEvent('onAfterRemoveUserGroup', array(&$cid));
        return $res;
    }

}