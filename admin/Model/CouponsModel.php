<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/

namespace Joomla\Component\Jshopping\Administrator\Model; defined('_JEXEC') or die();
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;

class CouponsModel extends BaseadminModel{
    
    protected $nameTable = 'coupon';
    protected $tableFieldPublish = 'coupon_publish';
    protected $softDelete = ['table' => '#__jshopping_coupons', 'key' => 'coupon_id', 'field' => 'coupon_publish'];

    public function getListItems(array $filters = [], array $orderBy = [], array $limit = [], array $params = []){
        $limitstart = $limit['limitstart'] ?? 0;
        $limit = $limit['limit'] ?? 0;
        $order = $orderBy['order'] ?? null;
        $orderDir = $orderBy['dir'] ?? null;
        $filter = $filters;
        unset($filters, $orderBy, $params);
        $db = $this->getDatabase();
        $queryorder = 'ORDER BY C.used, C.coupon_id desc';
        if ($order && $orderDir){
            $queryorder = "ORDER BY ".$order." ".$orderDir;
        }
        $where = "";
        if (isset($filter['text_search'])) {
            $search = $db->escape($filter['text_search']);
            $where .= " and (C.coupon_code like '%".$search."%' or U.u_name like '%".$search."%' or U.f_name like '%".$search."%' or U.l_name like '%".$search."%' or U.email like '%".$search."%' ) ";
        }
        if (isset($filter['publish'])) {
            $where .= ' AND coupon_publish='.$db->q($filter['publish']);
        } else {
            $where .= ' AND coupon_publish>=0';
        }
        if (isset($filter['used'])) {
            if ($filter['used']) {
                $where .= ' AND C.used > 0 ';
            } else {
                $where .= ' AND C.used=0 ';
            }
        }
        $query = "SELECT C.*, U.f_name, U.l_name  FROM `#__jshopping_coupons` as C "
                . "left join #__jshopping_users as U on C.for_user_id=U.user_id "
                ."WHERE 1 ".$where
                ." ".$queryorder;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getAllCoupons'));
        $db->setQuery($query, $limitstart, $limit);
        $list = $db->loadObjectList();
        $date = date('Y-m-d');
        foreach($list as $k=>$row) {
            $finished = 0;
            if ($row->used) $finished = 1;
            if ($row->coupon_expire_date < $date && !Helper::datenull($row->coupon_expire_date)) $finished = 1;
            $list[$k]->_finished = $finished;
        }
        return $list;
    }

    public function getCountItems(array $filters = [], array $params = []){
        $filter = $filters;
        unset($filters, $params);
        $db = $this->getDatabase();
        $where = "";
        if (isset($filter['text_search'])) {
            $search = $db->escape($filter['text_search']);
            $where .= " and (C.coupon_code like '%".$search."%' or U.u_name like '%".$search."%' or U.f_name like '%".$search."%' or U.l_name like '%".$search."%' or U.email like '%".$search."%' ) ";
        }
        if (isset($filter['publish'])) {
            $where .= ' AND coupon_publish='.$db->q($filter['publish']);
        } else {
            $where .= ' AND coupon_publish>=0';
        }
        if (isset($filter['used'])) {
            if ($filter['used']) {
                $where .= ' AND C.used > 0 ';
            } else {
                $where .= ' AND C.used=0 ';
            }
        }
        $query = "SELECT count(C.coupon_id) FROM `#__jshopping_coupons` as C "
                . "left join #__jshopping_users as U on C.for_user_id=U.user_id "
                . "WHERE 1 ".$where;
        extract(Helper::js_add_trigger(get_defined_vars(), "before", 'getCountCoupons'));
        $db->setQuery($query);
        return $db->loadResult();
    }

    /**
     * @deprecated use getListItems()
     */
    function getAllCoupons($limitstart, $limit, $order = null, $orderDir = null, $filter = []){
        return $this->getListItems($filter, ['order' => $order, 'dir' => $orderDir], ['limitstart' => $limitstart, 'limit' => $limit]);
    }

    /**
     * @deprecated use getCountItems()
     */
    function getCountCoupons($filter = []){
        return $this->getCountItems($filter);
    }
    
    public function getPrepareDataSave($input){
        $post = $input->post->getArray();
        $post['coupon_code'] = $input->getVar("coupon_code");
        if (isset($post['coupon_publish'])){
            $post['coupon_publish'] = $input->getInt("coupon_publish");
        }
        $post['finished_after_used'] = $input->getInt("finished_after_used", 0);
        $post['coupon_value'] = Helper::saveAsPrice($post['coupon_value']);
        return $post;
    }
    
    public function save(array $post){
        $coupon = JSFactory::getTable('coupon');        
        $dispatcher = Factory::getApplication();        
        $dispatcher->triggerEvent('onBeforeSaveCoupon', array(&$post));
        if (!$post['coupon_code']){
            $this->setError(Text::_('JSHOP_ERROR_COUPON_CODE'));
            return 0;
        }
        if ($post['coupon_value']<0 || ($post['coupon_value']>100 && $post['coupon_type']==0)){
            $this->setError(Text::_('JSHOP_ERROR_COUPON_VALUE'));
            return 0;
        }
        if (isset($post['coupon_start_date']) && $post['coupon_start_date'] == ''){
            $post['coupon_start_date'] = '0000-00-00';
        }
        if (isset($post['coupon_expire_date']) && $post['coupon_expire_date'] == ''){
            $post['coupon_expire_date'] = '0000-00-00';
        }
        $coupon->bind($post);
        if ($coupon->getExistCode()){
            $this->setError(Text::_('JSHOP_ERROR_COUPON_EXIST'));
            return 0;
        }
        if (!$coupon->store()) {
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE')." ".$coupon->getError());
            return 0;
        }
        $dispatcher->triggerEvent('onAfterSaveCoupon', array(&$coupon));
        return $coupon;
    }
    
    public function deleteList(array $cid, $msg = 1){
        $db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveCoupon', array(&$cid));
        foreach($cid as $id){
            $query = "DELETE FROM `#__jshopping_coupons` WHERE `coupon_id` = ".(int)$id;
            $db->setQuery($query);
            $db->execute();
        }
        if ($msg){
            $app = Factory::getApplication();
            $app->enqueueMessage(Text::_('JSHOP_COUPON_DELETED'), 'message');
        }
        $dispatcher->triggerEvent('onAfterRemoveCoupon', array(&$cid));
    }
    
    public function publish(array $cid, $flag){
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforePublishCoupon', array(&$cid, &$flag));
        parent::publish($cid, $flag);
        $dispatcher->triggerEvent('onAfterPublishCoupon', array(&$cid, &$flag));
    }

}