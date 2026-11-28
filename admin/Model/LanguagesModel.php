<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Model;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;

defined('_JEXEC') or die();

class LanguagesModel extends BaseadminModel{
    
    protected $nameTable = 'language';

    // $filters['publish']: 1 - only published, 0 (default) - all
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $publish = $filters['publish'] ?? 0;
        unset($filters, $orderBy, $limit, $params);
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();
        $where_add = $publish ? "where `publish`='1'": "";
        $query = "SELECT * FROM `#__jshopping_languages` ".$where_add." order by `ordering`";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllLanguages'));
        $db->setQuery($query);
        $rowssort = array();
        $rows = $db->loadObjectList();
        foreach($rows as $k=>$v){
            $rows[$k]->lang = substr($v->language, 0, 2);
            if ($jshopConfig->cur_lang == $v->language) $rowssort[] = $rows[$k];
        }
        foreach($rows as $k=>$v){
            if (isset($rowssort[0]) && $rowssort[0]->language==$v->language) continue;
            $rowssort[] = $v;
        }
        unset($rows);
        return $rowssort;
    }

    /**
     * @deprecated use getListItems()
     */
    public function getAllLanguages($publish = 1){
        return $this->getListItems(['publish' => $publish]);
    }

    public function getAllTags($publish = 1) {
        $list = $this->getListItems(['publish' => $publish]);
        return array_map(function($lang){return $lang->language;}, $list);
    }
 
}