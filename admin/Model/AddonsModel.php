<?php
/**
* @version      5.11.2 14.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model;

use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;

defined('_JEXEC') or die();

class AddonsModel extends BaseadminModel{

    protected $nameTable = 'addon';

    protected $formMarkers = [
        'params_send' => ['params'],
    ];

    public function getPrepareDataSave($input){
        $post = $input->post->getArray();
        $params = $input->post->get('params', null, 'RAW');
        if (isset($params)){
            $post['params'] = $params;
        }
        return $this->prepareFormMarkers($post);
    }

    /**
     * $filters: text_search, publish
     * $params: details (1 - load catalog / file info), domain, back (for the update urls)
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $details = $params['details'] ?? 0;
        $filter = $filters;
        $domain = $params['domain'] ?? '';
        $back = $params['back'] ?? '';
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $jshopConfig = JSFactory::getConfig();
        $where = '';
        if (isset($filter['text_search'])) {
            $word = addcslashes($db->escape($filter['text_search']), "_%");
            $where .= " AND (`name` LIKE ".$db->q('%'.$word.'%').")";
        }
        if (isset($filter['publish'])) {
            $where .= ' AND publish='.$db->q($filter['publish']);
        }
        $query = "SELECT * FROM `#__jshopping_addons` WHERE 1 ".$where;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        
        if ($details){
            if ($jshopConfig->disable_admin['addons_catalog'] == 0) {
                $catalog = JSFactory::getModel('addonscatalog');
                $list_web = $catalog->getListByAlias();
                $updateUrls = $catalog->getListInstallUrl($domain, $back);
            }

            foreach($rows as $k=>$v){
                if (file_exists(JPATH_COMPONENT_SITE."/addons/".$v->alias."/config.tmpl.php")){
                    $rows[$k]->config_file_exist = 1;
                }else{
                    $rows[$k]->config_file_exist = 0;
                }
                if (file_exists(JPATH_COMPONENT_SITE."/addons/".$v->alias."/info.tmpl.php")){
                    $rows[$k]->info_file_exist = 1;
                }else{
                    $rows[$k]->info_file_exist = 0;
                }
                if (file_exists(JPATH_COMPONENT_SITE."/addons/".$v->alias."/version.tmpl.php")){
                    $rows[$k]->version_file_exist = 1;
                }else{
                    $rows[$k]->version_file_exist = 0;
                }
                if (isset($list_web[$v->alias]) && isset($list_web[$v->alias]->last_file->version)) {
                    $rows[$k]->last_version = $list_web[$v->alias]->last_file->version ?? '';
                    $rows[$k]->catalog_url = $list_web[$v->alias]->url ?? '';
                    if (version_compare($rows[$k]->last_version, $v->version) > 0) {
                        $rows[$k]->avialable_version_update = 1;
                    }
                    $rows[$k]->web_addon = $list_web[$v->alias];
                }
                if (isset($updateUrls[$v->alias])) {
                    $rows[$k]->url_update = $updateUrls[$v->alias];
                }
            }
        }
        return $rows;
    }

    /**
     * @deprecated use getListItems()
     */
    public function getList($details = 0, $filter = [], $domain = '', $back = ''){
        return $this->getListItems((array)$filter, [], [], ['details' => $details, 'domain' => $domain, 'back' => $back]);
    }

    public function save(array $post){
        $row = JSFactory::getTable('addon');
        $params = $post['params'] ?? [];
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeSaveAddons', array(&$params, &$post, &$row));
        foreach(['uninstall', 'key', 'usekey', 'config', 'alias', 'version'] as $field) {
            unset($post[$field]);
        }
        $row->bind($post);
        if (isset($post['params'])){
            $row->setParams($params);
        }
        $row->store();
		$app->triggerEvent('onAfterSaveAddons', array(&$params, &$post, &$row));
        return $row;
    }

    public function saveconfig(array $post){
        $row = JSFactory::getTable('addon');
        $config = $post['config'] ?? [];
        foreach(['folder_overrides_view', 'folder_overrides_js', 'folder_overrides_css'] as $key) {
            $folder = $this->getSafeOverridesFolder($config[$key] ?? '');
            if ($folder == '') {
                unset($config[$key]);
            } else {
                $config[$key] = $folder;
            }
        }
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeSaveConfigAddons', array(&$config, &$post, &$row));
        $row->load((int)($post['id'] ?? 0));
        if (!$row->id) {
            return $row;
        }
        $row->setConfig($config);
        $row->store();
		$app->triggerEvent('onBeforeSaveConfigAddons', array(&$config, &$post, &$row));
        return $row;
    }

    public function getSafeOverridesFolder($folder){
        $folder = trim(str_replace('\\', '/', (string)$folder));
        $folder = trim($folder, '/');
        if ($folder == '' || preg_match('#(^|/)\.\.?(/|$)#', $folder) || str_contains($folder, ':') || str_contains($folder, "\0")) {
            return '';
        }
        return $folder;
    }

    public function deleteList(array $cid, $msg = 1){
        $res = [];
		foreach($cid as $id){
            $this->delete($id, $msg);
            $res[$id] = true;
		}
        return $res;
    }
    
    public function delete($id, $msg = 1){
        $text = '';
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeRemoveAddons', array(&$id));
        $adModel = JSFactory::getModel('Addondependencies');
        $row = JSFactory::getTable('addon');
        $row->load($id);
        $used = $adModel->getListItems(['alias' => $row->alias, 'required' => 1]);
        if (count($used)) {
            if ($msg){
                JSError::raiseWarning("", $row->name." - ".Text::_('JSHOP_ADDON_NO_DELETED'));
            }
            return 0;
        }
        if ($row->uninstall){
            include(JPATH_ROOT.$row->uninstall);
        }
        $alias = $row->alias;
        $row->delete();
        $adModel->deleteByParent($alias);
        $app->triggerEvent('onAfterRemoveAddons', array(&$id, &$text));
        if ($msg && $text){
            $app->enqueueMessage($text, 'message');
        }
        return 1;
    }

    public function publish(array $cid, $flag){
        foreach($cid as $id){
            $table = $this->getDefaultTable();
            $table->load($id);
            if ($flag) {
                $table->published();
            } else {
                $table->unpublished();
            }
		}
    }

}