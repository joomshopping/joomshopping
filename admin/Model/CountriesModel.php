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

class CountriesModel extends BaseadminModel{
    
    protected $nameTable = 'country';
    protected $tableFieldPublish = 'country_publish';
    protected $softDelete = ['table' => '#__jshopping_countries', 'key' => 'country_id', 'field' => 'country_publish'];

    /**
    * get list country
    *
    * @param array $filters keys: publish (exact value, without it the trash is excluded), text_search,
    *   with_trash (1 - include the trash), current (id or ids, always included)
    * @param array $params orderConfig (default 1) - use order config,
    *   filter - legacy int filter (0-all except trash, 1-publish, 2-unpublish, 3-all with trash), replaces $filters
    * @return array
    */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $filter = array_key_exists('filter', $params) ? $params['filter'] : $filters;
        $limitstart = $limit['limitstart'] ?? null;
        $limit = $limit['limit'] ?? null;
        $orderConfig = $params['orderConfig'] ?? 1;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        unset($filters, $orderBy, $params);
        $db = $this->getDatabase();
        $jshopConfig = JSFactory::getConfig();
        $lang = JSFactory::getLang();
                
        $where = $this->getWhereCountries($filter);

        $ordering = "ordering";
        if ($orderConfig && $jshopConfig->sorting_country_in_alphabet) $ordering = "name";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $query = "SELECT country_id, country_publish, ordering, country_code, country_code_2, `".$lang->get("name")."` as name 
            FROM `#__jshopping_countries` WHERE 1 ".$where." ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllCountries'));
        $db->setQuery($query, $limitstart, $limit);
        return $db->loadObjectList();
    }

    /**
    * @param array $filters see getListItems()
    * @param array $params filter - legacy int filter (1 - published, 0 - unpublished, other - all except trash), replaces $filters
    * @return int
    */
    public function getCountItems(array $filters = [], array $params = []){
        $filter = array_key_exists('filter', $params) ? $params['filter'] : $filters;
        unset($filters, $params);
        $db = $this->getDatabase();
        if (!is_array($filter)) {
            $filter = ($filter == 1 || $filter == 0) ? ['publish' => (int)$filter] : [];
        }
        $where = $this->getWhereCountries($filter);
        $query = "SELECT COUNT(country_id) FROM `#__jshopping_countries` WHERE 1 ".$where;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getCountPublishCountries'));
        $db->setQuery($query);
        return $db->loadResult();
    }

    /**
    * @deprecated use getListItems()
    * @param mixed $filter array or (0-all except trash, 1-publish, 2-unpublish, 3-all with trash)
    */
    function getAllCountries($filter = 1, $limitstart = null, $limit = null, $orderConfig = 1, $order = null, $orderDir = null){
        return $this->getListItems([], ['order' => $order, 'dir' => $orderDir], ['limitstart' => $limitstart, 'limit' => $limit], ['filter' => $filter, 'orderConfig' => $orderConfig]);
    }

    /**
    * get count country
    * @return int
    */
    function getCountAllCountries() {
        $db = $this->getDatabase(); 
        $query = "SELECT COUNT(country_id) FROM `#__jshopping_countries` WHERE country_publish >= 0";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    /**
    * @deprecated use getCountItems()
    * @param mixed $filter array (see getListItems) or int => publish (1 - published, 0 - unpublished)
    * @return int
    */
    function getCountPublishCountries($filter = 1){
        return $this->getCountItems([], ['filter' => $filter]);
    }
    
    protected function getWhereCountries($filter){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        if (!is_array($filter)) {
            $filter_int = (int)$filter;
            $filter = [];
            if ($filter_int == 1) {
                $filter['publish'] = 1;
            }
            if ($filter_int == 2) {
                $filter['publish'] = 0;
            }
            if ($filter_int == 3) {
                $filter['with_trash'] = 1;
            }
        }
        $where = '';
        $where_publish = '';
        if (isset($filter['publish'])) {
            $where_publish = "`country_publish` = ".(int)$filter['publish'];
        } elseif (empty($filter['with_trash'])) {
            $where_publish = "`country_publish` >= 0";
        }
        if ($where_publish && !empty($filter['current'])) {
            $current = array_filter(array_map('intval', (array)$filter['current']));
            if (count($current)) {
                $where_publish = "(".$where_publish." OR `country_id` IN (".implode(',', $current)."))";
            }
        }
        if ($where_publish) {
            $where .= " AND ".$where_publish;
        }
        if (isset($filter['text_search'])) {
            $where .= " AND (`".$lang->get("name")."` LIKE ".$db->q('%'.$filter['text_search'].'%')." OR country_code=".$db->q($filter['text_search'])." OR country_code_2=".$db->q($filter['text_search']).")";
        }
        return $where;
    }

    public function save(array $post){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveCountry', array(&$post));
		$country = JSFactory::getTable('country');
		$country->bind($post);
        $db = $this->getDatabase();
        $country_id = (int)($post['country_id'] ?? 0);
        if (isset($post['ordering'])){
            $old_ordering = null;
            if ($country_id){
                $db->setQuery("SELECT `ordering` FROM `#__jshopping_countries` WHERE `country_id` = ".$country_id);
                $old_ordering = $db->loadResult();
            }
            // the passed ordering is "after the item with this ordering"; the own ordering keeps the position
            if ($old_ordering === null || (int)$old_ordering != (int)$country->ordering){
                $this->_reorderCountry($country);
            }
        } elseif (!$country_id){
            $country->ordering = $country->getNextOrder();
        }
		if (!$country->store()) {
			$this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$country->getError());
			return 0;
		}
        $dispatcher->triggerEvent('onAfterSaveCountry', array(&$country));
        return $country;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $db = $this->getDatabase();
		$app = Factory::getApplication();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveCountry', array(&$cid));
        $res = array();
		foreach($cid as $id){
			$query = "DELETE FROM `#__jshopping_countries` WHERE `country_id`=".(int)$id;
			$db->setQuery($query);
			$db->execute();
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_COUNTRY_DELETED'), 'message');
            }
            $res[$id] = true;
		}
        $dispatcher->triggerEvent('onAfterRemoveCountry', array(&$cid));
        return $res;
    }
    
    protected function _reorderCountry(&$country) {
		$db = $this->getDatabase();
		$query = "UPDATE `#__jshopping_countries` SET `ordering` = ordering + 1 WHERE `ordering` > ".(int)$country->ordering;
		$db->setQuery($query);
		$db->execute();
		$country->ordering++;
	}
    
    public function publish(array $cid, $flag){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishCountry', array(&$cid, &$flag));
        parent::publish($cid, $flag);
        $dispatcher->triggerEvent('onAfterPublishCountry', array(&$cid, &$flag));
	}
      
}