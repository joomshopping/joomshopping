<?php
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.1 03.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$jshopConfig=JSFactory::getConfig();
$lists=$this->lists;
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuConfigs('adminfunction');?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=config" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<input type="hidden" name="task" value="">
<input type="hidden" name="tab" value="8">

<div class="card">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_GENERAL');?></h3>
<div class="card-body">
<table class="admintable table-striped">

<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_ENABLE_WISHLIST')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_ENABLE_WISHLIST', Text::_('JSHOP_ENABLE_WISHLIST'))?>
    </td>
    <td>
        <input type="hidden" name="enable_wishlist" value="0">
        <div class="form-check form-switch">
            <input role="switch" type="checkbox" name="enable_wishlist" class="form-check-input" id="enable_f_wishlist" value="1" <?php if ($jshopConfig->enable_wishlist) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_USE_RABATT_CODE')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_USE_RABATT_CODE', Text::_('JSHOP_USE_RABATT_CODE'))?>
    </td>
    <td>
        <input type="hidden" name="use_rabatt_code" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="use_rabatt_code" id="use_rabatt_code" value="1" <?php if ($jshopConfig->use_rabatt_code) echo 'checked="checked"';?> />
        </div>
    </td>
</tr> 
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PURCHASE_WITHOUT_REGISTERING')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOP_USER_GUEST', Text::_('JSHOP_PURCHASE_WITHOUT_REGISTERING'))?>
    </td>
    <td>
        <?php print $this->lists['shop_register_type'];?>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USER_AS_CATALOG')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USER_AS_CATALOG', Text::_('JSHOP_USER_AS_CATALOG'))?>
    </td>
    <td>
        <input type="hidden" name="user_as_catalog" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="user_as_catalog" value="1" <?php if ($jshopConfig->user_as_catalog) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PANEL_LANGUAGES')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_LANGUAGES', Text::_('JSHOP_PANEL_LANGUAGES'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_languages" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_languages" value="1" <?php if ($jshopConfig->admin_show_languages) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHIPPINGS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_WITHOUT_SHIPPING', Text::_('JSHOP_SHIPPINGS'))?>
    </td>
    <td>
        <input type="hidden" name="without_shipping" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="without_shipping" value="1" <?php if (!$jshopConfig->without_shipping) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PAYMENTS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_WITHOUT_PAYMENT', Text::_('JSHOP_PAYMENTS'))?>
    </td>
    <td>
        <input type="hidden" name="without_payment" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="without_payment" value="1" <?php if (!$jshopConfig->without_payment) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USE_DIFFERENT_TEMPLATES_CATEGORIES_PRODUCTS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USE_DIFFERENT_TEMPLATES_CAT_PROD', Text::_('JSHOP_USE_DIFFERENT_TEMPLATES_CATEGORIES_PRODUCTS'))?>
    </td>
    <td>
        <input type="hidden" name="use_different_templates_cat_prod" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="use_different_templates_cat_prod" value="1" <?php if ($jshopConfig->use_different_templates_cat_prod) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USE_VENDORS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_VENDORS', Text::_('JSHOP_USE_VENDORS'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_vendors" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_vendors" value="1" <?php if ($jshopConfig->admin_show_vendors) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_UNIT_MEASURE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_UNITS', Text::_('JSHOP_UNIT_MEASURE'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_units" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_units" value="1" <?php if ($jshopConfig->admin_show_units) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_USE_ATTRIBUTE_EXTEND_PARAMS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_USE_EXTEND_ATTRIBUTE_DATA', Text::_('JSHOP_USE_ATTRIBUTE_EXTEND_PARAMS'))?>
    </td>
    <td>
        <input type="hidden" name="use_extend_attribute_data" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="use_extend_attribute_data" value="1" <?php if ($jshopConfig->use_extend_attribute_data) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_TAX')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_TAX', Text::_('JSHOP_TAX'))?>
    </td>
    <td>
        <input type="hidden" name="tax" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="tax" value="1" <?php if ($jshopConfig->tax) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_STOCK')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_STOCK', Text::_('JSHOP_STOCK'))?>
    </td>
    <td>
        <input type="hidden" name="stock" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="stock" value="1" <?php if ($jshopConfig->stock) echo 'checked = "checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_SHOP_MODE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOP_MODE', Text::_('JSHOP_SHOP_MODE'))?>
    </td>
    <td>
        <?php print $this->lists['shop_mode'];?>
    </td>
</tr>
</table>
</div>
</div>

<div class="card">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_PRODUCTS')?></h3>
<div class="card-body">
<table class="admintable table-striped">
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_ATTRIBUTES')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_ATTRIBUTES', Text::_('JSHOP_ATTRIBUTES'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_attributes" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_attributes" value="1" <?php if ($jshopConfig->admin_show_attributes) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_FREE_ATTRIBUTES')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_FREEATTRIBUTES', Text::_('JSHOP_FREE_ATTRIBUTES'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_freeattributes" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_freeattributes" value="1" <?php if ($jshopConfig->admin_show_freeattributes) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_DELIVERY_TIME')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_DELIVERY_TIME', Text::_('JSHOP_DELIVERY_TIME'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_delivery_time" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_delivery_time" value="1" <?php if ($jshopConfig->admin_show_delivery_time) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PRODUCT_VIDEOS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_VIDEO', Text::_('JSHOP_PRODUCT_VIDEOS'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_video" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_video" value="1" <?php if ($jshopConfig->admin_show_product_video) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PRODUCT_RELATED')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_RELATED', Text::_('JSHOP_PRODUCT_RELATED'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_related" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_related" value="1" <?php if ($jshopConfig->admin_show_product_related) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_FILES')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_FILES', Text::_('JSHOP_FILES'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_files" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_files" value="1" <?php if ($jshopConfig->admin_show_product_files) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_OPTIONS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_OPTIONS', Text::_('JSHOP_OPTIONS'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_options" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_options" value="1" <?php if ($jshopConfig->admin_show_product_options) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_LABEL')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_LABELS', Text::_('JSHOP_LABEL'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_labels" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_labels" value="1" <?php if ($jshopConfig->admin_show_product_labels) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PRODUCT_BUY_PRICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_BAY_PRICE', Text::_('JSHOP_PRODUCT_BUY_PRICE'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_bay_price" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_bay_price" value="1" <?php if ($jshopConfig->admin_show_product_bay_price) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_BASIC_PRICE')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_BASIC_PRICE', Text::_('JSHOP_BASIC_PRICE'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_basic_price" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_basic_price" value="1" <?php if ($jshopConfig->admin_show_product_basic_price) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_EXTRA_FIELDS')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_PRODUCT_EXTRA_FIELD', Text::_('JSHOP_EXTRA_FIELDS'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_product_extra_field" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_product_extra_field" value="1" <?php if ($jshopConfig->admin_show_product_extra_field) echo 'checked="checked"';?> />
        </div>
    </td>
</tr>
<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_PRODUCT_WEIGHT')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADMIN_SHOW_WEIGHT', Text::_('JSHOP_PRODUCT_WEIGHT'))?>
    </td>
    <td>
        <input type="hidden" name="admin_show_weight" value="0">
        <div class="form-check form-switch">
            <input role="switch" class="form-check-input" type="checkbox" name="admin_show_weight" value="1" <?php if ($jshopConfig->admin_show_weight) echo 'checked="checked"';?> />
        </div>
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