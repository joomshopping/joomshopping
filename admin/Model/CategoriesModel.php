<?php
/**
* @version      5.11.2 12.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Model;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Lib\TreeObjectList;
use Joomla\Component\Jshopping\Site\Lib\UploadFile;
use Joomla\Component\Jshopping\Site\Lib\ImageLib;
use Joomla\Component\Jshopping\Site\Helper\File;

defined('_JEXEC') or die();

class CategoriesModel extends BaseadminModel{
    
    protected $nameTable = 'category';
    protected $tableFieldPublish = 'category_publish';
    protected $softDelete = ['table' => '#__jshopping_categories', 'key' => 'category_id', 'field' => 'category_publish'];
    
    public function getAllList($display=0, $order = null, $orderDir = null, $limit = 0, $limitstart = 0){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $orderby = '`'.$this->_resolveOrderField($order).'`';
        if (isset($orderDir)) {
            $orderby .= " ".$orderDir;
        }
        $query = "SELECT `".$lang->get('name')."` as name, category_id FROM `#__jshopping_categories` ORDER BY ".$orderby;
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query, $limitstart, $limit);
        $list = $db->loadObjectList();
        if ($display==1){
            $rows = [];
            foreach($list as $v){
                $rows[$v->category_id] = $v->name;
            }
            unset($list);
            $list = $rows;
        }
        return $list;
    }

    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []) {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $tablename = '#__jshopping_categories';

        $order = $this->_resolveOrderField($orderBy['order'] ?? null);
        $orderDir = strtolower($orderBy['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

        $fields = [
            'category_id',
            'category_parent_id',
            'ordering',
            '`'.$lang->get('name').'` as name',
            '`'.$lang->get('short_description').'` as short_description',
            '`'.$lang->get('description').'` as description',
            'category_publish',
            'category_image',
        ];
        if (!empty($params['load_has_subcat'])) {
            $fields[] = '(SELECT COUNT(*) FROM '.$db->qn($tablename).' AS sub WHERE sub.category_parent_id = '.$db->qn($tablename).'.category_id) AS has_subcat';
        }

        $query = $db->getQuery(true);
        $query->select($fields);
        $query->from($db->qn($tablename));
        $this->_applyFilters($query, $filters);
        $query->order($db->qn($order)." ".$orderDir);

        $db->setQuery($query, $limit['limitstart'] ?? 0, $limit['limit'] ?? 0);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []) {
        $db = $this->getDatabase();
        $tablename = '#__jshopping_categories';
        $query = $db->getQuery(true);
        $query->select('count(*)');
        $query->from($db->qn($tablename));
        $this->_applyFilters($query, $filters);
        $db->setQuery($query);
        return $db->loadResult();
    }

    protected function _applyFilters($query, array $filters) {
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        if (!empty($filters['text_search'])) {
            $search = $db->quote('%'.$db->escape($filters['text_search']).'%');
            $query->where('(`'.$lang->get('name').'` LIKE '.$search
                .' OR `'.$lang->get('short_description').'` LIKE '.$search
                .' OR `'.$lang->get('description').'` LIKE '.$search.')');
        }
        if (isset($filters['publish']) && $filters['publish'] !== '') {
            $query->where('category_publish = '.(int)$filters['publish']);
        } else {
            $query->where('category_publish >= 0');
        }
        if (isset($filters['category_parent_id']) && $filters['category_parent_id'] !== '') {
            $query->where('category_parent_id = '.(int)$filters['category_parent_id']);
        }
    }

    function getSubCategories($parentId, $order = 'id', $ordering = 'asc') {
        $db = $this->getDatabase();        
        $lang = JSFactory::getLang();
        $orderby = '`'.$this->_resolveOrderField($order).'`';
        $query = "SELECT `".$lang->get('name')."` as name,`".$lang->get('short_description')."` as short_description, category_id, category_publish, ordering, category_image FROM `#__jshopping_categories`
                   WHERE category_parent_id = '".$db->escape($parentId)."'
                   ORDER BY ".$orderby." ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);        
        return $db->loadObjectList();
    }
    
    function getAllCatCountSubCat() {
        $db = $this->getDatabase();        
        $query = "SELECT C.category_id, count(C.category_id) as k FROM `#__jshopping_categories` as C
                   inner join  `#__jshopping_categories` as SC on C.category_id=SC.category_parent_id
                   group by C.category_id";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        $list = $db->loadObjectList();
        $rows = array();
        foreach($list as $row){
            $rows[$row->category_id] = $row->k;
        }        
        return $rows;
    }
    
    function getAllCatCountProducts(){
        $db = $this->getDatabase();    
        $query = "SELECT category_id, count(product_id) as k FROM `#__jshopping_products_to_categories` group by category_id";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        $list = $db->loadObjectList();
        $rows = array();
        foreach($list as $row){
            $rows[$row->category_id] = $row->k;
        }        
        return $rows;
    }
    
    function deleteCategory($category_id){
        $db = $this->getDatabase();
        $query = "DELETE FROM `#__jshopping_categories` WHERE `category_id` = '" . $db->escape($category_id) . "'";
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
        $db->execute();
    }
    
    function getTreeAllCategories($filter = array(), $order = null, $orderDir = null) {
        $db = $this->getDatabase();
        $user = Factory::getUser();
        $lang = JSFactory::getLang();

        $query_where = '';
        if (isset($filter['publish'])) {
            $query_where .= " AND  category_publish=".$db->q($filter['publish']);
        } else {
            $query_where .= " AND  category_publish>=0";
        }
        $query = "SELECT ordering, category_id, category_parent_id, `".$lang->get('name')."` as name, `".$lang->get('short_description')."` as short_description, `".$lang->get('description')."` as description, category_publish, category_image FROM `#__jshopping_categories`
                  WHERE 1 ".$query_where."
                  ORDER BY category_parent_id, ". $this->_allCategoriesOrder($order, $orderDir);
        extract(Helper::js_add_trigger(get_defined_vars(), "before"));
        $db->setQuery($query);
		$list = $db->loadObjectList();

		foreach($list as $key=>$category){
			$category->isPrev = 0; 
			$category->isNext = 0;
			if (isset($list[$key-1]) && $category->category_parent_id == $list[$key-1]->category_parent_id){
				$category->isPrev = 1;
			}
			if (isset($list[$key+1]) && $category->category_parent_id == $list[$key+1]->category_parent_id){
				$category->isNext = 1;
			}
		}

		$tree = new TreeObjectList($list, array(
			'parent' => 'category_parent_id',
			'id' => 'category_id',
			'is_select' => 0
		));
		$categories = $tree->getList();
        $listParents = [];
        foreach($categories as $v){
            $listParents[$v->category_id] = $v->category_parent_id;
        }
        foreach($categories as $key => $category){
            $category->parentsStr = '';
            $category_parent_id = $category->category_parent_id;
            $i = 0;
            while ($category_parent_id && $i < 1000){
                $category->parentsStr .= ' '.$category_parent_id;
                $category_parent_id = $listParents[$category_parent_id];
                $i++;
            }
            if ($category->category_parent_id){
                $category->parentsStr .= ' 0';
            }
            $category->parentsStr = trim($category->parentsStr);
        }

        if (count($categories)){
			if (isset($filter['text_search']) && !empty($filter['text_search'])){
                $originalCategories = $categories;
                $filter['text_search'] = strtolower($filter['text_search']);

                foreach($categories as $key => $category){
                    if (strpos(strtolower($category->name), $filter['text_search']) === false && 
						strpos(strtolower($category->short_description), $filter['text_search']) === false && 
						strpos(strtolower($category->description), $filter['text_search']) === false){
                        unset($categories[$key]);
                    }
                }

                if (count($categories)){
                    foreach($categories as $key => $category){
                        $categories[$key]->name = "<span class = 'jshop_green'>".$categories[$key]->name."</span>"; 
                        $category_parent_id = $category->category_parent_id;
                        $i = 0;
                        while ($category_parent_id && $i < 1000) {
                            foreach ($originalCategories as $originalKey => $originalCategory){
                                if ($originalCategory->category_id == $category_parent_id){
                                    $categories[$originalKey] = $originalCategory;
                                    $category_parent_id = $originalCategory->category_parent_id;
                                    break;
                                }
                            }
                            $i++;
                        }
                    }
                    
                    ksort($categories);
                }
            }
		
            foreach($categories as $key=>$category){
                $category->space = ''; 
                for ($i = 0; $i < $category->level; $i++){
                    $category->space .= '<span class = "gi">|—</span>';
                }
            }
        }

        return $categories;
    }
   
    protected function _resolveOrderField(?string $order): string {
        $lang = JSFactory::getLang();
        $map = [
            'id'          => 'category_id',
            'name'        => $lang->get('name'),
            'description' => $lang->get('description'),
            'ordering'    => 'ordering',
        ];
        return $map[$order ?? ''] ?? 'ordering';
    }

    function _allCategoriesOrder($order = null, $orderDir = null){
        $lang = JSFactory::getLang();
        if ($order && $orderDir){
            $fields = array("name" => "`".$lang->get('name')."`", "id" => "`category_id`", "description" => "`".$lang->get('description')."`", "ordering" => "`ordering`");
            if (strtolower($orderDir) != "asc") $orderDir = "desc";
            if (!$fields[$order]) return "`ordering` ".$orderDir;
            extract(Helper::js_add_trigger(get_defined_vars(), "before"));
            return $fields[$order]." ".$orderDir;
        }else{
            return "`ordering` asc";
        }
    }

    function uploadImage($post, $image = null){
        $jshopConfig = JSFactory::getConfig();
        if (is_null($image)){
            $image = $_FILES['category_image'];
        }
        $upload = new UploadFile($image);
        $upload->setAllowFile($jshopConfig->allow_image_upload);
        $upload->setCheckImage($jshopConfig->image_upload_check_content);
        $upload->setDir($jshopConfig->image_category_path);
		if (isset($post["image_name"]) && $post["image_name"] != '') {
            $upload->setNameWithoutExt($post["image_name"]);
        }
        $upload->setFileNameMd5(0);
        $upload->setFilterName(1);
        if ($upload->upload()){
            $name = $upload->getName();
            Factory::getApplication()->triggerEvent('onAfterUploadCategoryImage', array(&$post, &$name));
            $dir = $jshopConfig->image_category_path;
            if ($post['old_image'] && $name!=$post['old_image']){
                File::deleteImageWithFull($dir, $post['old_image']);
            }
            @chmod($dir."/".$name, $jshopConfig->upload_file_chmod);

            $path_thumb = $dir."/".$name;
            $path_full = $path_thumb;
            if ($jshopConfig->image_category_save_full){
                if (copy($path_thumb, $dir."/full_".$name)){
                    $path_full = $dir."/full_".$name;
                    @chmod($path_full, $jshopConfig->upload_file_chmod);
                }else{
                    Helper::saveToLog("error.log", "SaveCategory - Error copy full image");
                }
            }else{
                @unlink($dir."/full_".$name);
            }

            if ($post['size_im_category'] < 3){
                if($post['size_im_category'] == 1){
                    $category_width_image = $jshopConfig->image_category_width;
                    $category_height_image = $jshopConfig->image_category_height;
                }else{
                    $category_width_image = $post['category_width_image'];
                    $category_height_image = $post['category_height_image'];
                }

                if ($category_width_image || $category_height_image){
                    if (!ImageLib::resizeImageMagic($path_full, $category_width_image, $category_height_image, $jshopConfig->image_cut, $jshopConfig->image_fill, $path_thumb, $jshopConfig->image_quality, $jshopConfig->image_fill_color, $jshopConfig->image_interlace)) {
                        JSError::raiseWarning("",Text::_('JSHOP_ERROR_CREATE_THUMBAIL'));
                        Helper::saveToLog("error.log", "SaveCategory - Error create thumbail");
                    }
                }
                @chmod($jshopConfig->image_category_path."/".$name, $jshopConfig->upload_file_chmod);
            }
            $category_image = $name;
            Factory::getApplication()->triggerEvent('onAfterSaveCategoryImage', array(&$post, &$category_image, &$path_full, &$path_thumb));
        }else{
            $category_image = '';
            if ($upload->getError() != 4){
                Factory::getApplication()->enqueueMessage(Text::_('JSHOP_ERROR_UPLOADING_IMAGE'), 'notice');
                Helper::saveToLog("error.log", "SaveCategory - Error upload image. code: ".$upload->getError());
            }
        }
        return $category_image;
    }
    
    public function getPrepareDataSave($input){
        $jshopConfig = JSFactory::getConfig();
        $_lang = JSFactory::getModel("languages");
        $languages = $_lang->getListItems(['publish' => 1]);
        $_alias = JSFactory::getModel("alias");
        $post = $input->post->getArray();
        foreach($languages as $lang){
            $post['name_'.$lang->language] = trim($post['name_'.$lang->language]);
            if ($jshopConfig->create_alias_product_category_auto && $post['alias_'.$lang->language]==""){
                $post['alias_'.$lang->language] = $post['name_'.$lang->language];
            }
            //$post['alias_'.$lang->language] = \JApplication::stringURLSafe($post['alias_'.$lang->language]);
            $post['alias_'.$lang->language] = ApplicationHelper::stringURLSafe($post['alias_'.$lang->language]);
            if ($post['alias_'.$lang->language]!="" && !$_alias->checkExistAlias1Group($post['alias_'.$lang->language], $lang->language, $post['category_id'], 0)){
                $post['alias_'.$lang->language] = "";
                JSError::raiseWarning("",Text::_('JSHOP_ERROR_ALIAS_ALREADY_EXIST'));
            }
            $post['description_'.$lang->language] = $input->get('description'.$lang->id, '', 'RAW');
            $post['short_description_'.$lang->language] = $input->get('short_description_'.$lang->language, '', 'RAW');
            if ($jshopConfig->meta_data_save_as_raw) {
                $post['meta_title_'.$lang->language] = $input->get('meta_title_'.$lang->language, '', 'RAW');
                $post['meta_description_'.$lang->language] = $input->get('meta_description_'.$lang->language, '', 'RAW');
                $post['meta_keyword_'.$lang->language] = $input->get('meta_keyword_'.$lang->language, '', 'RAW');
            }
        }
        return $post;
    }
    
    public function save(array $post, $image = null){
        $jshopConfig = JSFactory::getConfig();
        $category = JSFactory::getTable("category");
        $category_id = (int)($post["category_id"] ?? 0);
        $old_ordering = null;
        $old_parent_id = null;
        if ($category_id){
            $category->load($category_id);
            $old_ordering = (int)$category->ordering;
            $old_parent_id = (int)$category->category_parent_id;
        } else {
            $post['category_add_date'] = Helper::getJsDate();
        }
        if (isset($post['category_parent_id']) && $category_id && $post['category_parent_id']==$category_id){
            $post['category_parent_id'] = 0;
        }
        $fieldsint = ['products_page', 'products_row'];
		foreach($fieldsint as $v) {
			if (isset($post[$v]) && $post[$v] == '') {
				$post[$v] = 0;
			}
		}
        
        Factory::getApplication()->triggerEvent('onBeforeSaveCategory', array(&$post));

        $category->bind($post);
        if ($image){
            $upload_image = $this->uploadImage($post, $image);
            if ($upload_image!=''){
                $category->category_image = $upload_image;
            }
        }
        if ((!isset($upload_image) || !$upload_image) && $category->category_image && !empty($post['image_name'])) {
            $old_category_image = $category->category_image;
            $category->category_image = File::rename(
                $jshopConfig->image_category_path,
                $category->category_image,
                $post['image_name']
            );
            if ($category->category_image){
                File::renameFull($jshopConfig->image_category_path, $old_category_image, $category->category_image);
            }
        }
        $parent_changed = $category_id && (int)$category->category_parent_id != $old_parent_id;
        if (isset($post['ordering'])){
            // the passed ordering is "after the item with this ordering"; the own ordering keeps the position
            if (!$category_id || $parent_changed || (int)$category->ordering != $old_ordering){
                $this->_reorderCategory($category);
            }
        } elseif (!$category_id || $parent_changed){
            $category->ordering = $this->getNextOrdering((int)$category->category_parent_id);
        }

        Factory::getApplication()->triggerEvent('onBeforeStoreCategory', array(&$post, &$category));
        if (!$category->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')." ".$category->getError());
            return 0;
        }
        
        Factory::getApplication()->triggerEvent('onAfterSaveCategory', array(&$category, &$post));
        return $category;
    }
    
    function _reorderCategory(&$category) {
        $db = $this->getDatabase();
        $query = "UPDATE `#__jshopping_categories` SET `ordering` = ordering + 1
                    WHERE `category_parent_id` = " . (int)$category->category_parent_id . " AND `ordering` > " . (int)$category->ordering;
        $db->setQuery($query);
        $db->execute();
        $category->ordering++;
    }

    // ordering after the last category of the parent
    public function getNextOrdering($parent_id){
        return JSFactory::getTable('category')->getNextOrder('`category_parent_id` = '.(int)$parent_id);
    }
    
    function _getAllCategoriesLevel($parentId, $currentOrdering = 0){
        $rows = $this->getSubCategories($parentId, "ordering");
        $first[] = HTMLHelper::_('select.option', '0',Text::_('JSHOP_ORDERING_FIRST'),'ordering','name');
        $rows = array_merge($first, $rows);
        $currentOrdering = (!$currentOrdering) ? ($rows[count($rows) - 1]->ordering) : ($currentOrdering);
        return (HTMLHelper::_('select.genericlist', $rows,'ordering','class="inputbox form-select"','ordering','name', $currentOrdering));
    }

    // subcategories go to the trash together with the category
    public function trashList(array $cid, $msg = 1){
        parent::trashList($this->addSubCategoryIds($cid), $msg);
    }

    // restores the subcategories and the trashed parents too, so the tree stays complete
    public function restoreList(array $cid, $msg = 1){
        $cid = $this->addSubCategoryIds($this->getTrashedIds($cid));
        $db = $this->getDatabase();
        $parents = $db->setQuery("SELECT category_id, category_parent_id FROM `#__jshopping_categories`")->loadAssocList('category_id', 'category_parent_id');
        foreach($cid as $id){
            $parent_id = (int)($parents[$id] ?? 0);
            $i = 0;
            while ($parent_id && $i < 1000){
                $cid[] = $parent_id;
                $parent_id = (int)($parents[$parent_id] ?? 0);
                $i++;
            }
        }
        parent::restoreList(array_values(array_unique($cid)), $msg);
    }

    protected function addSubCategoryIds(array $cid){
        $cid = array_map('intval', $cid);
        $db = $this->getDatabase();
        $list = $db->setQuery("SELECT category_id, category_parent_id FROM `#__jshopping_categories`")->loadObjectList();
        $children = [];
        foreach($list as $v){
            $children[(int)$v->category_parent_id][] = (int)$v->category_id;
        }
        $res = [];
        $stack = $cid;
        while (count($stack)){
            $id = array_pop($stack);
            if (in_array($id, $res)){
                continue;
            }
            $res[] = $id;
            foreach($children[$id] ?? [] as $child){
                $stack[] = $child;
            }
        }
        return $res;
    }

    public function deleteList(array $cid, $msg = 1){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();
        
        Factory::getApplication()->triggerEvent('onBeforeRemoveCategory', array(&$cid));
        $allCatCountProducts = $this->getAllCatCountProducts();
        foreach($cid as $value){
            $category = JSFactory::getTable("category");
            $category->load($value);
            $name_category = $category->getName();
            $childs = $category->getChildCategories();
            if ((isset($allCatCountProducts[$value]) && $allCatCountProducts[$value]) || count($childs)){
                if ($msg){
                    $app->enqueueMessage(sprintf(Text::_('JSHOP_CATEGORY_NO_DELETED'), $name_category), 'error');
                }
                continue;
            }
            $this->deleteCategory($value);
            File::deleteImageWithFull($jshopConfig->image_category_path, $category->category_image);
            if ($msg){
                $app->enqueueMessage(sprintf(Text::_('JSHOP_CATEGORY_DELETED'), $name_category), 'message');
            }
        }
        Factory::getApplication()->triggerEvent('onAfterRemoveCategory', array(&$cid));
    }
    
    public function publish(array $cid, $flag){
        
        Factory::getApplication()->triggerEvent('onBeforePublishCategory', array(&$cid, &$flag));
        parent::publish($cid, $flag);
        Factory::getApplication()->triggerEvent('onAfterPublishCategory', array(&$cid, &$flag));
    }
    
    public function order($id, $move,  $where = ''){
        $table = JSFactory::getTable('category');
        $table->load($id);
        $table->move($move, 'category_parent_id="'.$table->category_parent_id.'"');
    }

    public function deleteFoto($id){
        $jshopConfig = JSFactory::getConfig();
        $category = JSFactory::getTable("category", "jshop");
        $category->load($id);
        File::deleteImageWithFull($jshopConfig->image_category_path, $category->category_image);
        $category->category_image = "";
        $category->store();
    }

    public function getParentsCatsName($catid) {
        $category = JSFactory::getTable("Category");
        $category->load($catid);
        $ids = $category->getTreeParentCategories(0, 0);
        if (empty($ids)) {
            return [];
        }
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $nameField = '`' . $lang->get('name') . '`';
        $result = [];
        foreach ($ids as $id) {
            $query = $db->getQuery(true);
            $query->select(['category_id as id', $nameField . ' as name']);
            $query->from($db->qn('#__jshopping_categories'));
            $query->where('category_id = ' . (int)$id);
            $db->setQuery($query);
            $row = $db->loadObject();
            if ($row) {
                $result[$row->id] = $row->name;
            }
        }
        return $result;
    }
    
}