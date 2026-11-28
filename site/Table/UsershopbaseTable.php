<?php
/**
* @version      5.2.0 05.06.2023
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Table;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\User\User;
defined('_JEXEC') or die('');

abstract class UsershopbaseTable extends ShopbaseTable{

    function __construct(&$_db){
        parent::__construct('#__jshopping_users', 'user_id', $_db);
        PluginHelper::importPlugin('jshoppingcheckout');
        $obj = $this;
		Factory::getApplication()->triggerEvent('onConstruct'.ucfirst(Helper::get_class_base(get_class($this))), array(&$obj));
    }
	
	function check($type = ''){
		return $this->checkData($type, 1);
	}
    
	function checkData($type, $check_exist_email){
        $db = $this->getDatabase();
		$JshopConfig = JSFactory::getConfig();
        $checkfield = JSFactory::getModel('usercheckfield', 'Site');
        $return = true;

        $types = explode(".", $type);
        $type = $types[0];
        if (isset($types[1])){
            $type2 = $types[1];
        }else{
            $type2 = '';
        }
        
		$config_fields = $JshopConfig->getListFieldsRegisterType($type);
        $fields_client_check = $JshopConfig->fields_client_check;
		$obj = $this;		
        Factory::getApplication()->triggerEvent('onBeforeCheck'.ucfirst(Helper::get_class_base(get_class($this))), array(&$obj, &$type, &$config_fields, &$type2, &$return, &$fields_client_check));

        foreach ($config_fields as $field => $v) {
            if ($field == 'password_2') {
                $field = 'password2';
            }
            if ((substr($field, 0, 2) != 'd_' || $this->delivery_adress) && isset($v['require']) && $v['require'] == 1) {
                $typecheck = $fields_client_check[$field][0];
                if (isset($fields_client_check[$field][2])) {
                    $callback = $fields_client_check[$field][2];
                    if (!$callback($this, $config_fields)) {
                        continue;
                    }
                }
				
				try {
					if ($typecheck && !$checkfield->$typecheck($this->$field)) {
						$this->_error = Text::_($fields_client_check[$field][1]);
						return false;
					}
				} catch (\Exception $e) {
					$this->_error = $e->getMessage();
					return false;
				}
            }
        }
		
		if (isset($config_fields['email2']['display']) && $config_fields['email2']['display'] && ($this->email && $this->email2) && $this->email != $this->email2){
			$this->_error = Text::_('JSHOP_REGWARN_EMAIL_NOT_MATCH');
			return false;
		}

		if ($this->email!='' && $check_exist_email){
			$query = "SELECT id FROM #__users WHERE email=".$db->q($this->email)." AND id != ".(int)$this->user_id;
            $obj = $this;
            Factory::getApplication()->triggerEvent('onBeforeCheckUserEmailExistJshopUserShop', array(&$obj, &$type, &$config_fields, &$type2, &$query));
			$db->setQuery($query);
			if (intval($db->loadResult())){
				$this->_error = (Text::_('JSHOP_REGWARN_EMAIL_INUSE'));
				return false;
			}
		}
		
		if ($this->u_name!=''){
			if (preg_match("#[<>\"'%;()&]#i", $this->u_name) || strlen($this->u_name) < 2) {
				$this->_error = sprintf((Text::_('JSHOP_VALID_AZ09')),(Text::_('JSHOP_USERNAME')),2);
				return false;
			}
			if ($check_exist_email) {
				$query = "SELECT id FROM #__users WHERE username=".$db->q($this->u_name)." AND id != ".(int)$this->user_id;
				$obj = $this;
				Factory::getApplication()->triggerEvent('onBeforeCheckUserNameExistJshopUserShop', array(&$obj, &$type, &$config_fields, &$type2, &$query));
				$db->setQuery($query);
				$xid = intval($db->loadResult());
				if ($xid && $xid != intval($this->user_id)){
					$this->_error = (Text::_('JSHOP_REGWARN_INUSE'));
					return false;
				}
			}
		}

		if (!isset($config_fields['password'])){
			$config_fields['password'] = ['display' => 0, 'require' => 0];
		}
		if (($config_fields['password']['require'] || ($config_fields['password']['display'] && $this->password)) && !$checkfield->password($this->password)){
			$this->_error = $checkfield->getLastErrorMsg();
			return false;
		}
		if (isset($config_fields['password_2']['display']) && $config_fields['password_2']['display'] && ($this->password || $this->password2) && $this->password!=$this->password2){
			$this->_error = Text::_('JSHOP_REGWARN_PASSWORD_NOT_MATCH');
			return false;
		}
        
		return $return;
	}
    
    function saveTypePayment($id){
        $this->payment_id = $id;
        $this->store();
        return 1;
    }
    
    function saveTypeShipping($id){
        $this->shipping_id = $id;
        $this->store();
        return 1;
    }
    
    function getError($i = null, $toString = true){
        return $this->_error;
    }
    
    function setError($error){
        $this->_error = $error;
    }
    
	function loadDataFromEdit(){
		//$this->prepareBirthdayFormat();
		$this->updateCountryToDefault();
		return $this;
	}
	
    function updateCountryToDefault(){
        $JshopConfig = JSFactory::getConfig();
        if (!$this->country) $this->country = $JshopConfig->default_country;
        if (!$this->d_country) $this->d_country = $JshopConfig->default_country;
    }

    function prepareBirthdayFormat(){
        $JshopConfig = JSFactory::getConfig();        
        $this->birthday = Helper::getDisplayDate($this->birthday, $JshopConfig->field_birthday_format);
        $this->d_birthday = Helper::getDisplayDate($this->d_birthday, $JshopConfig->field_birthday_format);
    }

	function isAdmin() {
		if ($this->user_id <= 0) {
			return 0;
		}
		$user = new User($this->user_id);
		$adminGroups = [7, 8];
		if (array_intersect($adminGroups, $user->getAuthorisedGroups())) {
			return 1;
		}
		return 0;
	}
	
}