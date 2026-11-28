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
use Joomla\CMS\Installer\Installer;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Table\Extension;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

defined('_JEXEC') or die();

/**
 * Joomla modules / plugins installed on the site that are sold in the addons catalog
 * (catalog addon_alias "mod_*" / "plg_*") and are not registered as JoomShopping addons.
 */
class AddonsextensionsModel extends BaseadminModel{

    protected $extensions = null;

    /**
     * $params: type (module (default) | plugin), domain, back (for the update urls)
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $type = $params['type'] ?? 'module';
        $filter = $filters;
        $domain = $params['domain'] ?? '';
        $back = $params['back'] ?? '';
        unset($filters, $orderBy, $limit, $params);
        $jshopConfig = JSFactory::getConfig();
        $rows = [];
        if ($jshopConfig->disable_admin['addons_catalog'] != 0 || !$jshopConfig->addons_show_joomla_extensions) {
            return $rows;
        }
        $prefix = ($type == 'plugin') ? 'plg_' : 'mod_';
        $catalog = JSFactory::getModel('addonscatalog');
        $list_web = $catalog->getListByAlias();
        $updateUrls = $catalog->getListInstallUrl($domain, $back);
        $addonsAlias = $this->getAddonsAlias();
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));

        foreach($list_web as $alias => $web){
            if (strpos($alias, $prefix) !== 0 || isset($addonsAlias[$alias])) {
                continue;
            }
            $ext = ($type == 'plugin') ? $this->findPlugin($alias) : $this->findModule($alias);
            if (!$ext || isset($addonsAlias[$ext->element])) {
                continue;
            }
            $row = new \stdClass();
            $row->alias = $alias;
            $row->name = $web->name ?? $alias;
            $row->extension_id = (int)$ext->extension_id;
            $row->element = $ext->element;
            $row->folder = $ext->folder;
            $row->client_id = (int)$ext->client_id;
            $row->enabled = (int)$ext->enabled;
            $row->version = $ext->version ?: $this->getManifestVersion($ext);
            $row->web_addon = $web;
            $row->catalog_url = $web->url ?? '';
            if (isset($web->last_file->version)) {
                $row->last_version = $web->last_file->version;
                if (version_compare($row->last_version, $row->version) > 0) {
                    $row->avialable_version_update = 1;
                }
            }
            if (isset($updateUrls[$alias])) {
                $row->url_update = $updateUrls[$alias];
            }
            $row->type = $type;
            $row->config_url = '';
            if ($type == 'plugin') {
                $row->config_url = 'index.php?option=com_plugins&task=plugin.edit&extension_id='.$row->extension_id;
                $row->manager_url = 'index.php?option=com_plugins&view=plugins&filter[folder]='.urlencode($ext->folder).'&filter[search]='.urlencode('id:'.$ext->extension_id);
            } else {
                $row->manager_url = 'index.php?option=com_modules&view=modules&client_id='.$row->client_id.'&filter[module]='.urlencode($ext->element);
            }
            $rows[] = $row;
        }

        foreach($rows as $k => $row){
            if (isset($filter['text_search']) && !substr_count(strtolower($row->name.' '.$row->alias), strtolower($filter['text_search']))) {
                unset($rows[$k]);
                continue;
            }
            if (isset($filter['publish']) && $row->enabled != $filter['publish']) {
                unset($rows[$k]);
                continue;
            }
        }
        usort($rows, function($a, $b){
            return strcasecmp($a->name, $b->name);
        });
        return $rows;
    }

    /**
     * @deprecated use getListItems()
     * @param string $type module|plugin
     */
    public function getList($type = 'module', $filter = [], $domain = '', $back = ''){
        return $this->getListItems((array)$filter, [], [], ['type' => $type, 'domain' => $domain, 'back' => $back]);
    }

    /**
     * Enable / disable a module or plugin from the list (like Extensions: Manage).
     * Only extensions shown in getList() can be changed.
     */
    public function publish($extension_id, $value){
        $app = Factory::getApplication();
        $extension_id = (int)$extension_id;
        $value = $value ? 1 : 0;
        if (!$this->isListExtension($extension_id)) {
            return 0;
        }
        $table = new Extension($this->getDatabase());
        if (!$table->load($extension_id) || $table->protected == 1) {
            return 0;
        }
        $app->triggerEvent('onBeforePublishAddonsExtension', array(&$table, &$value));
        $table->enabled = $value;
        PluginHelper::importPlugin('extension');
        $app->triggerEvent('onExtensionChangeState', ['com_installer.manage', [$extension_id], $value]);
        if (!$table->store()) {
            return 0;
        }
        $this->cleanCache('_system');
        $this->cleanCache('com_modules');
        $this->cleanCache('com_plugins');
        $app->triggerEvent('onAfterPublishAddonsExtension', array(&$table, &$value));
        return 1;
    }

    /**
     * Uninstall a module or plugin from the list with the Joomla installer.
     * Only extensions shown in getList() can be removed.
     */
    public function uninstall($extension_id){
        $app = Factory::getApplication();
        $extension_id = (int)$extension_id;
        if (!$this->isListExtension($extension_id)) {
            return 0;
        }
        $table = new Extension($this->getDatabase());
        if (!$table->load($extension_id) || $table->locked == 1 || $table->protected == 1) {
            return 0;
        }
        $app->triggerEvent('onBeforeRemoveAddonsExtension', array(&$table));
        $result = Installer::getInstance()->uninstall($table->type, $extension_id);
        $this->cleanCache('_system');
        $this->cleanCache('com_modules');
        $this->cleanCache('com_plugins');
        $app->triggerEvent('onAfterRemoveAddonsExtension', array(&$table, &$result));
        return $result ? 1 : 0;
    }

    protected function isListExtension($extension_id){
        foreach(['module', 'plugin'] as $type){
            foreach($this->getListItems([], [], [], ['type' => $type]) as $row){
                if ($row->extension_id == $extension_id) {
                    return 1;
                }
            }
        }
        return 0;
    }

    protected function findModule($alias){
        foreach($this->getExtensions() as $ext){
            if ($ext->type == 'module' && $ext->element == $alias && $this->extensionFolderExists($ext)) {
                return $ext;
            }
        }
        return null;
    }

    protected function findPlugin($alias){
        $name = substr($alias, 4);
        $found = [];
        foreach($this->getExtensions() as $ext){
            if ($ext->type == 'plugin' && $ext->element == $name && $this->extensionFolderExists($ext)) {
                $found[] = $ext;
            }
        }
        if (!count($found)) {
            // plg_{folder}_{element}, e.g. plg_content_jshopproductinsert
            foreach($this->getExtensions() as $ext){
                if ($ext->type == 'plugin' && $name == $ext->folder.'_'.$ext->element && $this->extensionFolderExists($ext)) {
                    $found[] = $ext;
                }
            }
        }
        foreach($found as $ext){
            if (strpos($ext->folder, 'jshopping') === 0) {
                return $ext;
            }
        }
        return $found[0] ?? null;
    }

    protected function extensionFolderExists($ext){
        return is_dir($this->getExtensionPath($ext));
    }

    protected function getExtensions(){
        if (is_null($this->extensions)) {
            $db = $this->getDatabase();
            $query = "SELECT `extension_id`, `type`, `element`, `folder`, `client_id`, `enabled`, `manifest_cache` FROM `#__extensions` WHERE `type` IN ('module', 'plugin') AND `locked` = 0";
            $db->setQuery($query);
            $this->extensions = $db->loadObjectList();
            foreach($this->extensions as $ext){
                $manifest = json_decode((string)$ext->manifest_cache);
                $ext->version = $manifest->version ?? '';
                unset($ext->manifest_cache);
            }
        }
        return $this->extensions;
    }

    protected function getExtensionPath($ext){
        if ($ext->type == 'plugin') {
            return JPATH_PLUGINS.'/'.$ext->folder.'/'.$ext->element;
        }
        return ($ext->client_id ? JPATH_ADMINISTRATOR : JPATH_SITE).'/modules/'.$ext->element;
    }

    /**
     * Version from the manifest xml in the extension folder (manifest_cache can be empty).
     */
    protected function getManifestVersion($ext){
        $path = $this->getExtensionPath($ext);
        $files = [$path.'/'.$ext->element.'.xml'];
        foreach(glob($path.'/*.xml') ?: [] as $file){
            $files[] = $file;
        }
        foreach($files as $file){
            if (!is_file($file)) {
                continue;
            }
            $xml = @simplexml_load_file($file);
            if ($xml && $xml->getName() == 'extension' && isset($xml->version)) {
                return trim((string)$xml->version);
            }
        }
        return '';
    }

    protected function getAddonsAlias(){
        $db = $this->getDatabase();
        $db->setQuery("SELECT `alias` FROM `#__jshopping_addons`");
        return array_flip($db->loadColumn());
    }

}
