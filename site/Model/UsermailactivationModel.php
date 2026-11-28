<?php
/**
* @version      5.10.0 27.10.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Model;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Site\Helper\Helper;
defined('_JEXEC') or die();

class UserMailActivationModel  extends MailModel{
    
    public function getSubjectMail(){
        $data = $this->getData();
        $subject = Text::_('COM_USERS_EMAIL_ACTIVATED_BY_ADMIN_ACTIVATION_SUBJECT');
		$search = ['{NAME}', '{SITENAME}', '{USERNAME}'];
        $replace = [$data['name'], $data['sitename'], $data['username']];
        $subject = str_replace($search, $replace, $subject);
        return $subject;
    }
    
    public function getMessageMail(){
        $data = $this->getData();
        $emailBody = Text::_('COM_USERS_EMAIL_ACTIVATED_BY_ADMIN_ACTIVATION_BODY');
		$search = ['{NAME}', '{SITEURL}', '{USERNAME}'];
        $replace = [$data['name'], $data['siteurl'], $data['username']];
        $emailBody = str_replace($search, $replace, $emailBody);
		
        $view = $this->getView('user');
        $view->setLayout("activationmail");
        $view->set('data', $data);
        $view->set('emailBody', $emailBody);
        Factory::getApplication()->triggerEvent('onBeforeActivationmailView', array(&$view));
        return $view->loadTemplate();
    }
    
    public function send(){
        $dispatcher = Factory::getApplication();        
        $emailSubject = $this->getSubjectMail();
        $emailBody = $this->getMessageMail();
        $data = $this->getData();
        $mode = JSFactory::getConfig()->activation_mail_html_format;
		$dispatcher->triggerEvent('onBeforeActivationSend', array(&$data, &$emailSubject, &$emailBody, &$mode));
        try{
            $return = Factory::getMailer()->sendMail($data['mailfrom'], $data['fromname'], $data['email'], $emailSubject, $emailBody, $mode);
        } catch (\Exception $e) {
            $return = false;
            Helper::saveToLog('error.log', 'Usermailactivation mail send error: '.$e->getMessage());			
        }
		if ($return !== true){
			$this->setError(Text::_('COM_USERS_REGISTRATION_ACTIVATION_NOTIFY_SEND_MAIL_FAILED'));
			return false;
		}
		return true;
    }
    
    public function getSubjectMailAdmin(){
        $data = $this->getData();
		$subject = Text::_('COM_USERS_EMAIL_ACTIVATE_WITH_ADMIN_ACTIVATION_SUBJECT');
		$search = ['{NAME}', '{SITENAME}', '{USERNAME}'];
        $replace = [$data['name'], $data['sitename'], $data['username']];
        $subject = str_replace($search, $replace, $subject);
        return $subject;
    }
    
    public function getMessageMailAdmin(){
        $data = $this->getData();
		$activateurl = $data['siteurl'].'index.php?option=com_jshopping&controller=user&task=activate&token='.$data['activation'];
		$emailBody = Text::_('COM_USERS_EMAIL_ACTIVATE_WITH_ADMIN_ACTIVATION_BODY');
		$search = ['{SITENAME}', '{NAME}', '{EMAIL}', '{USERNAME}', '{ACTIVATE}'];
        $replace = [$data['sitename'], $data['name'], $data['email'], $data['username'], $activateurl];
        $emailBody = str_replace($search, $replace, $emailBody);

        $view = $this->getView('user');
        $view->setLayout("activationmailadmin");
        $view->set('data', $data);
        $view->set('emailBody', $emailBody);
        Factory::getApplication()->triggerEvent('onBeforeActivationmailAdminView', array(&$view));
        return $view->loadTemplate();
    }
    
    public function getListAdminUserSendEmail(){
        $db = $this->getDatabase();
        $query = 'SELECT name, email, sendEmail FROM `#__users` WHERE sendEmail=1 AND block=0';
        $db->setQuery( $query );
        return $db->loadObjectList();
    }
    
    public function sendToAdmin(){
        $dispatcher = Factory::getApplication();
        $data = $this->getData();
        $emailSubject = $this->getSubjectMailAdmin();
        $emailBody = $this->getMessageMailAdmin();
        $rows = $this->getListAdminUserSendEmail();        
        $mode = JSFactory::getConfig()->activation_mail_admin_html_format;
        foreach($rows as $row){
			$dispatcher->triggerEvent('onBeforeActivationSendMailAdmin', array(&$data, &$emailSubject, &$emailBody, &$row, &$mode));
            try { 
                $return = Factory::getMailer()->sendMail($data['mailfrom'], $data['fromname'], $row->email, $emailSubject, $emailBody, $mode);
            } catch (\Exception $e) {
                $return = false;
                Helper::saveToLog('error.log', 'Usermailactivation mail send error: '.$e->getMessage());			
            }
			if ($return !== true){
				$this->setError(Text::_('COM_USERS_REGISTRATION_ACTIVATION_NOTIFY_SEND_MAIL_FAILED'));
				return false;
			}
        }
		return true;
    }
    
}