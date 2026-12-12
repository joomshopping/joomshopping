<?php
/**
* @version      5.0.6 25.07.2022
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

defined('_JEXEC') or die;

class ShippingsPricesModel extends BaseadminModel{
    
    protected $nameTable = 'shippingmethodprice';

    function save(array $post){
        $dispatcher = Factory::getApplication();
        $shippings = JSFactory::getModel('shippings');
		$shipping_pr = JSFactory::getTable('shippingMethodPrice');
        foreach(['shipping_stand_price', 'package_stand_price'] as $key){
            if (isset($post[$key])){
                $post[$key] = Helper::saveAsPrice($post[$key]);
            }
        }
        $dispatcher->triggerEvent('onBeforeSaveShippingPrice', array(&$post));
        $is_new = empty($post['sh_pr_method_id']);
        $countries_send = isset($post['shipping_countries_id']) || !empty($post['shipping_countries_id_send']);
        $countries = $post['shipping_countries_id'] ?? [];
		$shipping_pr->bind($post);
        if (isset($post['sm_params']) || !empty($post['sm_params_send']) || $is_new) {
            $shipping_pr->setParams($post['sm_params'] ?? []);
		}
		if (!$shipping_pr->store()) {
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$shipping_pr->getError());
			return 0;
		}
        if (isset($post['shipping_price']) || !empty($post['shipping_price_send'])){
            $shippings->savePrices($shipping_pr->sh_pr_method_id, $post);
        }
        if ($countries_send){
            $shippings->saveCountries($shipping_pr->sh_pr_method_id, $countries);
        }
        $dispatcher->triggerEvent('onAfterSaveShippingPrice', array(&$shipping_pr));
        return $shipping_pr;
    }

    function deleteList(array $cid, $msg = 1){
        $app = Factory::getApplication();
		$db = $this->getDatabase();
        $dispatcher = Factory::getApplication();
        $dispatcher->triggerEvent('onBeforeRemoveShippingPrice', array(&$cid));
		foreach($cid as $value) {
			$query = "DELETE FROM `#__jshopping_shipping_method_price`
					  WHERE `sh_pr_method_id` = '" . $db->escape($value) . "'";
			$db->setQuery($query);
			if( $db->execute() ) {
				$query = "DELETE FROM `#__jshopping_shipping_method_price_weight`
						  WHERE `sh_pr_method_id` = '" . $db->escape($value) . "'";
				$db->setQuery($query);
				$db->execute();
				$query = "DELETE FROM `#__jshopping_shipping_method_price_countries`
						  WHERE `sh_pr_method_id` = '" . $db->escape($value) . "'";
				$db->setQuery($query);
				$db->execute();
                
                if ($msg){
                    $app->enqueueMessage(Text::_('JSHOP_SHIPPING_DELETED'), 'message');
                }
			}
		}
        $dispatcher->triggerEvent('onAfterRemoveShippingPrice', array(&$cid));
    }

}