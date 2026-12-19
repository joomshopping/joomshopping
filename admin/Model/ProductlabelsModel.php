<?php
/**
* @version      5.11.2 10.12.2026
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
use Joomla\Component\Jshopping\Site\Lib\UploadFile;
defined('_JEXEC') or die();

class ProductlabelsModel extends BaseadminModel{
    
    protected $nameTable = 'productlabel';
    protected $softDelete = ['table' => '#__jshopping_product_labels', 'key' => 'id', 'field' => 'publish'];

    /**
     * $filters['publish'] - publish value (1, 0, -1 trash), not set - all except the trash
     * $filters['active_id'] - id (or array of ids) always listed, e.g. the current value of a select
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $limit, $params);
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $ordering = "name";
        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }
        $where = '';
        if (isset($filter['text_search'])) {
            $where .= " AND (`".$lang->get("name")."` LIKE ".$db->q('%'.$filter['text_search'].'%').")";
        }
        if (isset($filter['publish'])) {
            $where_publish = "publish=".(int)$filter['publish'];
        } else {
            $where_publish = "publish>=0";
        }
        $active_id = array_filter(array_map('intval', (array)($filter['active_id'] ?? [])));
        if (count($active_id)) {
            $where_publish = "(".$where_publish." OR id IN (".implode(',', $active_id)."))";
        }
        $where .= " AND ".$where_publish;
        $query = "SELECT id, image, `".$lang->get("name")."` as name, publish 
        FROM `#__jshopping_product_labels`
        WHERE 1 ".$where." 
        ORDER BY ".$ordering;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getList'));
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getCountItems(array $filters = [], array $params = []){
        return count($this->getListItems($filters));
    }

    /**
     * @deprecated use getListItems()
     */
    function getList($order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir]);
    }
    
    function save(array $post, $image = null){
        $jshopConfig = JSFactory::getConfig();
		$productLabel = JSFactory::getTable('productLabel');
		$lang = JSFactory::getLang();
        $post['name'] = $post[$lang->get("name")];
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveProductLabel', array(&$post));
        if ($image){
            $upload = new UploadFile($image);            
            $upload->setAllowFile($jshopConfig->allow_image_upload);
            $upload->setCheckImage($jshopConfig->image_upload_check_content);
            $upload->setDir($jshopConfig->image_labels_path);
            $upload->setFileNameMd5(0);
            $upload->setFilterName(1);
            if ($upload->upload()){
                if ($post['old_image']){
                    @unlink($jshopConfig->image_labels_path."/".Helper::getSafeFileName($post['old_image']));
                }
                $post['image'] = $upload->getName();
                @chmod($jshopConfig->image_labels_path."/".$post['image'], $jshopConfig->upload_file_chmod);
            }else{
                if ($upload->getError() != 4){
                    JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING_IMAGE'));
                    Helper::saveToLog("error.log", "Label - Error upload image. code: ".$upload->getError());
                }
            }
        }
		$productLabel->bind($post);
		if (!$productLabel->store()){
			$this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$productLabel->getError());
			return 0;
		}        
        $dispatcher->triggerEvent('onAfterSaveProductLabel', array(&$productLabel));        
        return $productLabel;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
        $jshopConfig = JSFactory::getConfig();
        $res = array();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveProductLabel', array(&$cid));
		foreach($cid as $id){
            $table = $this->getDefaultTable();
            $table->load($id);
            if ($table->image){
                @unlink($jshopConfig->image_labels_path."/".Helper::getSafeFileName($table->image));
            }
            $table->delete();			
            if ($msg){
                $app->enqueueMessage(Text::_('JSHOP_ITEM_DELETED'), 'message');
            }
            $res[$id] = true;
		}
        $dispatcher->triggerEvent('onAfterRemoveProductLabel', array(&$cid));
        return $res;
    }
    
}