<?php
/**
* @version      5.0.0 15.09.2018
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Mail\MailHelper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
defined('_JEXEC') or die();

class VendorTable extends MultilangTable{

    function __construct(&$_db){
        parent::__construct('#__jshopping_vendors', 'id', $_db);
        PluginHelper::importPlugin('jshoppingproducts');
    }
    
    function loadMain(){
        $db = $this->getDatabase();
        $query = "SELECT id FROM #__jshopping_vendors WHERE `main`=1";
        extract(Helper::Js_add_trigger(get_defined_vars(), "query"));
        $db->setQuery($query);
        $id = intval($db->loadResult());
        $this->load($id);
    }
    
    function loadFull($id){
        if ($id){
            $this->load($id);
        }else{
            $this->loadMain();
        }
    }
    
	function check(){
        if (!$this->id || $this->f_name !== null) {
            if (trim($this->f_name) == '') {
                $this->setError(Text::_('JSHOP_REGWARN_NAME'));
                return false;
            }
        }
        if (!$this->id || $this->email !== null) {
            if (trim($this->email) == '' || !MailHelper::isEmailAddress($this->email)) {
                $this->setError(Text::_('JSHOP_REGWARN_MAIL'));
                return false;
            }
        }
        if ($this->user_id){
            $xid = $this->findByUserId($this->user_id, $this->id);
            if ($xid){
                $this->setError(sprintf(Text::_('JSHOP_ERROR_SET_VENDOR_TO_MANAGER'), $this->user_id));
                return false;
            }
        }
	    return true;
	}
    
    protected function findByUserId(int $userId, int $excludeId): int
    {
        $db = $this->getDatabase();
        $query = "SELECT id FROM `#__jshopping_vendors` WHERE `user_id`=" . $db->q($userId) . " AND id!=" . $db->q($excludeId);
        $db->setQuery($query);
        return intval($db->loadResult());
    }

    function getAllVendors($publish=1, $limitstart=0, $limit=0, $orderby = null) {
        $db = $this->getDatabase();
        $where = "";
        if (isset($publish)){
            $where = "and `publish`='".$db->escape($publish)."'";
        }
		if (!$orderby){
			$orderby = JSFactory::getConfig()->get_vendors_order_query;
		}
        $query = "SELECT * FROM `#__jshopping_vendors` where 1 ".$where." ORDER BY ".$orderby;
        $db->setQuery($query, $limitstart, $limit);        
        return $db->loadObJectList();
    }
    
    function getCountAllVendors($publish=1){
        $db = $this->getDatabase(); 
        $where = "";
        if (isset($publish)){
            $where = "and `publish`='".$db->escape($publish)."'";
        }
        $query = "SELECT COUNT(id) FROM `#__jshopping_vendors` where 1 ".$where;
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    function prepareViewListVendor(&$rows){
        $JshopConfig = JSFactory::getConfig();
        foreach($rows as $k=>$v){
            $rows[$k]->link = Helper::SEFLink("index.php?option=com_jshopping&controller=vendor&task=products&vendor_id=".$v->id);
            if (!$v->logo){
                $rows[$k]->logo = $JshopConfig->image_vendors_live_path."/".$JshopConfig->noimage;
            }
        }
        return $rows;
    }
	
	function getCountryName(){
		$country = JSFactory::getTable('country');
        $country->load($this->country);
        return $country->getName();
	}
	
	public function getCountPerPage(){
		return JSFactory::getConfig()->count_products_to_page;
	}
	
	public function getCountToRow(){
		return JSFactory::getConfig()->count_category_to_row;
	}
    
}