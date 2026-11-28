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
defined('_JEXEC') or die();

class ImportExportModel extends BaseadminModel{

    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $query = "SELECT * FROM `#__jshopping_import_export` ORDER BY name";
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * @deprecated use getListItems()
     */
    function getList(){
        return $this->getListItems();
    }
}