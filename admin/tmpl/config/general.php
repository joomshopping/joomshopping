<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$jshopConfig = JSFactory::getConfig();
$lists = $this->lists;
HTMLHelper::_('bootstrap.tooltip');
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuConfigs('general');?>
<form action="index.php?option=com_jshopping&controller=config" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<input type="hidden" name="task" value="">
<input type="hidden" name="tab" value="1">

<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_GENERAL_PARAMETERS')?></h3>
<div class="card-body">
<table class="admintable table-striped">
<tr>
    <td class="key" style="width:220px">
        <?php echo Text::_('JSHOP_EMAIL_ADMIN')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_CONTACT_EMAIL', Text::_('JSHOP_EMAIL_ADMIN'))?>
    </td>
    <td>
        <input type="text" name="contact_email" class="inputbox form-control" value="<?php echo $jshopConfig->contact_email;?>" />
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DEFAULT_LANGUAGE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DEFAULTLANGUAGE', Text::_('JSHOP_DEFAULT_LANGUAGE'))?>
    </td>
    <td>
        <?php echo $lists['languages']; ?>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_TEMPLATE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_TEMPLATE', Text::_('JSHOP_TEMPLATE'))?>
    </td>
    <td>
        <?php echo $lists['template'];?>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DISPLAY_PRICE_ADMIN')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DISPLAY_PRICE_ADMIN', Text::_('JSHOP_DISPLAY_PRICE_ADMIN'))?>
    </td>
    <td>
        <?php echo $lists['display_price_admin']; ?>        
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DISPLAY_PRICE_FRONT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DISPLAY_PRICE_FRONT', Text::_('JSHOP_DISPLAY_PRICE_FRONT'))?>
    </td>
    <td>
        <?php echo $lists['display_price_front']; ?> 
        <a class="btn btn-small btn-primary" href="index.php?option=com_jshopping&controller=configdisplayprice"><?php print Text::_('JSHOP_EXTENDED_CONFIG')?></a>        
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USE_SSL')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USE_SSL', Text::_('JSHOP_USE_SSL'))?>
    </td>
    <td>
        <input type="hidden" name="use_ssl" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="use_ssl"  value="1" <?php if ($jshopConfig->use_ssl) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SAVE_INFO_TO_LOG')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SAVELOG', Text::_('JSHOP_SAVE_INFO_TO_LOG'))?>
    </td>
    <td>
        <input type="hidden" name="savelog" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="savelog" id="savelog" value="1" <?php if ($jshopConfig->savelog) echo 'checked="checked"';?> onclick="if (!jQuery('#savelog').attr('checked')) jQuery('#savelogpaymentdata').attr('checked',false);" />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SAVE_PAYMENTINFO_TO_LOG')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SAVELOGPAYMENTDATA', Text::_('JSHOP_SAVE_PAYMENTINFO_TO_LOG'))?>
    </td>
    <td>
        <input type="hidden" name="savelogpaymentdata" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="savelogpaymentdata" id="savelogpaymentdata" value="1" <?php if ($jshopConfig->savelogpaymentdata) echo 'checked="checked"';?> onclick="if (!jQuery('#savelog').attr('checked')) this.checked=false;" />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_OC_SOFT_DELETE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SOFT_DELETE', Text::_('JSHOP_OC_SOFT_DELETE'))?>
    </td>
    <td>
        <input type="hidden" name="soft_delete" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="soft_delete" id="soft_delete" value="1" <?php if ($jshopConfig->soft_delete) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_DATE_FORMAT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_STORE_DATE_FORMAT', Text::_('JSHOP_STORE_DATE_FORMAT'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="store_date_format" value="<?php echo $jshopConfig->store_date_format?>" />
     </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SECURITYKEY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SECURITYKEY', Text::_('JSHOP_SECURITYKEY'))?>
    </td>
    <td>
        <input type="text" name="securitykey" class = "form-control" size="50" value="<?php print $jshopConfig->securitykey;?>" />
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_LICENSEKEY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_LICENSEKOD', Text::_('JSHOP_LICENSEKEY'))?>
    </td>
    <td>
        <input type="text" name="licensekod" class = "form-control" size="50" value="<?php print $jshopConfig->licensekod;?>" />
    </td>
</tr>
<?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
	
</table>
</div>
</div>
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>