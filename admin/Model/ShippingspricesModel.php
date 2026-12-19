<?php
/**
* @version      5.11.2 14.12.2026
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

    protected $formMarkers = [
        'shipping_countries_id_send' => ['shipping_countries_id'],
        'sm_params_send' => ['sm_params'],
        'shipping_price_send' => ['shipping_price'],
    ];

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
		$shipping_pr->bind($post);
        if (isset($post['sm_params']) || $is_new) {
            $shipping_pr->setParams($post['sm_params'] ?? []);
		}
		if (!$shipping_pr->store()) {
            $this->setError(Text::_('JSHOP_ERROR_SAVE_DATABASE').' '.$shipping_pr->getError());
			return 0;
		}
        if (isset($post['shipping_price'])){
            $shippings->savePrices($shipping_pr->sh_pr_method_id, $post);
        }
        if (isset($post['shipping_countries_id'])){
            $shippings->saveCountries($shipping_pr->sh_pr_method_id, (array)$post['shipping_countries_id']);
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