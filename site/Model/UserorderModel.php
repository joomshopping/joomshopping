<?php
/**
* @version      5.11.2 19.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Model;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
defined('_JEXEC') or die();

class UserOrderModel  extends BaseModel{

	private $user_id = 0;
	private $order_id = 0;
	
	public function setUserId($id){
		$this->user_id = $id;
	}
	
	public function getUserId(){
		return $this->user_id;
	}
	
	public function setOrderId($id){
		$this->order_id = $id;
	}
	
	public function getOrderId(){
		return $this->order_id;
	}
	
	public function userOrderCancel(){
		$jshopConfig = JSFactory::getConfig();
		if (!$jshopConfig->client_allow_cancel_order){
			$this->setError('Cancel order disabled');
			return 0;
		}
		$order = JSFactory::getTable('order');
        $order->load($this->order_id);
        
        if ($this->user_id!=$order->user_id || $order->publish < 0){
            $this->setError("Error order number");
			return 0;
        }
        $status = $jshopConfig->payment_status_for_cancel_client;
		
		if ($order->order_status==$status || in_array($order->order_status, (array)$jshopConfig->payment_status_disable_cancel_client)){
            $this->setError(sprintf(Text::_('JSHOP_ORDER_CANNOT_BE_CANCELED'), $order->order_number));
            return 0;
        }
		
		$checkout = JSFactory::getModel('checkout', 'Site');
        $checkout->changeStatusOrder($this->order_id, $status, 1);
		$obj = $this;
        Factory::getApplication()->triggerEvent('onAfterUserCancelOrder', array(&$this->order_id, &$status, &$obj));
		return 1;
	}

}