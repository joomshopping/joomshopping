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
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die;

class ReviewsModel extends BaseadminModel{
    
    protected $nameTable = 'review';

    /**
     * $filters: category_id, product_id, text_search, vendor_id, publish
     * $params: result ('list' (default) or 'count'),
     *   category_id, product_id, text_search, vendor_id - replace the same keys of $filters
     */
    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $category_id = array_key_exists('category_id', $params) ? $params['category_id'] : ($filters['category_id'] ?? null);
        $product_id = array_key_exists('product_id', $params) ? $params['product_id'] : ($filters['product_id'] ?? null);
        $limitstart = $limit['limitstart'] ?? null;
        $limit = $limit['limit'] ?? null;
        $text_search = array_key_exists('text_search', $params) ? $params['text_search'] : ($filters['text_search'] ?? null);
        $result = $params['result'] ?? 'list';
        $vendor_id = array_key_exists('vendor_id', $params) ? $params['vendor_id'] : ($filters['vendor_id'] ?? 0);
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $params);
        $lang = JSFactory::getLang();
        $db = $this->getDatabase();
        $where = "";
        if ($product_id) $where .= " AND pr_rew.product_id='".$db->escape($product_id)."' ";
        if ($vendor_id) $where .= " AND pr.vendor_id='".$db->escape($vendor_id)."' ";
        if (isset($filter['publish'])) {
            $where .= " AND publish=".$db->q($filter['publish']);
        }

        if ($limit > 0) {
            $limit = " LIMIT " . $limitstart . " , " . $limit;
        }
        $where .= ($text_search) ? ( " AND CONCAT_WS('|',pr.`".$lang->get('name')."`,pr.`".$lang->get('short_description')."`,pr.`".$lang->get('description')."`,pr_rew.review, pr_rew.user_name, pr_rew.user_email ) LIKE '%".$db->escape($text_search)."%' " ) : ('');
        $ordering = 'pr_rew.review_id desc';

        if ($order && $orderDir){
            $ordering = $order." ".$orderDir;
        }

        if ($category_id) {
            $query = "select pr.`".$lang->get('name')."` as name,pr_rew.* , DATE_FORMAT(pr_rew.`time`,'%d.%m.%Y %T') as dateadd
            from  #__jshopping_products_reviews as pr_rew
            LEFT JOIN #__jshopping_products  as pr USING (product_id)
            LEFT JOIN `#__jshopping_products_to_categories` AS pr_cat USING (product_id)
            WHERE pr_cat.category_id = '" . $db->escape($category_id) . "' ".$where." ORDER BY ". $ordering ." ". $limit;
        }else {
            $query = "select pr.`".$lang->get('name')."` as name,pr_rew.*, DATE_FORMAT(pr_rew.`time`,'%d.%m.%Y %T') as dateadd
            from  #__jshopping_products_reviews as pr_rew
            LEFT JOIN #__jshopping_products  as pr USING (product_id)
            WHERE 1 ".$where." ORDER BY ". $ordering ." ". $limit;
        }
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllReviews'));
        $db->setQuery($query);
        if ($result=="list"){
            return $db->loadObjectList();
        }else{
            $db->execute();
            return $db->getNumRows();
        }
    }

    public function getCountItems(array $filters = [], array $params = []){
        $params['result'] = 'count';
        return $this->getListItems($filters, [], [], $params);
    }

    /**
     * @deprecated use getListItems() / getCountItems()
     */
    function getAllReviews($category_id = null, $product_id = null, $limitstart = null, $limit = null, $text_search = null, $result = "list", $vendor_id = 0, $order = null, $orderDir = null, $filter = []){
        $params = [
            'category_id' => $category_id,
            'product_id' => $product_id,
            'text_search' => $text_search,
            'result' => $result,
            'vendor_id' => $vendor_id,
        ];
        return $this->getListItems((array)$filter, ['order' => $order, 'dir' => $orderDir], ['limitstart' => $limitstart, 'limit' => $limit], $params);
    }

    function getReview($id){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = "select pr_rew.*, pr.`".$lang->get('name')."` as name from #__jshopping_products_reviews as pr_rew LEFT JOIN #__jshopping_products  as pr USING (product_id)  where pr_rew.review_id = ".intval($id);
        $db->setQuery($query);
        return $db->loadObject();
    }

    function getProdNameById($id){
        $db = $this->getDatabase();
        $lang = JSFactory::getLang();
        $query = "select pr.`".$lang->get('name')."` as name from #__jshopping_products  as pr where pr.product_id =".intval($id);
        $db->setQuery($query);
        return $db->loadResult();
    }

    function deleteReview($id){
        $db = $this->getDatabase();
        $query = "delete from #__jshopping_products_reviews where review_id =".intval($id);
        $db->setQuery($query);
        return $db->execute();
    }

    public function save(array $post){
        $review = JSFactory::getTable('review');
        if (intval($post['review_id']) == 0) {
            $post['time'] = Helper::getJsDate();
        }
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeSaveReview', array(&$post));
        if (!$post['product_id']) {
            $this->setError(Text::_('JSHOP_ERROR_DATA'));
            return 0;
        }
        if (!isset($post['publish'])) {
            $post['publish'] = 0;
        } else {
            $post['publish'] = 1;
        }

        $review->bind($post);
        if (!$review->store()){
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE'));
            return 0;
        }
        $product = JSFactory::getTable('product');
        $product->load($review->product_id);
        $product->loadAverageRating();
        $product->loadReviewsCount();
        $product->store();
        $dispatcher->triggerEvent('onAfterSaveReview', array(&$review));
        return $review;
    }

    public function deleteList(array $cid, $msg = 1){
        $model = JSFactory::getModel("reviews");
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveReview', array(&$cid));
        foreach($cid as $value) {
            $review = JSFactory::getTable('review');
            $review->load($value);
            $model->deleteReview($value);
            $product = JSFactory::getTable('product');
            $product->load($review->product_id);
            $product->loadAverageRating();
            $product->loadReviewsCount();
            $product->store();
            unset($product);
            unset($review);
        }
        $dispatcher->triggerEvent('onAfterRemoveReview', array(&$cid));
    }
    
    public function publish(array $cid, $flag){
        $db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishReview', array(&$cid, &$flag));
        foreach($cid as $value){
            $query = "UPDATE `#__jshopping_products_reviews` SET `publish` = '".$db->escape($flag)."' "
                . "WHERE `review_id` = '".$db->escape($value)."'";
            $db->setQuery($query);
            $db->execute();

            $review = JSFactory::getTable('review');
            $review->load($value);
            $product = JSFactory::getTable('product');
            $product->load($review->product_id);
            $product->loadAverageRating();
            $product->loadReviewsCount();
            $product->store();
            unset($product);
            unset($review);
        }
        $dispatcher->triggerEvent('onAfterPublishReview', array(&$cid, &$flag));
    }

}