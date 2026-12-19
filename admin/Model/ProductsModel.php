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
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Application\ApplicationHelper;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\Component\Jshopping\Site\Lib\UploadFile;
use Joomla\Component\Jshopping\Site\Lib\ImageLib;
use Joomla\Component\Jshopping\Site\Helper\File;

defined('_JEXEC') or die();

class ProductsModel extends BaseadminModel{

    protected $formMarkers = [
        'category_id_send' => ['category_id'],
        'related_products_send' => ['related_products'],
        'product_add_price_send' => ['product_add_discount', 'quantity_start', 'quantity_finish'],
        'product_options_list_send' => ['product_options_list'],
    ];
    
    protected $nameTable = 'product';
    protected $softDelete = ['table' => '#__jshopping_products', 'key' => 'product_id', 'field' => 'product_publish'];

    function _getAllProductsQueryForFilter($filter){
        $jshopConfig = JSFactory::getConfig();
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        $where = "";
        if (isset($filter['without_product_id']) && $filter['without_product_id']){
            $where .= " AND pr.product_id <> ".$db->q($filter['without_product_id'])." ";
        }
        if (isset($filter['category_id']) && $filter['category_id']){
            $category_id = $filter['category_id'];
            if ($category_id > 0) {
               $where .= " AND pr_cat.category_id = ".$db->q(intval($filter['category_id']))." ";
            }
            if ($category_id == -9) {
                $where .= " AND pr_cat.category_id IS NULL ";
            }
        }
        if (isset($filter['text_search']) && $filter['text_search']){
            $text_search = $filter['text_search'];
            $fields_search = [
                "LOWER(pr.`" . $lang->get('name') . "`)",
                "LOWER(pr.`" . $lang->get('short_description') . "`)",
                "LOWER(pr.`" . $lang->get('description') . "`)",
                "pr.product_ean",
                "pr.product_id",
                "pr.manufacturer_code",
                "pr.real_ean"
            ];
            if ($jshopConfig->admin_products_search_in_attribute) {
                $fields_search[] = 'PA.ean';
                $fields_search[] = 'PA.manufacturer_code';
                $fields_search[] = 'PA.real_ean';
            }
            if ($jshopConfig->admin_products_search_by_words == 0) {
                $word = addcslashes($db->escape($text_search), "_%");
                $tmp = [];
                foreach($fields_search as $fn) {
                    $tmp[] = $fn." LIKE '%" . $word . "%'"."\n";
                }
                if ($jshopConfig->admin_products_search_by_prod_id_range && preg_match('/^(\d+)\-(\d+)$/', $text_search, $matches)) {
                    $tmp[] = "(pr.product_id>=".intval($matches[1])." AND pr.product_id<=".intval($matches[2]).")";
                }
                $where .=  "AND (".implode(' OR ', $tmp).")";
            } else {
                $words = explode(' ', $text_search);
                $search_conditions = [];
                foreach ($words as $word) {
                    $escaped_word = addcslashes($db->escape($word), "_%");
                    $tmp = [];
                    foreach($fields_search as $fn) {
                        $tmp[] = $fn." LIKE '%" . $escaped_word . "%'"."\n";
                    }
                    if ($jshopConfig->admin_products_search_by_prod_id_range && preg_match('/^(\d+)\-(\d+)$/', $word, $matches)) {
                        $tmp[] = "(pr.product_id>=".intval($matches[1])." AND pr.product_id<=".intval($matches[2]).")";
                    }
                    $search_conditions[] = "\n(".implode(' OR ', $tmp).")\n";
                }
                $where .= " AND (" . implode(" AND ", $search_conditions) . ") ";
            }
        }
        if (isset($filter['manufacturer_id']) && $filter['manufacturer_id']){
            $where .= " AND pr.product_manufacturer_id = ".$db->q($filter['manufacturer_id'])." ";
        }
        if (isset($filter['label_id']) && $filter['label_id']){
            $where .= " AND pr.label_id = ".$db->q(intval($filter['label_id']))." ";
        }
        $_publish = SelectOptions::getPublishFilterValue($filter['publish'] ?? 0);
        if (isset($_publish)){
            $where .= " AND pr.product_publish = ".$db->q($_publish)." ";
        }else{
            $where .= " AND pr.product_publish >= 0 ";
        }
        if (isset($filter['vendor_id']) && $filter['vendor_id'] >= 0){
            $where .= " AND pr.vendor_id = ".$db->q($filter['vendor_id'])." ";
        }
        if (!empty($filter['attr_id'])){
            $where .= $this->getAttributeFilterWhere((int)$filter['attr_id'], (int)($filter['attr_value_id'] ?? 0));
        }
        if (!empty($filter['extra_field_id'])){
            $where .= $this->getExtraFieldFilterWhere((int)$filter['extra_field_id'], (int)($filter['extra_field_value_id'] ?? 0));
        }
		extract(Helper::js_add_trigger(get_defined_vars(), "after"));
    return $where;
    }

    protected function getAttributeFilterWhere($attr_id, $attr_value_id = 0){
        $db = $this->getDatabase();
        $attribut = JSFactory::getTable('attribut');
        if (!$attribut->load($attr_id)){
            return " AND 0 ";
        }
        if ($attribut->independent){
            $cond = "f_pa2.attr_id = ".(int)$attr_id;
            if ($attr_value_id){
                $cond .= " AND f_pa2.attr_value_id = ".(int)$attr_value_id;
            }
            return " AND EXISTS (SELECT 1 FROM `#__jshopping_products_attr2` AS f_pa2 WHERE f_pa2.product_id = pr.product_id AND ".$cond.") ";
        }
        $field = "f_pa.".$db->qn('attr_'.(int)$attr_id);
        $cond = $attr_value_id ? $field." = ".(int)$attr_value_id : $field." != 0";
        return " AND EXISTS (SELECT 1 FROM `#__jshopping_products_attr` AS f_pa WHERE f_pa.product_id = pr.product_id AND ".$cond.") ";
    }

    protected function getExtraFieldFilterWhere($field_id, $value_id = 0){
        $db = $this->getDatabase();
        $productfield = JSFactory::getTable('productfield');
        if (!$productfield->load($field_id) || $productfield->type == 1){
            return " AND 0 ";
        }
        $field = "f_ef.".$db->qn('extra_field_'.(int)$field_id);
        if ($value_id){
            $cond = $productfield->multilist ? "FIND_IN_SET(".(int)$value_id.", ".$field.")" : $field." = ".(int)$value_id;
        }else{
            $cond = $field." != '' AND ".$field." != '0'";
        }
        return " AND EXISTS (SELECT 1 FROM `#__jshopping_products_to_extra_fields` AS f_ef WHERE f_ef.product_id = pr.product_id AND ".$cond.") ";
    }

    function _allProductsOrder($order = null, $orderDir = null, $category_id = 0){
        if ($order && $orderDir){
            $fields = array("product_id"=>"pr.product_id", "name"=>"name",'category'=>"namescats","manufacturer"=>"man_name","vendor"=>"v_f_name","ean"=>"ean","qty"=>"qty","price"=>"pr.product_price","hits"=>"pr.hits","date"=>"pr.product_date_added", "product_name_image"=>"pr.image");
            if ($category_id) $fields['ordering'] = "pr_cat.product_ordering";
            if (strtolower($orderDir)!="asc") $orderDir = "desc";
			if ($orderDir=="desc") $fields['qty'] ='pr.unlimited desc, qty';
            if (!isset($fields[$order]) || !$fields[$order]) return "";
            return "order by ".$fields[$order]." ".$orderDir;
        }else{
            return "";
        }
    }

    /**
     * $params: label_image, vendor_name - load label images / vendor names for the list
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $filter = $filters;
        $limitstart = $limit['limitstart'] ?? null;
        $limit = $limit['limit'] ?? null;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $options = $params;
        $jshopConfig = JSFactory::getConfig();
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        if ($limit > 0){
            $limit_query = " LIMIT ".$limitstart.", ".$limit;
        }else{
            $limit_query = "";
        }        
        $category_id = $filter['category_id'] ?? '';
        $where = $this->_getAllProductsQueryForFilter($filter);

        $show_cat_name_uniq = 0;
        $query_filed = "";
        $query_join = "";
        if ($jshopConfig->admin_show_vendors){
            $query_filed .= ", pr.vendor_id, V.f_name as v_f_name, V.l_name as v_l_name";
            $query_join .= " left join `#__jshopping_vendors` as V on pr.vendor_id=V.id ";
        }
		if ($jshopConfig->admin_product_list_manufacture_code){
			$query_filed .= ", pr.manufacturer_code";
		}
        if ($jshopConfig->admin_product_list_real_ean){
			$query_filed .= ", pr.real_ean";
		}
        if (($filter['text_search'] ?? '') && $jshopConfig->admin_products_search_in_attribute){
            $query_join .= " left join `#__jshopping_products_attr` as PA on PA.product_id=pr.product_id and PA.publish>=0 ";
            $show_cat_name_uniq = 1;
        }
        
        Helper::disableOnlyFullGroupByMysql();

        $fields = [
            'pr.product_id', 'pr.product_publish', "pr.`".$lang->get('name')."` as name", 
            "pr.`".$lang->get('short_description')."` as short_description", "man.`".$lang->get('name')."` as man_name",
            "pr.product_ean as ean", "pr.product_quantity as qty", "pr.image as image", "pr.product_price",
            "pr.currency_id", "pr.hits", "pr.unlimited", "pr.product_date_added", "pr.label_id"
        ];
        if ($category_id) {
            $fields[] = 'pr_cat.product_ordering';
        } else {
            if ($show_cat_name_uniq) {
                $fields[] = "GROUP_CONCAT(Distinct cat.`".$lang->get('name')."` SEPARATOR '<br>') AS namescats";
            } else {
                $fields[] = "GROUP_CONCAT(cat.`".$lang->get('name')."` SEPARATOR '<br>') AS namescats";
            }
        }
        $query_select_fields = implode(', ', $fields);
        $query_select_fields .= $query_filed;

        $query = "SELECT ".$query_select_fields." FROM `#__jshopping_products` AS pr
                LEFT JOIN `#__jshopping_products_to_categories` AS pr_cat ON pr_cat.product_id=pr.product_id
                LEFT JOIN `#__jshopping_categories` AS cat ON pr_cat.category_id=cat.category_id
                LEFT JOIN `#__jshopping_manufacturers` AS man ON pr.product_manufacturer_id=man.manufacturer_id
                $query_join
                WHERE pr.parent_id=0 ".$where." 
                GROUP BY pr.product_id ".
                $this->_allProductsOrder($order, $orderDir, $category_id)." ".
                $limit_query;
        
		$dispatcher = Factory::getApplication();
        $obj = $this;
        $dispatcher->triggerEvent('onBeforeDisplayListProductsGetAllProducts', array(&$obj, &$query, $filter, $limitstart, $limit, $order, $orderDir));
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        
        if (isset($options['label_image']) && $options['label_image']){
            $this->loadLablelImageForProductList($rows);
        }
        if (isset($options['vendor_name']) && $options['vendor_name']){
            $this->loadVendorNameForProductList($rows);
        }
        return $rows;
    }

    public function getCountItems(array $filters = [], array $params = []){
        $filter = $filters;
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();
        if (isset($filter['category_id']))
            $category_id = $filter['category_id'];
        else
            $category_id = '';

        $query_join = '';
        $where = $this->_getAllProductsQueryForFilter($filter);
        $query_select_fields = "count(pr.product_id)";
        if ($category_id) {
            $query_join .= " LEFT JOIN `#__jshopping_products_to_categories` AS pr_cat USING (product_id) ";
        }
        if (($filter['text_search'] ?? '') && $jshopConfig->admin_products_search_in_attribute){
            $query_join .= " left join `#__jshopping_products_attr` as PA on PA.product_id=pr.product_id and PA.publish>=0 ";
            $query_select_fields = "count(distinct pr.product_id)";
        }
        
        $query = "SELECT ".$query_select_fields." FROM `#__jshopping_products` AS pr
                  LEFT JOIN `#__jshopping_manufacturers` AS man ON pr.product_manufacturer_id=man.manufacturer_id
                  ".$query_join."
                  WHERE pr.parent_id=0 ".
                  $where;

		$dispatcher = Factory::getApplication();
        $obj = $this;
        $dispatcher->triggerEvent('onBeforeDisplayListProductsGetCountAllProducts', array(&$obj, &$query, $filter));
        $db->setQuery($query);
        return $db->loadResult();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllProducts($filter, $limitstart = null, $limit = null, $order = null, $orderDir = null, $options = array()){
        return $this->getListItems((array)$filter, ['order' => $order, 'dir' => $orderDir], ['limitstart' => $limitstart, 'limit' => $limit], (array)$options);
    }

    /**
     * @deprecated use getCountItems()
     */
    function getCountAllProducts($filter){
        return $this->getCountItems((array)$filter);
    }

    function productInCategory($product_id, $category_id) {
        $db = $this->getDatabase();
        $query = "SELECT prod_cat.category_id FROM `#__jshopping_products_to_categories` AS prod_cat
                   WHERE prod_cat.product_id = '".$db->escape($product_id)."' AND prod_cat.category_id = '".$db->escape($category_id)."'";
        $db->setQuery($query);
        $res = $db->execute();
        return $db->getNumRows($res);
    }

    function getMaxOrderingInCategory($category_id) {
        $db = $this->getDatabase();
        $query = "SELECT MAX(product_ordering) as k FROM `#__jshopping_products_to_categories` WHERE category_id = '".$db->escape($category_id)."'";
        $db->setQuery($query);
        return $db->loadResult();
    }

    function setCategoryToProduct($product_id, $categories = []){
        foreach($categories as $cat_id){
            if (!$this->productInCategory($product_id, $cat_id)){
                $this->addNewCategoryToProduct($product_id, $cat_id);
            }
        }
        //delete other cat for product
        $listcat = $this->getCategorysIdInProduct($product_id);
        foreach($listcat as $catid){
            if (!in_array($catid, $categories)){
                $this->deleteCategoryIdFromProduct($product_id, $catid);
            }
        }
    }

    function addNewCategoryToProduct($product_id, $cat_id) {
        $db = $this->getDatabase();
        $ordering = $this->getMaxOrderingInCategory($cat_id)+1;
        $data = (object)['product_id' => $product_id, 'category_id' => $cat_id, 'product_ordering' => $ordering];
        $db->insertObject('#__jshopping_products_to_categories', $data);        
    }

    function getCategorysIdInProduct($product_id) {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $query->select($db->qn('category_id'))
            ->from($db->qn('#__jshopping_products_to_categories'))
            ->where($db->qn('product_id') . '=' . $db->q($product_id));
        $db->setQuery($query);
        return $db->loadColumn();
    }

    function deleteCategoryIdFromProduct($product_id, $cat_id) {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $query->delete($db->qn('#__jshopping_products_to_categories'))
            ->where($db->qn('product_id') . '=' . $db->q($product_id))
            ->where($db->qn('category_id') . '=' . $db->q($cat_id));
        $db->setQuery($query);
        $db->execute();
    }

    function getRelatedProducts($product_id){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = "SELECT relation.product_related_id AS product_id, prod.`".$lang->get('name')."` as name, prod.image as image, prod.product_ean as ean
                FROM `#__jshopping_products_relations` AS relation
                LEFT JOIN `#__jshopping_products` AS prod ON prod.product_id=relation.product_related_id
                WHERE relation.product_id = '".$db->escape($product_id)."' order by relation.id";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    function getPrepareDataSave($input){
        $post = $input->post->getArray();
        $jshopConfig = JSFactory::getConfig();
        $_alias = JSFactory::getModel("alias");
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        foreach($languages as $lang){
            $post['name_'.$lang->language] = trim($post['name_'.$lang->language] ?? '');
            if ($jshopConfig->create_alias_product_category_auto && $post['alias_'.$lang->language]==""){
                $post['alias_'.$lang->language] = $post['name_'.$lang->language];
            }
            $post['alias_'.$lang->language] = ApplicationHelper::stringURLSafe($post['alias_'.$lang->language] ?? '');
            if ($post['alias_'.$lang->language]!="" && !$_alias->checkExistAlias2Group($post['alias_'.$lang->language], $lang->language, $post['product_id'])){
                $post['alias_'.$lang->language] = "";
                JSError::raiseWarning("", Text::_('JSHOP_ERROR_ALIAS_ALREADY_EXIST'));
            }
            $post['description_'.$lang->language] = $input->get('description'.$lang->id, '', 'RAW');
            $post['short_description_'.$lang->language] = $input->get('short_description_'.$lang->language, '', 'RAW');
            if ($jshopConfig->meta_data_save_as_raw) {
                $post['meta_title_'.$lang->language] = $input->get('meta_title_'.$lang->language, '', 'RAW');
                $post['meta_description_'.$lang->language] = $input->get('meta_description_'.$lang->language, '', 'RAW');
                $post['meta_keyword_'.$lang->language] = $input->get('meta_keyword_'.$lang->language, '', 'RAW');
            }
        }
        for($i = 0; $i < $jshopConfig->product_video_upload_count; $i++){
            if (isset($post['product_video_code_'.$i])){
                $post['product_video_code_'.$i] = $input->get('product_video_code_'.$i, '', 'RAW');
            }
        }
        return $this->prepareFormMarkers($post);
    }

    function save(array $post){
        $jshopConfig = JSFactory::getConfig();

        $dispatcher = Factory::getApplication();
        $product = JSFactory::getTable('product');
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        $post['product_id'] = (int)($post['product_id'] ?? 0);

        if ($id_vendor_cuser && $post['product_id']){
            HelperAdmin::checkAccessVendorToProduct($id_vendor_cuser, $post['product_id']);
        }
        if (isset($post['freeattribut'])){
            $post['freeattribut'] = array_filter((array)$post['freeattribut']);
        }
        if (isset($post['category_id'])){
            $post['category_id'] = array_values(array_filter(array_map('intval', (array)$post['category_id'])));
        }
        if (isset($post['related_products'])){
            $post['related_products'] = array_values(array_filter(array_map('intval', (array)$post['related_products'])));
        }
        if (isset($post['product_price'])) $post['product_price'] = Helper::saveAsPrice($post['product_price']);
        if (isset($post['product_old_price'])) $post['product_old_price'] = Helper::saveAsPrice($post['product_old_price']);
        if (isset($post['product_buy_price'])){
            $post['product_buy_price'] = Helper::saveAsPrice($post['product_buy_price']);
        }else{
            $post['product_buy_price'] = null;
        }
        if (isset($post['product_weight'])) $post['product_weight'] = Helper::saveAsPrice($post['product_weight']);
        if (isset($post['weight_volume_units'])) $post['weight_volume_units'] = Helper::saveAsPrice($post['weight_volume_units']);
        if (!$post['product_id']) $post['product_date_added'] = Helper::getJsDate();
        if (!isset($post['attrib_price'])) $post['attrib_price'] = null;
        if (!isset($post['attrib_ind_id'])) $post['attrib_ind_id'] = null;
        if (!isset($post['attrib_ind_price'])) $post['attrib_ind_price'] = null;
        if (!isset($post['attrib_ind_price_mod'])) $post['attrib_ind_price_mod'] = null;
        $post['date_modify'] = Helper::getJsDate();
        $post['edit'] = $post['product_id'];
        if ($id_vendor_cuser){
            $post['vendor_id'] = $id_vendor_cuser;
        }
        if (isset($post['category_id'])){
            if (!isset($post['main_category_id']) || !in_array((int)$post['main_category_id'], $post['category_id'])){
                $post['main_category_id'] = $post['category_id'][0] ?? 0;
            }
        }

        if (isset($post['attr_count']) && is_array($post['attr_count'])){
            foreach($post['attr_count'] as $key => $_qty) {
                $post['attr_count'][$key] = Helper::saveAsPrice($_qty);
            }
        }

        if (!empty($post['unlimited'])){
            $post['product_quantity'] = 1;
        }

		if (isset($post['product_quantity'])) $post['product_quantity'] = Helper::saveAsPrice($post['product_quantity']);
        // calculated in the form by js (without the publish state), the exact values are set by updateProductFromAttributes()
        if (isset($post['min_price'])) $post['min_price'] = Helper::saveAsPrice($post['min_price']);
        if (isset($post['different_prices'])) $post['different_prices'] = (int)$post['different_prices'] ? 1 : 0;

        if (isset($post['productfields']) && is_array($post['productfields'])){
            foreach($post['productfields'] as $productfield=>$val){
                if (is_array($val)){
                    $val = array_filter($val);
                    $post[$productfield] = implode(',', $val);
                }
            }
        }
        if ($jshopConfig->admin_show_product_extra_field){
            $_productfields = JSFactory::getModel("productfields");
            $list_productfields = $_productfields->getListItems([], [], [], ['groupordering' => 1]);
            if (isset($post['category_id'])) {
                $ch_active = array_keys($_productfields->getListForCats($post['category_id']));
            }
            foreach($list_productfields as $v){
                if (isset($post['category_id']) && isset($post['extra_field_'.$v->id])) {
                    if (!in_array($v->id, $ch_active)) {
                        $post['extra_field_'.$v->id] = '';
                    }
                }
            }
        }

        $dispatcher->triggerEvent('onBeforeDisplaySaveProduct', array(&$post, &$product));

        $product->bind($post);

        if (isset($post['set_main_image'])) {
            $image= JSFactory::getTable('image');
            $image->load($post['set_main_image']);
            if ($image->image_id){
                $product->image = $image->image_name;
            }
        }

        if (!$product->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')."<br>".$product->getError());
            return 0;
        }

        $product_id = $product->product_id;

        $dispatcher->triggerEvent('onAfterSaveProduct', array(&$product));

        $this->uploadVideo($product, $product_id, $post);

        $this->uploadImages($product, $product_id, $post);

        if ($jshopConfig->admin_show_product_files){
            $this->uploadFiles($product, $product_id, $post);
        }

        if ($jshopConfig->admin_show_attributes){
            $this->saveAttributes($product, $product_id, $post);
        }

        if (!empty($post['product_is_add_price']) && isset($post['product_add_discount'])){
            $this->saveAditionalPrice($product_id, (array)$post['product_add_discount'], (array)($post['quantity_start'] ?? []), (array)($post['quantity_finish'] ?? []));
        }

        $product_db = JSFactory::getTable('product');
        $product_db->load($product_id);
        $this->updateProductFromAttributes($product_db, $post);
        $product->min_price = $product_db->min_price;
        $product->different_prices = $product_db->different_prices;
        $product->product_quantity = $product_db->product_quantity;

        if ($jshopConfig->admin_show_freeattributes && isset($post['freeattribut'])){
            $this->saveFreeAttributes($product_id, $post['freeattribut']);
        }
		
        if ($jshopConfig->admin_show_product_extra_field){
            $this->saveExtraFields($product_id, $post);
        }

        if (isset($post['category_id'])){
            $this->setCategoryToProduct($product_id, $post['category_id']);
        }

        if (isset($post['related_products'])){
            $this->saveRelationProducts($product, $product_id, $post);
        }
		if (isset($post['options'])) {
			$this->saveProductOptions($product_id, (array)$post['options']);
		}
        if (isset($post['product_options_list'])){
            $this->saveProductOptionsList($product_id, (array)$post['product_options_list']);
        }

        $dispatcher->triggerEvent('onAfterSaveProductEnd', array($product_id));
        return $product;
    }

    function saveAditionalPrice($product_id, $product_add_discount, $quantity_start, $quantity_finish){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_products_prices` WHERE `product_id` = '".$db->escape($product_id)."'";
        $db->setQuery($query);
        $db->execute();

        $counter = 0;
        if (isset($product_add_discount) && count($product_add_discount)){
            foreach ($product_add_discount as $key=>$value){

                if ((!$quantity_start[$key] && !$quantity_finish[$key])) continue;

                $price = JSFactory::getTable('productprice');
                $price->product_id = (int)$product_id;
                $price->discount = Helper::saveAsPrice($product_add_discount[$key]);
                $price->product_quantity_start = intval($quantity_start[$key]);
                $price->product_quantity_finish = intval($quantity_finish[$key]);
                $price->store();
                $counter++;
            }
        }
        $db->setQuery("UPDATE `#__jshopping_products` SET `product_is_add_price`=".($counter>0 ? 1 : 0)." WHERE `product_id`=".(int)$product_id);
        $db->execute();
    }

    // attributes to remove from all combinations: columns of the table, at least one attribute is left
    protected function getAttributeColumnsRemove($product, $productAttribut, $post){
        $attr_columns = $productAttribut->getAttrColumnIds();
        $remove = array_values(array_intersect(array_unique(array_map('intval', (array)($post['attr_column_remove'] ?? []))), $attr_columns));
        if (!count($remove)){
            return [];
        }
        $active = $this->getAttribsDependentActiveByAttrList($product->getAttributes());
        $add = array_keys($this->getAttributeColumnsAdd($productAttribut, $post));
        $left = array_diff(array_unique(array_merge(array_map('intval', $active), $add)), $remove);
        if (!count($left)){
            return [];
        }
        return $remove;
    }

    // attributes added to all combinations: attr_id => value_id of this attribute
    protected function getAttributeColumnsAdd($productAttribut, $post){
        $attr_columns = $productAttribut->getAttrColumnIds();
        $add = [];
        foreach((array)($post['attr_column_add'] ?? []) as $attr_id => $value_id){
            $attr_id = (int)$attr_id;
            $value_id = (int)$value_id;
            if (in_array($attr_id, $attr_columns) && $value_id && $productAttribut->isValueOfAttribute($attr_id, $value_id)){
                $add[$attr_id] = $value_id;
            }
        }
        return $add;
    }

    public function updateProductFromAttributes($product, $post = null){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();
        $db = $this->getDatabase();
        // attributes are switched off - the shop does not use them, the product rows are ignored
        if ($jshopConfig->admin_show_attributes){
            $count_all = count($product->getAttributes());
            $attribs = $product->getAttributes(1);
            $attribs2 = $product->getAttributes2();
        }else{
            $count_all = 0;
            $attribs = [];
            $attribs2 = [];
        }
        $attrib_prices = count($attribs) ? array_column($attribs, 'price') : null;
        if (count($attribs2)){
            $attrib_ind_price_data = [array_column($attribs2, 'attr_id'), array_column($attribs2, 'price_mod'), array_column($attribs2, 'addprice')];
        }else{
            $attrib_ind_price_data = [null, null, null];
        }
        $db->setQuery("SELECT `discount` FROM `#__jshopping_products_prices` WHERE `product_id`=".(int)$product->product_id);
        $add_discounts = $db->loadColumn();
        $product->min_price = $this->getMinimalPrice($product->product_price, $attrib_prices, $attrib_ind_price_data, $product->product_is_add_price, $add_discounts);

        $different_prices = $product->product_is_add_price ? 1 : 0;
        if (is_array($attrib_prices) && count(array_unique(array_map('floatval', $attrib_prices))) > 1){
            $different_prices = 1;
        }
        $tmp_attr_ind_price = [];
        foreach($attribs2 as $v){
            $tmp_attr_ind_price[] = $v->price_mod.floatval($v->addprice);
        }
        if (count(array_unique($tmp_attr_ind_price)) > 1){
            $different_prices = 1;
        }
        $product->different_prices = $different_prices;

        // all combinations unpublished - nothing to buy
        if ($jshopConfig->stock && $count_all && !$product->unlimited){
            $qty = 0;
            foreach($attribs as $v){
                if ($v->count > 0) $qty += $v->count;
            }
            $product->product_quantity = $qty;
        }
        if ($product->unlimited){
            $product->product_quantity = 1;
        }
        $app->triggerEvent('onBeforeUpdateProductFromAttributes', array(&$product, &$post, &$attribs, &$attribs2, &$attrib_prices, &$count_all));
        return $product->store();
    }

    function saveFreeAttributes($product_id, $attribs){
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->delete($db->qn('#__jshopping_products_free_attr'))
            ->where($db->qn('product_id').' = '.(int)$product_id);
        $db->setQuery($query);
        $db->execute();

        if (is_array($attribs)){
            foreach($attribs as $attr_id=>$v){
                $row = JSFactory::getTable('productfreeattr');
                $row->product_id = (int)$product_id;
                $row->attr_id = (int)$attr_id;
                $row->store();
            }
        }
    }
	
	function saveExtraFields($product_id, $post){
		$table = JSFactory::getTable('producttofield');
        $table->load($product_id);
		$table->bind($post);
		$table->set('product_id', $product_id);
		return $table->store();
	}

    function saveProductOptions($product_id, $options){
        $db = $this->getDatabase();
        foreach($options as $key=>$value){
            $query = "INSERT INTO `#__jshopping_products_option` SET `product_id`=".(int)$product_id.", `key`=".$db->q($key).", `value`=".$db->q($value)
                ." ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)";
            $db->setQuery($query);
            $db->execute();
        }
    }

    public function saveProductOptionsList($product_id, $list){
        $db = $this->getDatabase();
        $query = "SELECT `key` FROM `#__jshopping_products_option` WHERE `product_id`=".(int)$product_id." AND `hide`=1";
        $db->setQuery($query);
        $hidden_keys = $db->loadColumn();
        $options = [];
        foreach((array)($list['key'] ?? []) as $i=>$key){
            $key = trim((string)$key);
            if ($key === '' || in_array($key, $hidden_keys)) continue;
            $options[$key] = [
                'value' => (string)($list['value'][$i] ?? ''),
                'display' => (int)($list['display'][$i] ?? 0)
            ];
        }
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));

        $query = "DELETE FROM `#__jshopping_products_option` WHERE `product_id`=".(int)$product_id." AND `hide`=0";
        if (count($options)){
            $query .= " AND `key` NOT IN (".implode(',', $db->q(array_keys($options))).")";
        }
        $db->setQuery($query);
        $db->execute();

        foreach($options as $key=>$opt){
            $query = "INSERT INTO `#__jshopping_products_option` SET `product_id`=".(int)$product_id.", `key`=".$db->q($key).", `value`=".$db->q($opt['value']).", `display`=".(int)$opt['display'].", `hide`=0"
                ." ON DUPLICATE KEY UPDATE `value`=VALUES(`value`), `display`=VALUES(`display`)";
            $db->setQuery($query);
            $db->execute();
        }
    }

    function getMinimalPrice($price, $attrib_prices, $attrib_ind_price_data, $is_add_price, $add_discounts){
        $minprice = Helper::saveAsPrice($price);
        if (is_array($attrib_prices)){
            $minprice = min(array_map(array('Joomla\Component\Jshopping\Site\Helper\Helper','saveAsPrice'), $attrib_prices));
        }

        if (is_array($attrib_ind_price_data[0])){
            $list_attr = JSFactory::getAllAttributes(1);
            $attr_ind_id = array_unique($attrib_ind_price_data[0]);
            $startprice = $minprice;
            foreach($attr_ind_id as $attr_id){
                if ($list_attr[$attr_id]->required == 0) {
                    continue;
                }
                $tmpprice = [];
                foreach($attrib_ind_price_data[0] as $k=>$tmp_attr_id){
                    if ($tmp_attr_id==$attr_id){
						$attrib_ind_price_data[2][$k] = Helper::saveAsPrice($attrib_ind_price_data[2][$k]);
                        if ($attrib_ind_price_data[1][$k]=="+"){
                            $tmpprice[] = $startprice + $attrib_ind_price_data[2][$k];
                        }elseif ($attrib_ind_price_data[1][$k]=="-"){
                            $tmpprice[] = $startprice - $attrib_ind_price_data[2][$k];
                        }elseif ($attrib_ind_price_data[1][$k]=="*"){
                            $tmpprice[] = $startprice * $attrib_ind_price_data[2][$k];
                        }elseif ($attrib_ind_price_data[1][$k]=="/"){
                            $tmpprice[] = $startprice / $attrib_ind_price_data[2][$k];
                        }elseif ($attrib_ind_price_data[1][$k]=="%"){
                            $tmpprice[] = $startprice * $attrib_ind_price_data[2][$k] / 100;
                        }elseif ($attrib_ind_price_data[1][$k]=="="){
                            $tmpprice[] = $attrib_ind_price_data[2][$k];
                        }
                    }
                }
				if (count($tmpprice)) {
					$startprice = min($tmpprice);
				}
            }
            $minprice = $startprice;
        }

        if ($is_add_price && is_array($add_discounts) && count($add_discounts)){
            $jshopConfig = JSFactory::getConfig();
            $max_discount = floatval(max($add_discounts));
            if ($jshopConfig->product_price_qty_discount == 1){
                $minprice = $minprice - $max_discount; //discount value
            }else{
                $minprice = $minprice - ($minprice * $max_discount / 100); //discount percent
            }
        }
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        return $minprice;
    }

    function copyProductBuildQuery($table, $array, $product_id){
        $db = $this->getDatabase();
        $query = "INSERT INTO `#__jshopping_products_".$table."` SET ";
        $array_keys = array('image_id', 'price_id', 'review_id', 'video_id', 'product_attr_id', 'value_id', 'id');
        foreach ($array as $key=>$value){
            if (in_array($key, $array_keys)) continue;
            if ($key=='product_id') $value = $product_id;
            $query .= "`".$key."` = '".$db->escape($value)."', ";
        }
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        return $query = substr($query, 0, strlen($query) - 2);
    }

    function uploadVideo($product, $product_id, $post){
        $jshopConfig = JSFactory::getConfig();
        for($i=0; $i<$jshopConfig->product_video_upload_count; $i++){
            if (!isset($post['product_video_code_'.$i]) && !isset($post['product_folder_video_'.$i]) && !isset($_FILES['product_video_'.$i])){
                continue;
            }
            $image_prev_video = "";
            $file_video = '';
            $code_video = (string)($post['product_video_code_'.$i] ?? '');
            $file_name_video = $post['product_folder_video_'.$i] ?? '';

            if (isset($_FILES['product_video_preview_'.$i])){
                $upload2 = new UploadFile($_FILES['product_video_preview_'.$i]);
                $upload2->setAllowFile($jshopConfig->allow_image_upload);
                $upload2->setCheckImage($jshopConfig->image_upload_check_content);
                $upload2->setDir($jshopConfig->video_product_path);
                $upload2->setFileNameMd5(0);
                $upload2->setFilterName(1);
                if ($upload2->upload()){
                    $image_prev_video = $upload2->getName();
                    @chmod($jshopConfig->video_product_path."/".$image_prev_video, $jshopConfig->upload_file_chmod);
                }else{
                    if ($upload2->getError() != 4){
                        JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_VIDEO_PREVIEW'));
                        Helper::saveToLog("error.log", "SaveProduct - Error upload video preview. code: ".$upload2->getError());
                    }
                }
                unset($upload2);
            }

            if (isset($_FILES['product_video_'.$i])){
                $upload = new UploadFile($_FILES['product_video_'.$i]);
                $upload->setAllowFile($jshopConfig->allow_video_upload);
                $upload->setDir($jshopConfig->video_product_path);
                $upload->setFileNameMd5(0);
                $upload->setFilterName(1);
                if ($upload->upload()){
                    $file_video = $upload->getName();
                    @chmod($jshopConfig->video_product_path."/".$file_video, $jshopConfig->upload_file_chmod);
                }else{
                    if ($upload->getError() != 4){
                        JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_VIDEO'));
                        Helper::saveToLog("error.log", "SaveProduct - Error upload video. code: ".$upload->getError());
                    }
                }
                unset($upload);
            }

            if ($code_video) {
                $this->addToProductVideoCode($product_id, $code_video, $image_prev_video);
            } elseif ($file_name_video) {
                $this->addToProductVideo($product_id, $file_name_video, $image_prev_video);
            } elseif ($file_video) {
                $this->addToProductVideo($product_id, $file_video, $image_prev_video);
            }
        }
    }

    function addToProductVideo($product_id, $name_video, $preview_image = '') {
        $video = JSFactory::getTable('productvideo');
        $video->product_id = (int)$product_id;
        $video->video_name = $name_video;
        $video->video_preview = $preview_image;
        $video->store();
    }

	function addToProductVideoCode($product_id, $code_video, $preview_image = '') {
        $video = JSFactory::getTable('productvideo');
        $video->product_id = (int)$product_id;
        $video->video_code = $code_video;
        $video->video_preview = $preview_image;
        $video->store();
    }

    function uploadImages($product, $product_id, $post){
        $jshopConfig = JSFactory::getConfig();
        $dispatcher = Factory::getApplication();
        $app = Factory::getApplication();

        for($i=0; $i<$jshopConfig->product_image_upload_count; $i++){
            if (!isset($_FILES['product_image_'.$i])){
                continue;
            }
            $upload = new UploadFile($_FILES['product_image_'.$i]);
            $upload->setAllowFile($jshopConfig->allow_image_upload);
            $upload->setCheckImage($jshopConfig->image_upload_check_content);
            $upload->setDir($jshopConfig->image_product_path);
			if ($jshopConfig->product_imagename_lowercase){
				$upload->name = strtolower($upload->name);
			}
            if (isset($post["product_image_name_".$i]) && $post["product_image_name_".$i] != '') {
                $upload->setNameWithoutExt($post["product_image_name_".$i]);
            }
            $upload->setFileNameMd5(0);
            $upload->setFilterName(1);
            $upload->setMaxSizeFile($jshopConfig->image_product_max_size_file);
            if ($upload->upload()){
                $name_image = $upload->getName();
                $name_thumb = 'thumb_'.$name_image;
                $name_full = 'full_'.$name_image;
                @chmod($jshopConfig->image_product_path."/".$name_image, $jshopConfig->upload_file_chmod);

                $path_image = $jshopConfig->image_product_path."/".$name_image;
                $path_thumb = $jshopConfig->image_product_path."/".$name_thumb;
                $path_full =  $jshopConfig->image_product_path."/".$name_full;
                rename($path_image, $path_full);

                if (!$this->checkUploadImageMinSize($path_full)){
                    JSError::raiseNotice("",Text::_('JSHOP_ERROR_UPLOAD_MIN_SIZE_IMAGE'));
                }

                $error = 0;
				if ($jshopConfig->image_product_original_width || $jshopConfig->image_product_original_height){
                    if (!ImageLib::resizeImageMagic($path_full, $jshopConfig->image_product_original_width, $jshopConfig->image_product_original_height, $jshopConfig->image_cut, $jshopConfig->image_fill, $path_full, $jshopConfig->image_quality, $jshopConfig->image_fill_color, $jshopConfig->image_interlace)){
                        JSError::raiseWarning("",Text::_('JSHOP_ERROR_CREATE_THUMBAIL'));
                        Helper::saveToLog("error.log", "SaveProduct - Error create thumbail");
                        $error = 1;
                    }
                }

                $size_im_product = $post['size_im_product'] ?? 1;
                if ($size_im_product==3){
                    copy($path_full, $path_thumb);
                    @chmod($path_thumb, $jshopConfig->upload_file_chmod);
                }else{
                    if ($size_im_product==1){
                        $product_width_image = $jshopConfig->image_product_width;
                        $product_height_image = $jshopConfig->image_product_height;
                    }else{
                        $product_width_image = $app->input->getInt('product_width_image');
                        $product_height_image = $app->input->getInt('product_height_image');
                    }

                    if ($product_width_image || $product_height_image){
                        if (!ImageLib::resizeImageMagic($path_full, $product_width_image, $product_height_image, $jshopConfig->image_cut, $jshopConfig->image_fill, $path_thumb, $jshopConfig->image_quality, $jshopConfig->image_fill_color, $jshopConfig->image_interlace)){
                            JSError::raiseWarning("",Text::_('JSHOP_ERROR_CREATE_THUMBAIL'));
                            Helper::saveToLog("error.log", "SaveProduct - Error create thumbail");
                            $error = 1;
                        }
                        @chmod($path_thumb, $jshopConfig->upload_file_chmod);
                    }
                }

                $size_full_product = $post['size_full_product'] ?? 1;
                if ($size_full_product==3){
                    copy($path_full, $path_image);
                    @chmod($path_image, $jshopConfig->upload_file_chmod);
                }else{
                    if ($size_full_product==1){
                        $product_full_width_image = $jshopConfig->image_product_full_width;
                        $product_full_height_image = $jshopConfig->image_product_full_height;
                    }else{
                        $product_full_width_image = $app->input->getInt('product_full_width_image');
                        $product_full_height_image = $app->input->getInt('product_full_height_image');
                    }

                    if ($product_full_width_image || $product_full_height_image){
                        if (!ImageLib::resizeImageMagic($path_full, $product_full_width_image, $product_full_height_image, $jshopConfig->image_cut, $jshopConfig->image_fill, $path_image, $jshopConfig->image_quality, $jshopConfig->image_fill_color, $jshopConfig->image_interlace)){
                            JSError::raiseWarning("",Text::_('JSHOP_ERROR_CREATE_THUMBAIL'));
                            $error = 1;
                        }
                        @chmod($path_image, $jshopConfig->upload_file_chmod);
                    }
                }

                if (!$error){
                    $n_img_id = $this->addToProductImage($product_id, $name_image, $post["product_image_descr_".$i] ?? '', $post["product_image_title_".$i] ?? null);
                    $dispatcher->triggerEvent('onAfterSaveProductImage', array($product_id, $name_image, $n_img_id, $i));
                }else{
                    // The image is not saved to the product, remove its files
                    @unlink($path_image);
                    @unlink($path_thumb);
                    @unlink($path_full);
                }
            }else{
                if ($upload->getError() != 4){
                    JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_IMAGE'));
                    Helper::saveToLog("error.log", "SaveProduct - Error upload image. code: ".$upload->getError());
                }
            }

            unset($upload);
        }

		for($i=0; $i<$jshopConfig->product_image_upload_count; $i++){
			if (($post['product_folder_image_'.$i] ?? '') != '') {
				if (file_exists($jshopConfig->image_product_path .'/'.$post['product_folder_image_'.$i])) {
					$name_image = $post['product_folder_image_'.$i];
					$name_thumb = 'thumb_'.$name_image;
					$name_full = 'full_'.$name_image;
                    $n_img_id = $this->addToProductImage($product_id, $name_image, $post["product_image_descr_".$i] ?? '', $post["product_image_title_".$i] ?? null);
					$dispatcher->triggerEvent('onAfterSaveProductFolerImage', array($product_id, $name_full, $name_image, $name_thumb, $n_img_id, $i));
				}
			}
		}
        
        if ($this->getProductMainImage($product_id) == ''){
            $list_images = $product->getImages();
            if (count($list_images)){
                $this->setProductMainImage($product_id, $list_images[0]->image_name);
                $product->image = $list_images[0]->image_name;
            }
        }

        if (isset($post['old_image_descr'])){
            $this->renameProductImageOld($post['old_image_descr'], $post['old_image_ordering'], $post['old_image_title'] ?? null, $post['old_image_attrs'] ?? null);
        }
        if (isset($post['old_image_name'])) {
            $this->renameFileProductImageOld($product, $post['old_image_name']);
        }
    }

    protected function getProductMainImage($product_id){
        $db = $this->getDatabase();
        $db->setQuery("SELECT `image` FROM `#__jshopping_products` WHERE `product_id`=".(int)$product_id);
        return (string)$db->loadResult();
    }

    // only the field image, the other fields of the product row are not overwritten
    protected function setProductMainImage($product_id, $image){
        $db = $this->getDatabase();
        $db->setQuery("UPDATE `#__jshopping_products` SET `image`=".$db->quote($image)." WHERE `product_id`=".(int)$product_id);
        $db->execute();
    }

    function checkUploadImageMinSize($pathimg){
        $jshopConfig = JSFactory::getConfig();
        $size = getimagesize($pathimg);
        $width = $size[0];
        $height = $size[1];
        if ($jshopConfig->image_product_original_width && $width < $jshopConfig->image_product_original_width){
            return 0;
        }
        if ($jshopConfig->image_product_original_height && $height < $jshopConfig->image_product_original_height){
            return 0;
        }
        if ($jshopConfig->image_product_full_width && $width < $jshopConfig->image_product_full_width){
            return 0;
        }
        if ($jshopConfig->image_product_full_height && $height < $jshopConfig->image_product_full_height){
            return 0;
        }
        return 1;
    }

    function addToProductImage($product_id, $name_image, $alt, $title = null) {
        $image = JSFactory::getTable('image');
        $image->set("image_id", 0);
        $image->set("product_id", $product_id);
        $image->set("image_name", $name_image);
        $image->set("name", $alt);
        $image->set("title", $title);
        $image->set("ordering", $image->getNextOrder("product_id='".intval($product_id)."'"));
        $image->store();
        return $image->image_id;
    }

    function renameProductImageOld($image_descr, $image_ordering, $title = null, $attrs = null){
        $db = $this->getDatabase();
        foreach($image_descr as $id=>$v){
            $ext_query = '';
            if (isset($title[$id])) {
                $ext_query = ', `title`='.$db->q($title[$id]);
            }
            if (isset($attrs[$id])) {
                $ext_query = ', `attrs`='.$db->q($attrs[$id]);
            }
            $query = "update `#__jshopping_products_images` set `name`='".$db->escape($image_descr[$id])."', `ordering`='".$db->escape($image_ordering[$id])."' ".$ext_query." where `image_id`='".$db->escape($id)."'";
            $db->setQuery($query);
            $db->execute();
        }
    }

    function renameFileProductImageOld($product, $names = []) {
        $jshopConfig = JSFactory::getConfig();
        $dir = $jshopConfig->image_product_path;        
        foreach($names as $id => $name) {
            if ($name) {
                $image = JSFactory::getTable('image');
                $image->load($id);
                $oldname = $image->image_name;
                $newname = File::rename($dir, $oldname, $name);
                if ($newname) {
                    if (!File::rename($dir,'thumb_'.$oldname, 'thumb_'.$newname, 0)) {
                        Helper::saveToLog("error.log", "SaveProduct - Error rename image ".'thumb_'.$oldname.' => '.'thumb_'.$newname);
                    }
                    if (!File::rename($dir,'full_'.$oldname, 'full_'.$newname, 0)) {
                        Helper::saveToLog("error.log", "SaveProduct - Error rename image ".'full_'.$oldname.' => '.'full_'.$newname);
                    }
                    $image->image_name = $newname;
                    $image->store();
                    if ($oldname == $this->getProductMainImage($image->product_id)) {
                        $this->setProductMainImage($image->product_id, $newname);
                        $product->image = $newname;
                    }
                } else {
                    Helper::saveToLog("error.log", "SaveProduct - Error rename image ".$oldname.' => '.$name);
                }
            }
        }
    }

    function uploadFiles($product, $product_id, $post){
        $jshopConfig = JSFactory::getConfig();
        if (!isset($post['product_demo_descr'])) $post['product_demo_descr'] = [];
        if (!isset($post['product_file_descr'])) $post['product_file_descr'] = [];
        if (!isset($post['product_file_sort'])) $post['product_file_sort'] = [];

        for($i=0; $i<$jshopConfig->product_file_upload_count; $i++){
            $file_demo = "";
            $file_sale = "";
            if ($jshopConfig->product_file_upload_via_ftp!=1 || $jshopConfig->server_files_select_disable){
                if (isset($_FILES['product_demo_file_'.$i])) {
                    $upload = new UploadFile($_FILES['product_demo_file_'.$i]);
                    $upload->setDir($jshopConfig->demo_product_path);
                    $upload->setFileNameMd5(0);
                    $upload->setFilterName(1);
                    if ($upload->upload()){
                        $file_demo = $upload->getName();
                        @chmod($jshopConfig->demo_product_path."/".$file_demo, $jshopConfig->upload_file_chmod);
                    }else{
                        if ($upload->getError() != 4){
                            JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_FILE_DEMO'));
                            Helper::saveToLog("error.log", "SaveProduct - Error upload demo. code: ".$upload->getError());
                        }
                    }
                    unset($upload);
                }

                if (isset($_FILES['product_file_'.$i])) {
                    $upload = new UploadFile($_FILES['product_file_'.$i]);
                    $upload->setDir($jshopConfig->files_product_path);
                    $upload->setFileNameMd5(0);
                    $upload->setFilterName(1);
                    if ($upload->upload()){
                        $file_sale = $upload->getName();
                        @chmod($jshopConfig->files_product_path."/".$file_sale, $jshopConfig->upload_file_chmod);
                    }else{
                        if ($upload->getError() != 4){
                            JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_FILE_SALE'));
                            Helper::saveToLog("error.log", "SaveProduct - Error upload file sale. code: ".$upload->getError());
                        }
                    }
                    unset($upload);
                }
            }

            if (!$jshopConfig->server_files_select_disable){
                if (!$file_demo && isset($post['product_demo_file_name_'.$i]) && $post['product_demo_file_name_'.$i]){
                    if (Helper::getFilePathInDir($jshopConfig->demo_product_path, $post['product_demo_file_name_'.$i])){
                        $file_demo = $post['product_demo_file_name_'.$i];
                    }else{
                        JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_FILE_DEMO').' '.$post['product_demo_file_name_'.$i]);
                    }
                }
                if (!$file_sale && isset($post['product_file_name_'.$i]) && $post['product_file_name_'.$i]){
                    if (Helper::getFilePathInDir($jshopConfig->files_product_path, $post['product_file_name_'.$i])){
                        $file_sale = $post['product_file_name_'.$i];
                    }else{
                        JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_FILE_SALE').' '.$post['product_file_name_'.$i]);
                    }
                }
            }

            if ($file_demo!="" || $file_sale!=""){
                $this->addToProductFiles($product_id, $file_demo, $post['product_demo_descr_'.$i] ?? '', $file_sale, $post['product_file_descr_'.$i] ?? '', $post['product_file_sort_'.$i] ?? 0, $i, $post);
            }
        }
        //Update description files
        $this->productUpdateDescriptionFiles($post['product_demo_descr'], $post['product_file_descr'], $post['product_file_sort'], $post);
    }

    function addToProductFiles($product_id, $file_demo, $demo_descr, $file_sale, $file_descr, $sort, $i = null, $post = array()){
        $data = array();
        $data['product_id'] = $product_id;
        $data['demo'] = $file_demo;
        $data['demo_descr'] = $demo_descr;
        $data['file'] = $file_sale;
        $data['file_descr'] = $file_descr;
        $data['ordering'] = $sort;

        $row = JSFactory::getTable('productFiles');
        $row->bind($data);
        extract(Helper::js_add_trigger(get_defined_vars(), "beforeStore"));
        return $row->store();
    }

    function productUpdateDescriptionFiles($demo_descr, $file_descr, $ordering, $post = []) {
        foreach($ordering as $file_id=>$value){
            $row = JSFactory::getTable('productFiles');
            $row->id = $file_id;
            $row->demo_descr = $demo_descr[$file_id];
            $row->file_descr = $file_descr[$file_id];
            $row->ordering = $ordering[$file_id];
            extract(Helper::js_add_trigger(get_defined_vars(), "beforeStore"));
            $row->store();
        }
        return 1;
    }

    function saveAttributes($product, $product_id, $post){
        $app = Factory::getApplication();
        $softDelete = JSFactory::getConfig()->soft_delete;
        $productAttribut = JSFactory::getTable('productAttribut');
        $productAttribut->set("product_id", $product_id);
        // only the combinations explicitly removed in the form (and belonging to this product)
        $delete_ids = array_filter(array_unique(array_map('intval', (array)($post['delete_product_attr_id'] ?? []))));
        if (count($delete_ids)){
            $exist_ids = array_map('intval', array_column($product->getAttributes(), 'product_attr_id'));
            foreach(array_intersect($delete_ids, $exist_ids) as $id){
                if ($softDelete){
                    $productAttribut->trashAttribute($id);
                }else{
                    $productAttribut->deleteAttribute($id);
                }
            }
        }

        // attributes removed from / added to all combinations (columns of the table in the form)
        $columns_remove = $this->getAttributeColumnsRemove($product, $productAttribut, $post);
        $columns_add = $this->getAttributeColumnsAdd($productAttribut, $post);
        foreach($columns_remove as $attr_id){
            $productAttribut->setColumnValue($product_id, $attr_id, 0);
        }
        foreach($columns_add as $attr_id => $value_id){
            $productAttribut->setColumnValue($product_id, $attr_id, $value_id);
        }

        if (is_array($post['attrib_price'])){
            foreach($post['attrib_price'] as $k=>$v){
                $productAttribut = JSFactory::getTable('productAttribut');
                $productAttribut->set("product_id", $product_id);
                $a_price = Helper::saveAsPrice($post['attrib_price'][$k]);
                $a_old_price = Helper::saveAsPrice($post['attrib_old_price'][$k] ?? 0);
                $a_buy_price = Helper::saveAsPrice($post['attrib_buy_price'][$k] ?? 0);
                $a_count = $post['attr_count'][$k];
                $a_ean = $post['attr_ean'][$k] ?? '';
                $a_manufacturer_code = $post['attr_manufacturer_code'][$k] ?? '';
                $a_real_ean = $post['attr_real_ean'][$k] ?? '';
                $a_weight_volume_units = $post['attr_weight_volume_units'][$k] ?? 0;
                $a_weight = $post['attr_weight'][$k] ?? 0;
                $values = [];
                foreach($post['attrib_id'] as $field_id=>$val){
                    $values[(int)$field_id] = (int)$val[$k];
                }
                $set_values = 1;
                $trashed_id = 0;
                if (!$post['product_attr_id'][$k] && $softDelete){
                    // the same combination is in the trash - restore it instead of creating a duplicate
                    $trashed_id = $productAttribut->getTrashedIdByValues($product_id, $values);
                }
                if ($post['product_attr_id'][$k]){
                    $productAttribut->load($post['product_attr_id'][$k]);
                    $values_changed = 0;
                    foreach($values as $field_id=>$val){
                        if ((int)$productAttribut->{"attr_".$field_id} != $val) $values_changed = 1;
                    }
                    if ($values_changed && $productAttribut->getExistIdByValues($product_id, $values, $productAttribut->product_attr_id)){
                        // changed values of the row give an existing combination - keep the old values
                        $set_values = 0;
                        JSError::raiseWarning('', Text::_('JSHOP_ATTRIBUTE_EXIST'));
                    }
                }elseif ($trashed_id){
                    $productAttribut->load($trashed_id);
                    $productAttribut->set("publish", 1);
                }else{
                    $productAttribut->set("product_attr_id", 0);
                    $productAttribut->set("ext_attribute_product_id", 0);
                    $productAttribut->set("publish", 1);
                }
                $productAttribut->set("price", $a_price);
                if (isset($post['attrib_old_price'][$k])) {
                    $productAttribut->set("old_price", $a_old_price);
                }
                if (isset($post['attrib_buy_price'][$k])) {
                    $productAttribut->set("buy_price", $a_buy_price);
                }
                if (isset($post['attr_count'][$k])) {
                    $productAttribut->set("count", $a_count);
                }
                if (isset($post['attr_ean'][$k])) {
                    $productAttribut->set("ean", $a_ean);
                }
                if (isset($post['attr_manufacturer_code'][$k])) {
                    $productAttribut->set("manufacturer_code", $a_manufacturer_code);
                }
                if (isset($post['attr_real_ean'][$k])) {
                    $productAttribut->set("real_ean", $a_real_ean);
                }
                if (isset($post['attr_weight_volume_units'][$k])) {
                    $productAttribut->set("weight_volume_units", $a_weight_volume_units);
                }
                if (isset($post['attr_weight'][$k])) {
                    $productAttribut->set("weight", $a_weight);
                }
                if ($set_values){
                    foreach($values as $field_id=>$val){
                        $productAttribut->set("attr_".$field_id, $val);
                    }
                }
                $app->triggerEvent('onBeforeProductAttributStore', array(&$productAttribut, &$product, &$product_id, &$post, $k));
                if ($productAttribut->check()){
                    $productAttribut->store();
                }
            }
        }

        if (count($columns_remove)){
            // the same combinations after removing an attribute: the first row is kept
            $productAttribut = JSFactory::getTable('productAttribut');
            $duplicate_ids = $productAttribut->getDuplicateIds($product_id);
            $app->triggerEvent('onBeforeProductAttributDeleteDuplicates', array(&$product_id, &$duplicate_ids));
            foreach($duplicate_ids as $id){
                if ($softDelete){
                    $productAttribut->trashAttribute($id);
                }else{
                    $productAttribut->deleteAttribute($id);
                }
            }
        }

        // independent attributes: delete only the rows explicitly removed in the form
        $delete_ids2 = array_filter(array_unique(array_map('intval', (array)($post['delete_attr2_id'] ?? []))));
        if (count($delete_ids2)){
            $exist_ids2 = array_map('intval', array_column($product->getAttributes2(), 'id'));
            $productAttribut2 = JSFactory::getTable('productAttribut2');
            foreach(array_intersect($delete_ids2, $exist_ids2) as $id){
                $productAttribut2->deleteAttribute($id);
            }
        }

        if (is_array($post['attrib_ind_id'])){
            // existing rows by id and by attr_id + attr_value_id (rows posted without id must not be duplicated)
            $exist_attr2 = [];
            $exist_attr2_values = [];
            foreach($product->getAttributes2() as $v){
                $exist_attr2[(int)$v->id] = (int)$v->attr_id.'_'.(int)$v->attr_value_id;
                $exist_attr2_values[(int)$v->attr_id.'_'.(int)$v->attr_value_id] = (int)$v->id;
            }
            foreach($post['attrib_ind_id'] as $k=>$v){
                $a_id = intval($post['attrib_ind_id'][$k]);
                $a_value_id = intval($post['attrib_ind_value_id'][$k]);
                $a_price = Helper::saveAsPrice($post['attrib_ind_price'][$k]);
                $a_mod_price = $post['attrib_ind_price_mod'][$k];
                // the id is taken only when it is the row of the same value (rows added by addons have no id, the list of ids can be shifted)
                $row_id = (int)($post['attrib_ind_row_id'][$k] ?? 0);
                if (($exist_attr2[$row_id] ?? '') !== $a_id.'_'.$a_value_id){
                    $row_id = $exist_attr2_values[$a_id.'_'.$a_value_id] ?? 0;
                }

                $productAttribut2 = JSFactory::getTable('productAttribut2');
                if ($row_id){
                    $productAttribut2->load($row_id);
                }else{
                    $productAttribut2->set("id", 0);
                }
                $productAttribut2->set("product_id", $product_id);
                $productAttribut2->set("attr_id", $a_id);
                $productAttribut2->set("attr_value_id", $a_value_id);
                $productAttribut2->set("price_mod", $a_mod_price);
                $productAttribut2->set("addprice", $a_price);
                if (isset($post['attrib_ind_old_price'])){
                    $productAttribut2->set("old_price", Helper::saveAsPrice($post['attrib_ind_old_price'][$k] ?? 0));
                }
                $app->triggerEvent('onBeforeProductAttribut2Store', array(&$productAttribut2, &$product, &$product_id, &$post, $k));
                if ($productAttribut2->check()){
                    $productAttribut2->store();
                }
            }
        }
        extract(Helper::js_add_trigger(get_defined_vars(), "after"));
    }

    function saveRelationProducts($product, $product_id, $post){
        $db = $this->getDatabase();

        if ($post['edit']) {
            $query = "DELETE FROM `#__jshopping_products_relations` WHERE `product_id` = '".$db->escape($product_id)."'";
            $db->setQuery($query);
            $db->execute();
        }

        $post['related_products'] = array_unique($post['related_products']);
        foreach($post['related_products'] as $key => $value){
            if ($value!=0 && $product_id != $value && !$this->getExistRelationProduct($product_id, $value)) {
                $query = "INSERT INTO `#__jshopping_products_relations` SET `product_id` = '" . $db->escape($product_id) . "', `product_related_id` = '" . $db->escape($value) . "'";
                $db->setQuery($query);
                $db->execute();
            }
        }
    }

    function getExistRelationProduct($product_id, $product_related_id) {
        $db = $this->getDatabase();
        $query = "SELECT id FROM `#__jshopping_products_relations` 
        WHERE `product_id`=".$db->q($product_id)." AND `product_related_id`=".$db->q($product_related_id);
        $db->setQuery($query);
        return $db->loadResult();
    }

    function getModPrice($price, $newprice, $mod){
        $result = 0;
        switch($mod){
            case '=':
            $result = $newprice;
            break;
            case '+':
            $result = $price + $newprice;
            break;
            case '-':
            $result = $price - $newprice;
            break;
            case '*':
            $result = $price * $newprice;
            break;
            case '/':
            $result = $price / $newprice;
            break;
            case '%':
            $result = $price * $newprice / 100;
            break;
        }
    return $result;
    }

    public function getModPriceSql($field, $value, $mod){
        $value = (float)$value;
        $field = "`".$field."`";
        switch($mod){
            case '=':
                return " ".$field."='".$value."' ";
            case '%':
                return " ".$field."=".$field." * '".$value."' / 100 ";
            case '/':
                if ($value == 0){
                    return '';
                }
                return " ".$field."=".$field." / '".$value."' ";
            case '+':
            case '-':
            case '*':
                return " ".$field."=".$field." ".$mod." '".$value."' ";
        }
        return '';
    }

    function updatePriceAndQtyDependAttr($product_id, $post){
        $db = $this->getDatabase();
        $_adv_query = array();
        $apply_price = $post['price_attr_depend'] ?? 1;
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));

        if ($apply_price && isset($post['product_price']) && $post['product_price']!=""){
            if (isset($post['use_old_val_price']) && $post['use_old_val_price']==1){
                $_adv_query[] = " `old_price`=`price` ";
            }
            $_adv_query[] = $this->getModPriceSql('price', Helper::saveAsPrice($post['product_price']), $post['mod_price'] ?? '');
        }

        if ($apply_price && isset($post['product_old_price']) && $post['product_old_price']!=""){
            $_adv_query[] = $this->getModPriceSql('old_price', Helper::saveAsPrice($post['product_old_price']), $post['mod_old_price'] ?? '');
        }

        if (isset($post['product_quantity']) && $post['product_quantity']!=""){
            $_adv_query[] = " `count`= '".$db->escape($post['product_quantity'])."' ";
        }

        $_adv_query = array_filter($_adv_query);
        if (count($_adv_query)>0){
            $adv_query = implode(" , ", $_adv_query);
            $query = "update `#__jshopping_products_attr` SET ".$adv_query." where product_id='".(int)$product_id."'";
            $db->setQuery($query);
            $db->execute();
        }
    }

    public function updatePriceIndependAttr($product_id, $post){
        $db = $this->getDatabase();
        $apply_price = $post['price_attr_independ'] ?? 0;
        $price_mods = ['+', '-', '='];
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));

        if (!$apply_price || !isset($post['product_price']) || $post['product_price']==""){
            return;
        }
        $set = $this->getModPriceSql('addprice', Helper::saveAsPrice($post['product_price']), $post['mod_price'] ?? '');
        if ($set == ''){
            return;
        }
        $price_mods = array_map([$db, 'quote'], $price_mods);
        $query = "update `#__jshopping_products_attr2` SET ".$set." where product_id='".(int)$product_id."' and `price_mod` IN (".implode(",", $price_mods).")";
        $db->setQuery($query);
        $db->execute();
    }

	function productGroupUpdate($id, $post){
		$jshopConfig = JSFactory::getConfig();
		$product = JSFactory::getTable('product');
		$product->load($id);
        $app = Factory::getApplication();
        $app->triggerEvent('onBeforeProductGroupUpdate', array(&$product, &$post));
		if ($post['access']!=-1){
			$product->set('access', $post['access']);
		}
		if ($post['product_publish']!=-1){
			$product->set('product_publish', $post['product_publish']);
		}
		if ($post['product_weight']!=""){
			$product->set('product_weight', $post['product_weight']);
		}
		if ($post['product_quantity']!=""){
			$product->set('product_quantity', $post['product_quantity']);
			$product->set('unlimited', 0);
		}
		if (isset($post['unlimited']) && $post['unlimited']){
			$product->set('product_quantity', 1);
			$product->set('unlimited', 1);
		}
		if (isset($post['product_template']) && $post['product_template'] != -1){
			$product->set('product_template', $post['product_template']);
		}
		if (isset($post['product_tax_id']) && $post['product_tax_id']!=-1){
			$product->set('product_tax_id', $post['product_tax_id']);
		}
		if (isset($post['product_manufacturer_id']) && $post['product_manufacturer_id']!=-1){
			$product->set('product_manufacturer_id', $post['product_manufacturer_id']);
		}
		if (isset($post['vendor_id']) && $post['vendor_id']!=-1){
			$product->set('vendor_id', $post['vendor_id']);
		}
		if (isset($post['delivery_times_id']) && $post['delivery_times_id']!=-1){
			$product->set('delivery_times_id', $post['delivery_times_id']);
		}
		if (isset($post['label_id']) && $post['label_id']!=-1){
			$product->set('label_id', $post['label_id']);
		}
		if (isset($post['weight_volume_units']) && $post['weight_volume_units']!=""){
			$product->set('weight_volume_units', $post['weight_volume_units']);
			$product->set('basic_price_unit_id', $post['basic_price_unit_id']);
		}
		if ($post['product_price']!=""){
			$oldprice = $product->product_price;
			$price = $this->getModPrice($product->product_price, Helper::saveAsPrice($post['product_price']), $post['mod_price']);
			$product->set('product_price', $price);
			if ($post['use_old_val_price']==1){
				$product->set('product_old_price', $oldprice);
			}
		}
		if (isset($post['product_old_price']) && $post['product_old_price']!=""){
			$price = $this->getModPrice($product->product_old_price, Helper::saveAsPrice($post['product_old_price']), $post['mod_old_price']);
			$product->set('product_old_price', $price);
		}
		if (isset($post['product_buy_price']) && $post['product_buy_price']!=""){
			$product->set('product_buy_price', $post['product_buy_price']);
		}
		if (isset($post['product_price']) && $post['product_price']!="" || $post['product_old_price']!=""){
			$product->set('currency_id', $post['currency_id']);
		}
		if (isset($post['category_id']) && $post['category_id']){
			$this->setCategoryToProduct($id, $post['category_id']);
			if (!in_array($product->main_category_id, $post['category_id'])) {
				$product->set('main_category_id', $post['category_id'][0]);
			}
		}
		if ($jshopConfig->admin_show_product_extra_field){
			$_productfields = JSFactory::getModel("productfields");
			$list_productfields = $_productfields->getListItems([], [], [], ['groupordering' => 1]);
			$product_ef = [];
			foreach($list_productfields as $v) {
				$_nef = 'extra_field_'.$v->id;
				if ($v->type != 1) {
					$_data = $post['productfields'][$_nef] ?? [];
					$_data = array_diff($_data, [-1]);
					if (count($_data)) {
                        $_data = array_filter($_data);
						$product_ef[$_nef] = implode(',', $_data);
					}
				} else {
					if (isset($post[$_nef]) && $post[$_nef] != ''){
						$product_ef[$_nef] = $post[$_nef];
					}
				}
			}
			if (count($product_ef)){
				$this->saveExtraFields($id, $product_ef);
			}
		}
		$this->updatePriceAndQtyDependAttr($id, $post);
		$this->updatePriceIndependAttr($id, $post);
		$product->store();
        if ((isset($post['related_products']) && count($post['related_products'])) || $post['add_new_related'] == 2 ) {
			$post['related_products'] = $post['related_products'] ?? [];
            $_data = ['related_products' => $post['related_products'], 'edit' => $post['add_new_related']];
            $this->saveRelationProducts($product, $id, $_data);
        }

		if ($post['product_price']!=""){
			$mprice = $product->getMinimumPrice();
			$product->set('min_price', $mprice);
		}
		if (!$product->unlimited){
			$qty = $product->getFullQty();
			$product->set('product_quantity', $qty);
		}
		$product->date_modify = Helper::getJsDate();
		extract(Helper::js_add_trigger(get_defined_vars(), "beforeStore"));
        $app->triggerEvent('onBeforeProductGroupUpdateStore', array(&$product, &$post));
		$product->store();
	}

    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $res = array();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveProduct', array(&$cid));
        foreach($cid as $id){
            $this->delete($id);
            if ($msg){
                $app->enqueueMessage(sprintf(Text::_('JSHOP_PRODUCT_DELETED'), $id), 'message');
            }
            $res[$id] = true;
        }
        $dispatcher->triggerEvent('onAfterRemoveProduct', array(&$cid));
        return $res;
    }

    function delete($pid){
        if (!$pid) {
			return 0;
		}
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();

        $product = JSFactory::getTable('product');
        $product->load($pid);
        $query = "DELETE FROM `#__jshopping_products` WHERE `product_id` = '".$db->escape($pid)."' or `parent_id` = '".$db->escape($pid)."' ";
        $db->setQuery($query);
        $db->execute();

        $query = "DELETE FROM `#__jshopping_products_attr` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();

        $query = "DELETE FROM `#__jshopping_products_attr2` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();

        $query = "DELETE FROM `#__jshopping_products_prices` WHERE `product_id` = '".$db->escape($pid)."'";
        $db->setQuery($query);
        $db->execute();

        $query = "DELETE FROM `#__jshopping_products_relations` WHERE `product_id` = '" . $db->escape($pid) . "' OR `product_related_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();

        $query = "DELETE FROM `#__jshopping_products_to_categories` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();
		
		$query = "DELETE FROM `#__jshopping_products_to_extra_fields` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();

        $images = $product->getImages();
        $videos = $product->getVideos();
        $files = $product->getFiles();

        if (count($images)){
            foreach($images as $image){
                $query = "select count(*) as k from #__jshopping_products_images where image_name='".$db->escape($image->image_name)."' and product_id!='".$db->escape($pid)."'";
                $db->setQuery($query);
                if (!$db->loadResult()){
                    @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($image->image_name),'thumb',2));
                    @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($image->image_name),'',2));
                    @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($image->image_name),'full',2));
                }
            }
        }

        $query = "DELETE FROM `#__jshopping_products_images` WHERE `product_id` = '".$db->escape($pid)."'";
        $db->setQuery($query);
        $db->execute();

        if (count($videos)) {
            foreach ($videos as $video) {
                $query = "select count(*) as k from #__jshopping_products_videos where video_name='".$db->escape($video->video_name)."' and product_id!='".$db->escape($pid)."'";
                $db->setQuery($query);
                if (!$db->loadResult()){
                    @unlink($jshopConfig->video_product_path . "/" . Helper::getSafeFileName($video->video_name));
                    if ($video->video_preview){
                        @unlink($jshopConfig->video_product_path . "/" . Helper::getSafeFileName($video->video_preview));
                    }
                }
            }
        }

        $query = "DELETE FROM `#__jshopping_products_videos` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();

        if (count($files)){
            foreach($files as $file){
                $query = "select count(*) as k from #__jshopping_products_files where demo='".$db->escape($file->demo)."' and product_id!='".$db->escape($pid)."'";
                $db->setQuery($query);
                if (!$db->loadResult()){
                    if ($path = Helper::getFilePathInDir($jshopConfig->demo_product_path, $file->demo)) @unlink($path);
                }

                $query = "select count(*) as k from #__jshopping_products_files where file='".$db->escape($file->file)."' and product_id!='".$db->escape($pid)."'";
                $db->setQuery($query);
                if (!$db->loadResult()){
                    if ($path = Helper::getFilePathInDir($jshopConfig->files_product_path, $file->file)) @unlink($path);
                }
            }
        }

        $query = "DELETE FROM `#__jshopping_products_files` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();
        
        $query = "DELETE FROM `#__jshopping_products_free_attr` WHERE `product_id` = '" . $db->escape($pid) . "'";
        $db->setQuery($query);
        $db->execute();
    }

    function deleteImage($image_id){
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();

        $query = "SELECT * FROM `#__jshopping_products_images` WHERE image_id = '".$db->escape($image_id)."'";
        $db->setQuery($query);
        $row = $db->loadObject();

        $query = "DELETE FROM `#__jshopping_products_images` WHERE `image_id` = '".$db->escape($image_id)."'";
        $db->setQuery($query);
        $db->execute();

        $query = "select count(*) as k from #__jshopping_products_images where image_name='".$db->escape($row->image_name)."' and product_id!='".$db->escape($row->product_id)."'";
        $db->setQuery($query);
        if (!$db->loadResult()){
            @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($row->image_name),'thumb',2));
            @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($row->image_name),'',2));
            @unlink(Helper::getPatchProductImage(Helper::getSafeFileName($row->image_name),'full',2));
        }

        $product = JSFactory::getTable('product');
        $product->load($row->product_id);
        if ($product->image==$row->image_name){
            $product->image = '';
            $list_images = $product->getImages();
            if (count($list_images)){
                $product->image = $list_images[0]->image_name;
            }
            $product->store();
        }
    }

    function deleteVideo($video_id){
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();

        $query = "SELECT * FROM `#__jshopping_products_videos` WHERE video_id = '".$db->escape($video_id)."'";
        $db->setQuery($query);
        $row = $db->loadObject();

        $query = "select count(*) from #__jshopping_products_videos where video_name='".$db->escape($row->video_name)."' and product_id!='".$db->escape($row->product_id)."'";
        $db->setQuery($query);
        if (!$db->loadResult()){
            @unlink($jshopConfig->video_product_path . "/" . Helper::getSafeFileName($row->video_name));
            if ($row->video_preview){
                @unlink($jshopConfig->video_product_path . "/" . Helper::getSafeFileName($row->video_preview));
            }
        }

        $query = "DELETE FROM `#__jshopping_products_videos` WHERE `video_id` = '" . $db->escape($video_id) . "'";
        $db->setQuery($query);
        $db->execute();
    }

    function deleteFile($id, $type){
        $jshopConfig = JSFactory::getConfig();
        $db = $this->getDatabase();

        $query = "SELECT * FROM `#__jshopping_products_files` WHERE `id` = '".$db->escape($id)."'";
        $db->setQuery($query);
        $row = $db->loadObject();

        $delete_row = 0;

        if ($type=="demo"){
            if ($row->file==""){
                $query = "DELETE FROM `#__jshopping_products_files` WHERE `id` = '".$db->escape($id)."'";
                $db->setQuery($query);
                $db->execute();
                $delete_row = 1;
            }else{
                $query = "update `#__jshopping_products_files` set `demo`='', demo_descr='' WHERE `id` = '".$db->escape($id)."'";
                $db->setQuery($query);
                $db->execute();
            }

            $query = "select count(*) as k from #__jshopping_products_files where demo='".$db->escape($row->demo)."'";
            $db->setQuery($query);
            if (!$db->loadResult()){
                if ($path = Helper::getFilePathInDir($jshopConfig->demo_product_path, $row->demo)) @unlink($path);
            }
        }

        if ($type=="file"){
            if ($row->demo==""){
                $query = "DELETE FROM `#__jshopping_products_files` WHERE `id` = '".$db->escape($id)."'";
                $db->setQuery($query);
                $db->execute();
                $delete_row = 1;
            }else{
                $query = "update `#__jshopping_products_files` set `file`='', file_descr='' WHERE `id` = '".$db->escape($id)."'";
                $db->setQuery($query);
                $db->execute();
            }

            $query = "select count(*) as k from #__jshopping_products_files where file='".$db->escape($row->file)."'";
            $db->setQuery($query);
            if (!$db->loadResult()){
                if ($path = Helper::getFilePathInDir($jshopConfig->files_product_path, $row->file)) @unlink($path);
            }
        }
        return $delete_row;
    }

    function publish(array $cid, $flag){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishProduct', array(&$cid, &$flag));
        foreach($cid as $id){
            $this->publishProduct($id, $flag);
        }
        $dispatcher->triggerEvent('onAfterPublishProduct', array(&$cid, &$flag));
    }

    function publishProduct($id, $flag){
        $db = $this->getDatabase();
        $query = "UPDATE `#__jshopping_products` SET `product_publish`=".(int)$flag." "
                . "WHERE `product_id`=".(int)$id;
        $db->setQuery($query);
        $db->execute();
    }

    function copyProducts($cid){
        $text = array();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeCopyProduct', array(&$cid));
        foreach($cid as $key=>$value){
            $product = $this->copyProduct($value);
			$dispatcher->triggerEvent('onCopyProductEach', array(&$cid, &$key, &$value, &$product));
            $text[] = sprintf(Text::_('JSHOP_PRODUCT_COPY_TO'), $value, $product->product_id)."<br>";
        }
        $dispatcher->triggerEvent('onAfterCopyProduct', array(&$cid));
        return $text;
    }

    function copyProduct($pid){
        $db = $this->getDatabase();
        $languages = JSFactory::getModel("languages")->getListItems(['publish' => 1]);
        $tables = array('attr', 'attr2', 'images', 'prices', 'relations', 'to_categories', 'videos', 'files', 'free_attr', 'to_extra_fields');
        Factory::getApplication()->triggerEvent('onBeforeStartCopyProduct', array(&$pid, &$tables, &$languages));

        $product = JSFactory::getTable('product');
        $product->load($pid);
        $product->product_id = null;
        $product->product_publish = 0;
        foreach($languages as $lang){
            $name_alias = 'alias_'.$lang->language;
            if ($product->$name_alias){
                $product->$name_alias = $product->$name_alias.date('ymdHis');
            }
        }
        $product->product_date_added = Helper::getJsDate();
        $product->date_modify = Helper::getJsDate();
        $product->average_rating = 0;
        $product->reviews_count = 0;
        $product->hits = 0;
        $product->store();

        $array = array();
        foreach($tables as $table){
            $query = "SELECT * FROM `#__jshopping_products_".$table."` AS prod_table WHERE prod_table.product_id = '".$db->escape($pid)."'";
            $db->setQuery($query);
            $array[] = $db->loadAssocList();
        }

        $i = 0;
        foreach($array as $value2){
            if (count($value2)){
                foreach($value2 as $value3){
                    if ($tables[$i] == 'attr' && ($value3['publish'] ?? 1) < 0){
                        continue;
                    }
                    $value3 = $this->prepareCopyProductRow($tables[$i], $value3, $product->product_id);
                    $db->setQuery($this->copyProductBuildQuery($tables[$i], $value3, $product->product_id));
                    $db->execute();
                }
            }
            $i++;
        }

        //change order in category
        $query = "select * from #__jshopping_products_to_categories where product_id='".$product->product_id."'";
        $db->setQuery($query);
        $list = $db->loadObjectList();

        foreach($list as $val){
            $query = "select max(product_ordering) as k from #__jshopping_products_to_categories where category_id='".$val->category_id."' ";
            $db->setQuery($query);
            $ordering = $db->loadResult() + 1;

            $query = "update #__jshopping_products_to_categories set product_ordering='".$ordering."' where category_id='".$val->category_id."' and product_id='".$product->product_id."' ";
            $db->setQuery($query);
            $db->execute();
        }

        $listExtAttrProdId = $this->getListExtAttributeProductId($product->product_id);
		foreach($listExtAttrProdId as $k=>$v){
			$ext_prod = $this->copyProduct($v->ext_attribute_product_id);
			$query = "update #__jshopping_products_attr set `ext_attribute_product_id`=".(int)$ext_prod->product_id." where product_attr_id=".(int)$v->product_attr_id;
			$db->setQuery($query);
			$db->execute();
		}
        return $product;
    }

    function prepareCopyProductRow($table, $data, $product_id){
        if ($table == 'to_extra_fields') {
            $ef_typetext_ids = JSFactory::getModel('ProductFields')->getListIdByType(2);
            foreach($ef_typetext_ids as $ef_id) {
                if (isset($data['extra_field_'.$ef_id]) && $data['extra_field_'.$ef_id] != 0) {
                    $new_val_id = JSFactory::getModel('ProductFieldValues')->copy($data['extra_field_'.$ef_id]);
                    $data['extra_field_'.$ef_id] = $new_val_id;
                }
            }
        }
        return $data;
    }
	
	function getListExtAttributeProductId($product_id){
		$db = $this->getDatabase();
		$query = "select product_attr_id, ext_attribute_product_id from #__jshopping_products_attr where product_id=".(int)$product_id." and ext_attribute_product_id!=0";
        $db->setQuery($query);
        return $db->loadObjectList();
	}

    function orderProductInCategory($product_id, $category_id, $number, $order){
        $db = $this->getDatabase();
        switch($order){
            case 'up':
                $query = "SELECT a.*
                       FROM `#__jshopping_products_to_categories` AS a
                       WHERE a.product_ordering < '" . $number . "' AND a.category_id = '" . $category_id . "'
                       ORDER BY a.product_ordering DESC
                       LIMIT 1";
                break;
            case 'down':
                $query = "SELECT a.*
                       FROM `#__jshopping_products_to_categories` AS a
                       WHERE a.product_ordering > '" . $number . "' AND a.category_id = '" . $category_id . "'
                       ORDER BY a.product_ordering ASC
                       LIMIT 1";
        }

        $db->setQuery($query);
        $row = $db->loadObject();

        $query1 = "UPDATE `#__jshopping_products_to_categories` AS a
                     SET a.product_ordering = '" . $row->product_ordering . "'
                     WHERE a.product_id = '" . $product_id . "' AND a.category_id = '" . $category_id . "'";
        $query2 = "UPDATE `#__jshopping_products_to_categories` AS a
                     SET a.product_ordering = '" . $number . "'
                     WHERE a.product_id = '" . $row->product_id . "' AND a.category_id = '" . $category_id . "'";
        $db->setQuery($query1);
        $db->execute();
        $db->setQuery($query2);
        $db->execute();
    }

    function saveOrderProductInCategory(array $cid, $order, $category_id){
        $db = $this->getDatabase();
        foreach($cid as $k=>$product_id){
            $query = "UPDATE `#__jshopping_products_to_categories`
                     SET product_ordering = '".intval($order[$k])."'
                     WHERE product_id = '".intval($product_id)."' AND category_id = '".intval($category_id)."'";
            $db->setQuery($query);
            $db->execute();
        }
    }

    protected function loadLablelImageForProductList(&$rows){
        $jshopConfig = JSFactory::getConfig();
        foreach($rows as $key=>$v){
            if ($rows[$key]->label_id){
                $image = Helper::getNameImageLabel($rows[$key]->label_id);
                if ($image){
                    $rows[$key]->_label_image = $jshopConfig->image_labels_live_path."/".$image;
                }
                $rows[$key]->_label_name = Helper::getNameImageLabel($rows[$key]->label_id, 2);
            }
        }
    }

    protected function loadVendorNameForProductList(&$rows){
        $main_vendor = JSFactory::getTable('vendor');
        $main_vendor->loadMain();
        foreach($rows as $k=>$v){
            if ($v->vendor_id){
                $rows[$k]->vendor_name = $v->v_f_name." ".$v->v_l_name;
            }else{
                $rows[$k]->vendor_name = $main_vendor->f_name." ".$main_vendor->l_name;
            }
        }
    }

    public function getAttribsDependentActiveByAttrList($list) {
        $attr = [];
        if (isset($list[0])) {
            foreach($list[0] as $k => $v) {
                if ($v && preg_match('/attr_(\d+)/', $k, $matches)) {
                    $attr[] = $matches[1];
                }
            }
        }
        return $attr;
    }

    public function getAttribsInDependentActiveByAttrList($list) {
        $attr = [];
        foreach($list as $v) {
            if (!in_array($v->attr_id, $attr)) {
                $attr[] = $v->attr_id;
            }
        }
        return $attr;
    }

    public function getAttribsHiddenForCategoryByAttrList($list) {
        $attr = [];
        foreach($list as $sublist) {
            foreach($sublist as $v) {
                if (isset($v->hidden_for_category) && $v->hidden_for_category == 1) {
                    $attr[] = $v->attr_id;
                }
            }
        }
        return $attr;
    }

    public function getAttribsNamesByAttrList($list) {
        $attr = [];
        foreach($list as $sublist) {
            foreach($sublist as $v) {
                $attr[$v->attr_id] = $v->name;
            }
        }
        return $attr;
    }

    public function getProductAttributesActiveByAData($lists){
        $list_attr_active = [];        
        foreach($lists['attribs_dep_active'] as $_attr_id) {
            foreach($lists['attribs'] as $k=>$v) {
                $list_attr_active[$_attr_id][] = $v->{'attr_'.$_attr_id};
            }
            $list_attr_active[$_attr_id] = array_unique($list_attr_active[$_attr_id]);
        }       
        foreach($lists['ind_attribs'] as $v) {
            $list_attr_active[$v->attr_id][] = $v->attr_value_id;
        }
        $res = [];
        foreach($list_attr_active as $aid => $v) {
            $vals = [];
            foreach($v as $vid) {
                $vals[] = ['id' => $vid, 'name' => $lists['attribs_values'][$vid]->name ?? ''];
            }
            $res[$aid] = ['id'=> $aid, 'name' => $lists['attrib_names'][$aid] ?? '', 'vals' => $vals];
        }
        return $res;
    }

}