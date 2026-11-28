<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model; defined('_JEXEC') or die();
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;

class SeoModel extends BaseadminModel{

    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        unset($filters, $orderBy, $limit, $params);
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        $query = "SELECT id, alias, `".$lang->get('title')."` as title, `".$lang->get('keyword')."` as keyword, `".$lang->get('description')."` as description FROM `#__jshopping_config_seo` ORDER BY ordering";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    public function getList(){
        return $this->getListItems();
    }
    
    public function save(array $post){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveConfigSeo', array(&$post));        
        $seo = JSFactory::getTable("seo");
        if (isset($post['f-id'])){
            $post['id'] = $post['f-id'];
            unset($post['f-id']);
        }
        $seo->load((int)$post['id']);
        $seo->bind($post);
        if (!$post['id']){
            $seo->ordering = null;
            $seo->ordering = $seo->getNextOrder();            
        }
        $seo->store($post);
        $dispatcher->triggerEvent('onAfterSaveConfigSeo', array(&$seo));
        return $seo;
    }
}