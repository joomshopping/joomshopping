<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.2 19.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$jshopConfig=JSFactory::getConfig();
HTMLHelper::_('bootstrap.tooltip');
$lists=$this->lists;
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuConfigs('checkout');?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=config" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<input type="hidden" name="task" value="">
<input type="hidden" name="tab" value="7">

<div class="card">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_CHECKOUT')?></h3>
<div class="card-body">
<table class="admintable table-striped">

<tr>
    <td class="key" style="width:280px!important;">
        <?php echo Text::_('JSHOP_DEFAULT_ORDER_STATUS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DEFAULT_STATUS_ORDER', Text::_('JSHOP_DEFAULT_ORDER_STATUS'))?>
    </td>
    <td>
        <?php echo $lists['status']; ?>
    </td>
</tr>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_NEXT_ORDER_NUMBER')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_NEXT_ORDER_NUMBER', Text::_('JSHOP_NEXT_ORDER_NUMBER'))?>
    </td>
    <td>
      <input type="text" name="next_order_number" class = "form-control" value="" /> (<?php echo $jshopConfig->next_order_number?>)
    </td>
</tr>
<?php if (!$jshopConfig->without_shipping){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_HIDE_SHIPPING_STEP')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_HIDE_SHIPPING_STEP', Text::_('JSHOP_HIDE_SHIPPING_STEP'))?>
    </td>
    <td>
        <input type="hidden" name="hide_shipping_step" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="hide_shipping_step" value="1" <?php if ($jshopConfig->hide_shipping_step) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>
<?php if (!$jshopConfig->without_payment){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_HIDE_PAYMENT_STEP')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_HIDE_PAYMENT_STEP', Text::_('JSHOP_HIDE_PAYMENT_STEP'))?>
    </td>
    <td>
        <input type="hidden" name="hide_payment_step" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="hide_payment_step" value="1" <?php if ($jshopConfig->hide_payment_step) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>
<?php if (!$jshopConfig->without_shipping){?>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_NULL_SIHPPING')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_SUMM_NULL_SHIPPING', Text::_('JSHOP_NULL_SIHPPING'))?>
    </td>
    <td>
      <input type="text" name="summ_null_shipping" class = "form-control" value="<?php echo $jshopConfig->summ_null_shipping;?>" /> <?php print $this->currency_code;?>
    </td>
</tr>
<?php }?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_ORDER_SEND_PDF_CLIENT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ORDER_SEND_PDF_CLIENT', Text::_('JSHOP_ORDER_SEND_PDF_CLIENT'))?>
    </td>
    <td>
        <input type="hidden" name="order_send_pdf_client" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="order_send_pdf_client" value="1" <?php if ($jshopConfig->order_send_pdf_client) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_ORDER_SEND_PDF_ADMIN')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ORDER_SEND_PDF_ADMIN', Text::_('JSHOP_ORDER_SEND_PDF_ADMIN'))?>
    </td>
    <td>
        <input type="hidden" name="order_send_pdf_admin" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="order_send_pdf_admin" value="1" <?php if ($jshopConfig->order_send_pdf_admin) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_ORDER_PDF_DOWNLOAD_CHECK')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ORDER_PDF_DOWNLOAD_CHECK', Text::_('JSHOP_ORDER_PDF_DOWNLOAD_CHECK'))?>
    </td>
    <td>
        <input type="hidden" name="order_pdf_download_check" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="order_pdf_download_check" value="1" <?php if ($jshopConfig->order_pdf_download_check) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SENT_INVOICE_MANUALLY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SEND_INVOICE_MANUALLY', Text::_('JSHOP_SENT_INVOICE_MANUALLY'))?>
    </td>
    <td>
        <input type="hidden" name="send_invoice_manually" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="send_invoice_manually" value="1" <?php if ($jshopConfig->send_invoice_manually) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php if ($jshopConfig->tax){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_HIDE_TAX')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_HIDE_TAX', Text::_('JSHOP_HIDE_TAX'))?>
    </td>
    <td>
        <input type="hidden" name="hide_tax" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="hide_tax" value="1" <?php if ($jshopConfig->hide_tax) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DISPLAY_REGISTRATION_FORM_ON_LOGIN_PAGE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_REGISTERFORM_IN_LOGINTEMPLATE', Text::_('JSHOP_DISPLAY_REGISTRATION_FORM_ON_LOGIN_PAGE'))?>
    </td>
    <td>
        <input type="hidden" name="show_registerform_in_logintemplate" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_registerform_in_logintemplate" value="1" <?php if ($jshopConfig->show_registerform_in_logintemplate) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_EXT_MENU_CHECKOUT_STEP')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_EXT_MENU_CHECKOUT_STEP', Text::_('JSHOP_EXT_MENU_CHECKOUT_STEP'))?>
    </td>
    <td>
        <input type="hidden" name="ext_menu_checkout_step" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="ext_menu_checkout_step" value="1" <?php if ($jshopConfig->ext_menu_checkout_step) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SORTING_COUNTRY_IN_ALPHABET')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SORTING_COUNTRY_IN_ALPHABET', Text::_('JSHOP_SORTING_COUNTRY_IN_ALPHABET'))?>
    </td>
    <td>
        <input type="hidden" name="sorting_country_in_alphabet" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="sorting_country_in_alphabet" value="1" <?php if ($jshopConfig->sorting_country_in_alphabet) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DEFAULT_COUNTRY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DEFAULT_COUNTRY', Text::_('JSHOP_DEFAULT_COUNTRY'))?>
    </td>
    <td>
        <?php echo $lists['default_country']; ?>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SEQUENCE_STEP')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_STEP_4_3', Text::_('JSHOP_SEQUENCE_STEP'))?>
    </td>
    <td>
        <?php echo $lists['step_4_3']; ?>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_WEIGHT_PRODUCT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_WEIGHT_ORDER', Text::_('JSHOP_SHOW_WEIGHT_PRODUCT'))?>
    </td>
    <td>
        <input type="hidden" name="show_weight_order" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_weight_order" value="1" <?php if ($jshopConfig->show_weight_order) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_MANUFACTURER')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_MANUFACTURER_IN_CART', Text::_('JSHOP_SHOW_MANUFACTURER'))?>
    </td>
    <td>
        <input type="hidden" name="show_manufacturer_in_cart" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_manufacturer_in_cart" value="1" <?php if ($jshopConfig->show_manufacturer_in_cart) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_EAN_PRODUCT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_PRODUCT_CODE_IN_CART', Text::_('JSHOP_SHOW_EAN_PRODUCT'))?>
    </td>
    <td>
        <input type="hidden" name="show_product_code_in_cart" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_product_code_in_cart" value="1" <?php if ($jshopConfig->show_product_code_in_cart) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_MANUFACTURER_CODE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_MANUFACTURER_CODE_IN_CART', Text::_('JSHOP_SHOW_MANUFACTURER_CODE'))?>
    </td>
    <td>
        <input type="hidden" name="manufacturer_code_in_cart" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="manufacturer_code_in_cart" value="1" <?php if ($jshopConfig->manufacturer_code_in_cart) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php if ($jshopConfig->admin_show_product_basic_price){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_BASIC_PRICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_CART_BASIC_PRICE_SHOW', Text::_('JSHOP_BASIC_PRICE'))?>
    </td>
    <td>
        <input type="hidden" name="cart_basic_price_show" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="cart_basic_price_show" value="1" <?php if ($jshopConfig->cart_basic_price_show) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DISCOUNT_USE_FULL_SUM')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DISCOUNT_USE_FULL_SUM', Text::_('JSHOP_DISCOUNT_USE_FULL_SUM'))?>
    </td>
    <td>
        <input type="hidden" name="discount_use_full_sum" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="discount_use_full_sum" value="1" <?php if ($jshopConfig->discount_use_full_sum) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_CALCULE_TAX_AFTER_DISCOUNT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_CALCULE_TAX_AFTER_DISCOUNT', Text::_('JSHOP_CALCULE_TAX_AFTER_DISCOUNT'))?>
    </td>
    <td>
        <input type="hidden" name="calcule_tax_after_discount" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="calcule_tax_after_discount" value="1" <?php if ($jshopConfig->calcule_tax_after_discount) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_CART_ALL_STEP_CHECKOUT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_CART_ALL_STEP_CHECKOUT', Text::_('JSHOP_SHOW_CART_ALL_STEP_CHECKOUT'))?>
    </td>
    <td>
        <input type="hidden" name="show_cart_all_step_checkout" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_cart_all_step_checkout" value="1" <?php if ($jshopConfig->show_cart_all_step_checkout) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_NOT_REDIRECT_IN_CART_AFTER_BUY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_NOT_REDIRECT_IN_CART_AFTER_BUY', Text::_('JSHOP_NOT_REDIRECT_IN_CART_AFTER_BUY'))?>
    </td>
    <td>
        <input type="hidden" name="not_redirect_in_cart_after_buy" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="not_redirect_in_cart_after_buy" value="1" <?php if ($jshopConfig->not_redirect_in_cart_after_buy) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_NOT_REDIRECT_IN_WISHLIST_AFTER_BUY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_NOT_REDIRECT_IN_WISHLIST_AFTER_BUY', Text::_('JSHOP_NOT_REDIRECT_IN_WISHLIST_AFTER_BUY'))?>
    </td>
    <td>
        <input type="hidden" name="not_redirect_in_wishlist_after_buy" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="not_redirect_in_wishlist_after_buy" value="1" <?php if ($jshopConfig->not_redirect_in_wishlist_after_buy) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_CLIENT_ALLOW_CANCEL_ORDER')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_CLIENT_ALLOW_CANCEL_ORDER', Text::_('JSHOP_CLIENT_ALLOW_CANCEL_ORDER'))?>
    </td>
    <td>
        <input type="hidden" name="client_allow_cancel_order" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="client_allow_cancel_order" value="1" <?php if ($jshopConfig->client_allow_cancel_order) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<?php if ($jshopConfig->admin_show_vendors){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_MESSAGE_OF_ORDER_VENDOR')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_VENDOR_ORDER_MESSAGE_TYPE', Text::_('JSHOP_MESSAGE_OF_ORDER_VENDOR'))?>
    </td>
    <td>
        <?php echo $lists['vendor_order_message_type']; ?>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_ADMIN_NOT_SEND_EMAIL_ORDER_IF_SEND_VENDOR')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_NOT_SEND_EMAIL_ORDER_VENDOR_ORDER', Text::_('JSHOP_ADMIN_NOT_SEND_EMAIL_ORDER_IF_SEND_VENDOR'))?>
    </td>
    <td>
        <input type="hidden" name="admin_not_send_email_order_vendor_order" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_not_send_email_order_vendor_order" value="1" <?php if ($jshopConfig->admin_not_send_email_order_vendor_order) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USE_DECIMAL_QTY')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USE_DECIMAL_QTY', Text::_('JSHOP_USE_DECIMAL_QTY'))?>
    </td>
    <td>
        <input type="hidden" name="use_decimal_qty" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="use_decimal_qty" value="1" <?php if ($jshopConfig->use_decimal_qty) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php if ($jshopConfig->admin_show_delivery_time){?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DELIVERY_ORDER_DEPENDS_DELIVERY_PRODUCT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DELIVERY_ORDER_DEPENDS_DELIVERY_PRODUCT', Text::_('JSHOP_DELIVERY_ORDER_DEPENDS_DELIVERY_PRODUCT'))?>
    </td>
    <td>
        <input type="hidden" name="delivery_order_depends_delivery_product" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="delivery_order_depends_delivery_product" value="1" <?php if ($jshopConfig->delivery_order_depends_delivery_product) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_DELIVERY_TIME')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_DELIVERY_TIME_CHECKOUT', Text::_('JSHOP_SHOW_DELIVERY_TIME'))?>
    </td>
    <td>
        <input type="hidden" name="show_delivery_time_checkout" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_delivery_time_checkout" value="1" <?php if ($jshopConfig->show_delivery_time_checkout) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_DELIVERY_TIME')." (".Text::_('JSHOP_PRODUCT').")"?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_DELIVERY_TIME_STEP5', Text::_('JSHOP_SHOW_DELIVERY_TIME'))?>
    </td>
    <td>
        <input type="hidden" name="show_delivery_time_step5" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_delivery_time_step5" value="1" <?php if ($jshopConfig->show_delivery_time_step5) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_OC_display_delivery_time_for_product_in_order_mail')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DISPLAY_DELIVERY_TIME_FOR_PRODUCT_IN_ORDER_MAIL', Text::_('JSHOP_OC_display_delivery_time_for_product_in_order_mail'))?>
    </td>
    <td>
        <input type="hidden" name="display_delivery_time_for_product_in_order_mail" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="display_delivery_time_for_product_in_order_mail" value="1" <?php if ($jshopConfig->display_delivery_time_for_product_in_order_mail) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_DELIVERY_DATE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_DELIVERY_DATE', Text::_('JSHOP_SHOW_DELIVERY_DATE'))?>
    </td>
    <td>
        <input type="hidden" name="show_delivery_date" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_delivery_date" value="1" <?php if ($jshopConfig->show_delivery_date) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<?php }?>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_INVOICE_DATE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DATE_INVOICE_IN_INVOICE', Text::_('JSHOP_INVOICE_DATE'))?>
    </td>
    <td>
        <input type="hidden" name="date_invoice_in_invoice" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="date_invoice_in_invoice" value="1" <?php if ($jshopConfig->date_invoice_in_invoice) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_WEIGHT_IN_INVOICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_WEIGHT_IN_INVOICE', Text::_('JSHOP_SHOW_WEIGHT_IN_INVOICE'))?>
    </td>
    <td>
        <input type="hidden" name="weight_in_invoice" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="weight_in_invoice" value="1" <?php if ($jshopConfig->weight_in_invoice) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_SHIPPING_IN_INVOICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHIPPING_IN_INVOICE', Text::_('JSHOP_SHOW_SHIPPING_IN_INVOICE'))?>
    </td>
    <td>
        <input type="hidden" name="shipping_in_invoice" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="shipping_in_invoice" value="1" <?php if ($jshopConfig->shipping_in_invoice) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_PAYMENT_IN_INVOICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_PAYMENT_IN_INVOICE', Text::_('JSHOP_SHOW_PAYMENT_IN_INVOICE'))?>
    </td>
    <td>
        <input type="hidden" name="payment_in_invoice" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="payment_in_invoice" value="1" <?php if ($jshopConfig->payment_in_invoice) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_USER_NUMBER_IN_INVOICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USER_NUMBER_IN_INVOICE', Text::_('JSHOP_SHOW_USER_NUMBER_IN_INVOICE'))?>
    </td>
    <td>
        <input type="hidden" name="user_number_in_invoice" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="user_number_in_invoice" value="1" <?php if ($jshopConfig->user_number_in_invoice) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_AGB')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_DISPLAY_AGB', Text::_('JSHOP_AGB'))?>
    </td>
    <td>
        <input type="hidden" name="display_agb" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="display_agb" value="1" <?php if ($jshopConfig->display_agb) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_RETURN_POLICY_IN_EMAIL_ORDER')?> (<?php print Text::_('JSHOP_URL')?>)
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_RETURN_POLICY_IN_EMAIL_ORDER', Text::_('JSHOP_SHOW_RETURN_POLICY_IN_EMAIL_ORDER'))?>
    </td>
    <td>
        <input type="hidden" name="show_return_policy_in_email_order" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_return_policy_in_email_order" value="1" <?php if ($jshopConfig->show_return_policy_in_email_order) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_RETURN_POLICY_IN_EMAIL_ORDER')?> (<?php print Text::_('JSHOP_TEXT')?>)
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_RETURN_POLICY_TEXT_IN_EMAIL_ORDER', Text::_('JSHOP_SHOW_RETURN_POLICY_IN_EMAIL_ORDER'))?>
    </td>
    <td>
        <input type="hidden" name="show_return_policy_text_in_email_order" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_return_policy_text_in_email_order" value="1" <?php if ($jshopConfig->show_return_policy_text_in_email_order) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOW_RETURN_POLICY_IN_PDF')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOW_RETURN_POLICY_TEXT_IN_PDF', Text::_('JSHOP_SHOW_RETURN_POLICY_IN_PDF'))?>
    </td>
    <td>
        <input type="hidden" name="show_return_policy_text_in_pdf" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="show_return_policy_text_in_pdf" value="1" <?php if ($jshopConfig->show_return_policy_text_in_pdf) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_RETURN_POLICY_FOR_PRODUCT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_RETURN_POLICY_FOR_PRODUCT', Text::_('JSHOP_RETURN_POLICY_FOR_PRODUCT'))?>
    </td>
    <td>
        <input type="hidden" name="return_policy_for_product" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="return_policy_for_product" value="1" <?php if ($jshopConfig->return_policy_for_product) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_NORETURN_ALL_PRODUCT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_NO_RETURN_ALL', Text::_('JSHOP_NORETURN_ALL_PRODUCT'))?>
    </td>
    <td>
        <input type="hidden" name="no_return_all" value="0" />
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="no_return_all" value="1" <?php if ($jshopConfig->no_return_all) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_ERROR_MAX_COUNT_ORDER_ONE_PRODUCT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_MAX_COUNT_ORDER_ONE_PRODUCT', Text::_('JSHOP_ERROR_MAX_COUNT_ORDER_ONE_PRODUCT'))?>
    </td>
    <td>
      <input type="text" name="max_count_order_one_product" class = "form-control" value="<?php echo $jshopConfig->max_count_order_one_product;?>" />
    </td>
</tr>

<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_ERROR_MIN_COUNT_ORDER_ONE_PRODUCT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_MIN_COUNT_ORDER_ONE_PRODUCT', Text::_('JSHOP_ERROR_MIN_COUNT_ORDER_ONE_PRODUCT'))?>
    </td>
    <td>
      <input type="text" name="min_count_order_one_product" class = "form-control" value="<?php echo $jshopConfig->min_count_order_one_product;?>" />
    </td>
</tr>

<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_ERROR_MAX_SUM_ORDER')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_MAX_PRICE_ORDER', Text::_('JSHOP_ERROR_MAX_SUM_ORDER'))?>
    </td>
    <td>
      <input type="text" name="max_price_order" class = "form-control" value="<?php echo $jshopConfig->max_price_order;?>" />
    </td>
</tr>

<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_ERROR_MIN_SUM_ORDER')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_MIN_PRICE_ORDER', Text::_('JSHOP_ERROR_MIN_SUM_ORDER'))?>
    </td>
    <td>
      <input type="text" name="min_price_order" class = "form-control" value="<?php echo $jshopConfig->min_price_order;?>" />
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
</div>