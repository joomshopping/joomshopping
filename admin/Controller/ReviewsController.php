<?php
/**
* @version      5.11.0 23.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Administrator\Controller;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\Component\Jshopping\Site\Helper\SelectOptions;
defined('_JEXEC') or die;

class ReviewsController extends BaseadminController{
    protected $checkToken = array('save' => 1, 'remove' => 1);

    function init(){
        HelperAdmin::checkAccessController("reviews");
        HelperAdmin::addSubmenu("other");
    }

    public function getUrlEditItem($id = 0){
        return "index.php?option=com_jshopping&controller=".$this->getNameController()."&task=edit&cid[]=".$id;
    }
    
    function display($cachable = false, $urlparams = false){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();
        $id_vendor_cuser = HelperAdmin::getIdVendorForCUser();
        $reviews_model = JSFactory::getModel("reviews");
        $context = "jshoping.list.admin.reviews";
        $limit = $app->getUserStateFromRequest( $context.'limit', 'limit', $app->getCfg('list_limit'), 'int' );
        $limitstart = $app->getUserStateFromRequest( $context.'limitstart', 'limitstart', 0, 'int' );
        $filter_order = $app->getUserStateFromRequest($context.'filter_order', 'filter_order', "pr_rew.review_id", 'cmd');
        $filter_order_Dir = $app->getUserStateFromRequest($context.'filter_order_Dir', 'filter_order_Dir', "desc", 'cmd');
        $ifilter = $app->getUserStateFromRequest($context.'filter', 'filter', [], 'array');
        $filter = [];        
        $text_search = $filter['text_search'] = $ifilter['text_search'] ?? '';
        if ($ifilter['publish'] ?? 0) {
            $filter['publish'] = $ifilter['publish'] % 2;
        }
        $category_id = $ifilter['category_id'] ?? 0;

        if ($category_id){
            $product_id = $app->getUserStateFromRequest($context.'product_id', 'product_id', 0, 'int' );
        } else {
            $product_id = null;
        }

        $products_select = "";

        if ($category_id){
            $prod_filter = array("category_id"=>$category_id);
            if ($id_vendor_cuser){
                $prod_filter['vendor_id'] = $id_vendor_cuser;
            }
            $products = SelectOptions::getProducts(1, 0, array('filter'=>$prod_filter, 'limitstart'=>0, 'limit'=>100));
            $products_select = HTMLHelper::_('select.genericlist', $products, 'product_id', 'class="form-select" onchange="document.adminForm.submit();" ', 'product_id', 'name', $product_id);
        }

        $reviews_params = ['category_id' => $category_id, 'product_id' => $product_id, 'text_search' => $text_search, 'vendor_id' => $id_vendor_cuser];
        $total = $reviews_model->getCountItems($filter, $reviews_params);
        $pagination = new Pagination($total, $limitstart, $limit);
        $reviews = $reviews_model->getListItems($filter, ['order' => $filter_order, 'dir' => $filter_order_Dir], ['limitstart' => $pagination->limitstart, 'limit' => $pagination->limit], $reviews_params);
        
        $filterinput = [];
        $filterinput['publish'] = HTMLHelper::_('select.genericlist', SelectOptions::getPublish(), 'filter[publish]', 'class="form-select" onchange="document.adminForm.submit();"', 'id', 'name', $ifilter['publish'] ?? 0);
        $filterinput['categories'] = HTMLHelper::_('select.genericlist', SelectOptions::getCategories(Text::_('JSHOP_SELECT_CATEGORY')), 'filter[category_id]', 'class="form-select" onchange="document.adminForm.submit();"', 'category_id', 'name', $ifilter['category_id'] ?? 0);

        foreach ($reviews as $review) {
            $review->_tmp_cols_14 = "";
        }

        $view = $this->getView("comments", 'html');
        $view->setLayout("list");        
        $view->set('reviews', $reviews);
        $view->set('limit', $limit);
        $view->set('limitstart', $limitstart);
        $view->set('pagination', $pagination);
        $view->set('products_select', $products_select);
        $view->set('filter_order', $filter_order);
        $view->set('filter_order_Dir', $filter_order_Dir);
        $view->set('config', $jshopConfig);
        $view->ifilter = $ifilter;
        $view->filterinput = $filterinput;
        $view->tmp_html_start = "";
        $view->tmp_html_filter = "";
        $view->tmp_html_filter_end = "";
        $view->_tmp_cols_14 = "";
        $view->tmp_html_end = "";

        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeDisplayReviews', array(&$view));
        $view->displayList();
     }

    function edit(){
        Factory::getApplication()->input->set('hidemainmenu', true);
        $jshopConfig = JSFactory::getConfig();
        $reviews_model = JSFactory::getModel("reviews");
        $cid = $this->input->getVar('cid');
		$id = $cid[0] ?? 0;
		$edit = $this->getTask()=='edit';
		if ($id) {
			$review = $reviews_model->getReview($id);
		} else {
			$review = JSFactory::getTable('review');        
		}
        $mark = HTMLHelper::_('select.genericlist', SelectOptions::getReviewMarks(), 'mark', 'class = "inputbox form-select"', 'value', 'text', $review->mark ?? 0);
        OutputFilter::objectHTMLSafe($review, ENT_QUOTES);

        $view = $this->getView("comments", 'html');
        $view->setLayout("edit");        
		$view->set('edit', $edit);
        $view->set('review', $review);
        $view->set('mark', $mark);
        $view->set('config', $jshopConfig);
        $view->set('etemplatevar', '');
        $view->tmp_html_start = "";
        $view->tmp_html_end = "";
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeEditReviews', array(&$view));
        $view->displayEdit();
    }

}