<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Helper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;

defined('_JEXEC') or die();

class SelectOptions{
	
    public static function getItems($first = 1, $list = []){
		$option = array();
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_REG_SELECT'));
		if ($first!==0){
			$option[] = HTMLHelper::_('select.option', '', $first_name, 'id', 'name');
		}
	return array_merge($option, $list);
	}

    // $current - id(s) or objects with country_id of the current value, always in the list (admin)
	public static function getCountrys($first = 1, $current = null){
		$app = Factory::getApplication();
		$option = array();
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_REG_SELECT'));
		$country = JSFactory::getTable('country');
		if ($first!==0){
			$option[] = HTMLHelper::_('select.option', '', $first_name, 'country_id', 'name');
		}
		if ($app->getName() != 'site'){
            $current_ids = [];
            foreach((is_object($current) ? [$current] : (array)$current) as $v){
                $current_ids[] = is_object($v) ? ($v->country_id ?? 0) : $v;
            }
			$list = $country->getAllCountries(0, $current_ids);
		}else{
			$list = $country->getAllCountries();
		}
	return array_merge($option, $list);
	}
	
	public static function getTitles(){
		$jshopConfig = JSFactory::getConfig();
		$option = array();
		foreach($jshopConfig->user_field_title as $key => $value) {
            $id = $key;
            if ($key==0){
                $id = '';
            }
            $option[] = HTMLHelper::_('select.option', $id, Text::_($value), 'id', 'name');
        }
		return $option;
	}
	
	public static function getClientTypes(){
		$jshopConfig = JSFactory::getConfig();
		$option = array();
        foreach($jshopConfig->user_field_client_type as $key => $value){
            $id = $key;
            if ($key==0){
                $id = '';
            }
            $option[] = HTMLHelper::_('select.option', $id, Text::_($value), 'id', 'name');
        }
		return $option;
	}
	
	public static function getProductsOrdering($typelist = 0){
		$jshopConfig = JSFactory::getConfig();
		$option = array();
		if ($typelist==1){
			$list = $jshopConfig->sorting_products_name_select;
		}else{
			$list = $jshopConfig->sorting_products_name_s_select;
		}
		foreach($list as $key=>$value){
            $option[] = HTMLHelper::_('select.option', $key, Text::_($value), 'id', 'name');
        }
		return $option;
	}
	
	public static function getProductsCount($extended_value = null){
		$jshopConfig = JSFactory::getConfig();
		$list = $jshopConfig->count_product_select;
		if (!is_null($extended_value)){
			Helper::insertValueInArray($extended_value, $list);
		}
		$option = array();
        foreach($list as $key => $value){
            $option[] = HTMLHelper::_('select.option', $key, Text::_($value), 'id', 'name' );
        }
		return $option;
	}
    
    public static function getFirstNameOption($type, $value1 = ''){
        if ($type===1){
            $first_name = $value1;
        }elseif ($type===2){
            $first_name = ' - '.Text::_('JSHOP_NONE').' - ';
        }elseif ($type===3){
            $first_name = Text::_('JSHOP_SELECT');
        }elseif ($type===4){
            $first_name = Text::_('JSHOP_ALL');
        }else{
            $first_name = $type;
        }
        return $first_name;
    }
    
    public static function getManufacturers($first = 1, $ext_first = 0){
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_NAME_MANUFACTURER')." - ");
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'manufacturer_id', 'name');
        }
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'manufacturer_id', 'name');
        }
        $model = JSFactory::getModel('Manufacturers');
        $manufs = $model->getList();
        return array_merge($first_option, $manufs);
    }
    
    // $publish = 1 - only published labels and $active_id (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getLabels($first = 1, $ext_first = 0, $publish = 0, $active_id = 0){
        $_labels = JSFactory::getModel("Productlabels");
        $filter = [];
        if ($publish){
            $filter = ['publish' => 1, 'active_id' => $active_id];
        }
        $alllabels = $_labels->getListItems($filter);
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'id','name');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_LABEL')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', '0', $first_name, 'id','name');
        }
        return array_merge($first_option, $alllabels);
    }
    
    public static function getAccessGroups($first = 0, $ext_first = 0){
        $accessgroups = Helper::getAccessGroups();
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', '-1', "- - -", 'id', 'title');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_ACCESS')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', '0', $first_name, 'id','name');
        }
        return array_merge($first_option, $accessgroups);
    }
    
    // $trash - add the option 'Trashed' (3) when soft delete is on
    public static function getPublish($first = 1, $trash = 0){
        $f_option = array();
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_SHOW')." - ");
        if ($first!==0){
            $f_option[] = HTMLHelper::_('select.option', '0', $first_name, 'id','name');
        }
        $f_option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_PUBLISH'), 'id', 'name');
        $f_option[] = HTMLHelper::_('select.option', 2, Text::_('JSHOP_UNPUBLISH'), 'id', 'name');
        if ($trash && JSFactory::getConfig()->soft_delete){
            $f_option[] = HTMLHelper::_('select.option', 3, Text::_('JTRASHED'), 'id', 'name');
        }
        return $f_option;
    }
    
    /**
     * Value of the publish field for the filter select getPublish(): 1 => 1, 2 => 0, 3 => -1 (trash),
     * null - no filter (all items except the trash)
     */
    public static function getPublishFilterValue($filter){
        $map = [1 => 1, 2 => 0, 3 => -1];
        return $map[(int)$filter] ?? null;
    }

    public static function getPublishGroup(){
        $published = array();
        $published[] = HTMLHelper::_('select.option', '-1', "- - -", 'value', 'name');
        $published[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_UNPUBLISH'), 'value', 'name');
        $published[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_PUBLISH'), 'value', 'name');
        return $published;
    }
    
    public static function getVendors($first = 1){
        $vendors = JSFactory::getModel('vendors')->getAllVendorsNames(1);
        $first_option = array();
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_VENDOR')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', -1, $first_name, 'id', 'name');
        }        
        return array_merge($first_option, $vendors);
    }
    
    public static function getCategories($first = 1, $ext_first = 0, $without_cat = 0){
        $categories = Helper::buildTreeCategory(0, 1, 0);
        $first_option = [];
        $last_option = [];
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_CATEGORY')." - ");
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'category_id', 'name');
        }
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'category_id', 'name');
        }
        if ($without_cat) {
            $last_option[] = HTMLHelper::_('select.option', -9, " - ".Text::_('JSHOP_WITHOUT_CATEGORY')." - ", 'category_id', 'name');
        }
        return array_merge($first_option, $categories, $last_option);
    }
    
    // $options: publish = 1 - only published taxes and 'current' (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getTaxs($first = 0, $ext_first = 0, $options = array()){
        $filter = [];
        if (!empty($options['publish'])){
            $filter['publish'] = 1;
        }
        if (!empty($options['current'])){
            $filter['current'] = $options['current'];
        }
        $all_taxes = JSFactory::getModel("taxes")->getListItems($filter, ['order' => 'ordering', 'dir' => 'ASC']);
        $list_tax = array();
        if ($ext_first){
            $list_tax[] = HTMLHelper::_('select.option', -1, "- - -", 'tax_id', 'tax_name');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_TAX')." - ");
        if ($first!==0){
            $list_tax[] = HTMLHelper::_('select.option', 0, $first_name, 'tax_id', 'tax_name');
        }
        foreach($all_taxes as $tax){
            $list_tax[] = HTMLHelper::_('select.option', $tax->tax_id, $tax->tax_name.' (' . $tax->tax_value . '%)', 'tax_id', 'tax_name');
        }
        if (isset($options['product_tax_rate'])){
            $list_tax[] = HTMLHelper::_('select.option', -1, Text::_('JSHOP_PRODUCT_TAX_RATE'), 'tax_id', 'tax_name');
        }
        return $list_tax;
    }
    
    public static function getProductAttributPriceModify(){
        $price_modification = array();
        $price_modification[] = HTMLHelper::_('select.option', '+','+', 'id','name');
        $price_modification[] = HTMLHelper::_('select.option', '-','-', 'id','name');
        $price_modification[] = HTMLHelper::_('select.option', '*','*', 'id','name');
        $price_modification[] = HTMLHelper::_('select.option', '/','/', 'id','name');
        $price_modification[] = HTMLHelper::_('select.option', '=','=', 'id','name');
        $price_modification[] = HTMLHelper::_('select.option', '%','%', 'id','name');
        return $price_modification;
    }
    
    // $publish = 1 - only published delivery times and $current (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getDeliveryTimes($first = 2, $ext_first = 0, $publish = 0, $current = 0){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'id', 'name');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_DELIVERY_TIME')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        $filter = [];
        if ($publish){
            $filter['publish'] = 1;
        }
        if ($current){
            $filter['current'] = $current;
        }
        $list = JSFactory::getModel("deliverytimes")->getListItems($filter);
        return array_merge($first_option, $list);
    }
    
    // $publish = 1 - only published units and $active_id (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getUnits($first = 0, $ext_first = 0, $publish = 0, $active_id = 0){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'id', 'name');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_UNIT_MEASURE')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        $filter = [];
        if ($publish){
            $filter = ['publish' => 1, 'active_id' => $active_id];
        }
        $units = JSFactory::getModel("units")->getListItems($filter);
        return array_merge($first_option, $units);
    }
    
    public static function getCurrencies($first = 0, $ext_first = 0){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'currency_id', 'currency_code');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_CURRENCIES')." - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'currency_id', 'currency_code');
        }
        $currencies = JSFactory::getModel("currencies")->getListItems([], [], [], ['publish' => 1]);
        return array_merge($first_option, $currencies);
    }
	
    // $publish = 1 - only published statuses and $current (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getOrderStatus($first = 0, $ext_first = 0, $publish = 0, $current = 0){
        $first_option = array();
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_ORDER_STATUS')." - ");
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'status_id', 'name');
        }
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'status_id', 'name');
        }
        $filter = [];
        if ($publish){
            $filter['publish'] = 1;
        }
        if ($current){
            $filter['current'] = $current;
        }        
        $jshopConfig = JSFactory::getConfig();
        $list = JSFactory::getModel("orderstatus")->getListItems($filter, ['order' => $jshopConfig->select_get_order_status_order_field, 'dir' => $jshopConfig->select_get_order_status_order_dir]);
        return array_merge($first_option, $list);
    }
    
    public static function getNotFinshed($trash = 0){
        $option = array();
        $option[] = HTMLHelper::_('select.option', "", " - " .Text::_('JSHOP_NOT_FINISHED')." - ", 'id', 'name');
        $option[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_HIDE'), 'id', 'name');
        $option[] = HTMLHelper::_('select.option', 2, Text::_('JSHOP_SHOW'), 'id', 'name');
        $option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_ALL'), 'id', 'name');
        if ($trash){
            $option[] = HTMLHelper::_('select.option', 3, Text::_('JTRASHED'), 'id', 'name');
        }
        return $option;
    }
    
    public static function getOrdersYears($first = 1){
        $firstYear = JSFactory::getModel("orders")->getMinYear();
        $y_option = array();
        $first_name = self::getFirstNameOption($first, " - - - ");
        if ($first!==0){
            $y_option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        for($y=$firstYear;$y<=date("Y");$y++){
            $y_option[] = HTMLHelper::_('select.option', $y, $y, 'id', 'name');
        }
        return $y_option;
    }
    
    public static function getMonths($first = 1){
        $option = array();
        $first_name = self::getFirstNameOption($first, " - - - ");
        if ($first!==0){
            $option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        for($y=1; $y<=12; $y++){
            if ($y<10){
                $y_month = "0".$y;
            }else{
                $y_month = $y;
            }
            $option[] = HTMLHelper::_('select.option', $y_month, $y_month, 'id', 'name');
        }
        return $option;
    }
    
    public static function getDays($first = 1){
        $option = array();
        $first_name = self::getFirstNameOption($first, " - - - ");
        if ($first!==0){
            $option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        for($y=1; $y<=31; $y++){
            if ($y<10){
                $name = "0".$y;
            }else{
                $name = $y;
            }
            $option[] = HTMLHelper::_('select.option', $name, $name, 'id', 'name');
        }
        return $option;
    }
    
    public static function getLanguages(){
        $languages = JSFactory::getModel("languages")->getListItems(['publish' => 1]);
        return $languages;
    }
    
    public static function getPriceType(){
        $display_price_list = array();
        $display_price_list[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_PRODUCT_BRUTTO_PRICE'), 'id', 'name');
        $display_price_list[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_PRODUCT_NETTO_PRICE'), 'id', 'name');
        return $display_price_list;
    }
    
    // trashed shippings are not listed, except $active_id (id or array of ids, e.g. the current value)
    public static function getShippings($first = 1, $active_id = 0){
        $list = JSFactory::getModel("shippings")->getListItems(['active_id' => $active_id]);
        $first_option = array();
        $first_name = self::getFirstNameOption($first, " - - - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'shipping_id', 'name');
        }
        return array_merge($first_option, $list);
    }
    
    // trashed payments are not listed, except $active_id (id or array of ids, e.g. the current value)
    public static function getPayments($first = 1, $active_id = 0){
        $list = JSFactory::getModel("payments")->getListItems(['active_id' => $active_id]);
        $first_option = array();
        $first_name = self::getFirstNameOption($first, " - - - ");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'payment_id', 'name');
        }
        return array_merge($first_option, $list);
    }
    
    public static function getUsers($first = 0, $ext_first = 0){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'user_id', 'name');
        }
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_USERS'));
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'user_id', 'name');
        }
        $list = JSFactory::getModel('users')->getUsers();
        return array_merge($first_option, $list);
    }
    
    // $publish = 1 - only published groups and $current (id or array of ids, e.g. the current value), otherwise all except the trash
    public static function getUserGroups($first = 0, $ext_first = 0, $publish = 0, $current = 0){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'usergroup_id', 'usergroup_name');
        }
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_USERGROUPS'));
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'usergroup_id', 'usergroup_name');
        }
        $filter = [];
        if ($publish){
            $filter['publish'] = 1;
        }
        if ($current){
            $filter['current'] = $current;
        }
        $list = JSFactory::getModel("usergroups")->getListItems($filter);
        return array_merge($first_option, $list);
    }

    public static function getUserEnabled($first = 1, $ext_first = 0){
        $f_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'id', 'name');
        }
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_ENABLED')." - ");
        if ($first!==0){
            $f_option[] = HTMLHelper::_('select.option', '0', $first_name, 'id','name');
        }
        $f_option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_PUBLISH'), 'id', 'name');
        $f_option[] = HTMLHelper::_('select.option', 2, Text::_('JSHOP_UNPUBLISH'), 'id', 'name');
        return $f_option;
    }
    
    public static function getPaymentPriceTypes(){
        $currencyCode = Helper::getMainCurrencyCode();
        $list_price_type = array();
        $list_price_type[] = HTMLHelper::_('select.option', "1", $currencyCode, 'id','name');
        $list_price_type[] = HTMLHelper::_('select.option', "2", "%", 'id','name');
        return $list_price_type;
    }
    
    public static function getPaymentType(){
        $payment_type = JSFactory::getModel("payments")->getTypes();
        $opt = array();
        foreach($payment_type as $key => $value) {
            $opt[] = HTMLHelper::_('select.option', $key, $value, 'id', 'name');
        }
        return $opt;
    }
    
    public static function getCountryOrdering($first = 1){
        $first_option = array();
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_ORDERING_FIRST'));
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'ordering', 'name');
        }
        $list = JSFactory::getModel("countries")->getListItems();
        return array_merge($first_option, $list);
    }
    
    public static function getAttributeType(){
        $types = array();
        $types[] = HTMLHelper::_('select.option', '1','Select','attr_type_id','attr_type');
        $types[] = HTMLHelper::_('select.option', '2','Radio','attr_type_id','attr_type');
        return $types;
    }
    
    public static function getAttributeDependent(){
        $dependent = array();
        $dependent[] = HTMLHelper::_('select.option', '0',Text::_('JSHOP_YES'),'id','name');
        $dependent[] = HTMLHelper::_('select.option', '1',Text::_('JSHOP_NO'),'id','name');
        return $dependent;
    }
    
    public static function getAttributeShowCategory(){
        $all = array();
        $all[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_ALL'), 'id','value');
        $all[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_SELECTED'), 'id','value');
        return $all;
    }
    
    public static function getProductFieldShowCategory(){
        return self::getAttributeShowCategory();
    }
    
    public static function getAttributeGroups($first = 1){
        $first_option = array();
        $first_name = self::getFirstNameOption($first, "- - -");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        $list = JSFactory::getModel("attributesgroups")->getListItems();
        return array_merge($first_option, $list);
    }
    
    public static function getProducts($first = 1, $ext_first = 0, $options = array()){
        $first_option = array();
        if ($ext_first){
            $first_option[] = HTMLHelper::_('select.option', -1, "- - -", 'product_id', 'name');
        }
        $first_name = self::getFirstNameOption($first, Text::_('JSHOP_SELECT_PRODUCT'));
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'product_id', 'name');
        }
        if (isset($options['filter'])){
            $filter = $options['filter'];
        }else{
            $filter = array();
        }
        $limitstart = (int)$options['limitstart'];
        $limit = (int)$options['limit'];
        $list = JSFactory::getModel("products")->getListItems((array)$filter, [], ['limitstart' => $limitstart, 'limit' => $limit]);
        return array_merge($first_option, $list);
    }
    
    public static function getReviewMarks($first = 1){
        $jshopConfig = JSFactory::getConfig();
        $first_option = array();
        $first_name = self::getFirstNameOption($first, "none");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'value', 'text');
        }
        
        $options = array();
        for($i=1; $i<=$jshopConfig->max_mark; $i++){
            $options[] = HTMLHelper::_('select.option', $i, $i, 'value', 'text');
        }
        return array_merge($first_option, $options);
    }
    
    // $publish = 1 - only published groups and $active_id (e.g. the current value), otherwise all except the trash
    public static function getProductFieldGroups($first = 1, $publish = 0, $active_id = 0){
        $first_option = array();
        $first_name = self::getFirstNameOption($first, "- ".Text::_('JSHOP_GROUP')." -");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', 0, $first_name, 'id', 'name');
        }
        $filter = [];
        if ($publish){
            $filter = ['publish' => 1, 'active_id' => $active_id];
        }
        $list = JSFactory::getModel("productfieldgroups")->getListItems($filter);
        return array_merge($first_option, $list);
    }
    
    public static function getProductFieldTypes($show_deprecated = 0){
        $type = [];        
        $list = JSFactory::getModel("productfields")->getTypes($show_deprecated);
        foreach($list as $k => $v) {
            $type[] = HTMLHelper::_('select.option', $k, $v, 'id', 'value');
        }
        return $type;
    }
    
    public static function getCouponType(){
        $type = [];
        $type[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_COUPON_PERCENT'), 'id', 'name');
        $type[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_COUPON_ABS_VALUE'), 'id', 'name');
        return $type;
    }

    public static function getGroupOptionEditType(){
        $option = [];
        $option[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_ADD_NEW'), 'id', 'name');
        $option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_OVERWRITE'), 'id', 'name');
        $option[] = HTMLHelper::_('select.option', 2, Text::_('JSHOP_DELETE_OLD'), 'id', 'name');
        return $option;
    }

    public static function getProductSorting($first = 0) {
        $first_option = [];
        $first_name = self::getFirstNameOption($first, "- - -");
        if ($first!==0){
            $first_option[] = HTMLHelper::_('select.option', '', $first_name, 'id', 'name');
        }        
        $options = self::getProductsOrdering(1);
        return array_merge($first_option, $options);
    }

    public static function getSortingDirection($first = 0) {
        $first_name = self::getFirstNameOption($first, "- - -");
        $option = [];
        if ($first!==0){
            $option[] = HTMLHelper::_('select.option', -1, $first_name, 'id', 'value');
        }
        $option[] = HTMLHelper::_('select.option', 0, Text::_('JSHOP_A_Z'), 'id','value');
        $option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_Z_A'), 'id','value');
        return $option;
    }

    public static function getUsed($first = 1){
        $f_option = array();
        $first_name = self::getFirstNameOption($first, " - ".Text::_('JSHOP_USED')." - ");
        if ($first!==0){
            $f_option[] = HTMLHelper::_('select.option', '0', $first_name, 'id','name');
        }
        $f_option[] = HTMLHelper::_('select.option', 1, Text::_('JSHOP_USED'), 'id', 'name');
        $f_option[] = HTMLHelper::_('select.option', 2, Text::_('JSHOP_NOT_USED'), 'id', 'name');
        return $f_option;
    }

}