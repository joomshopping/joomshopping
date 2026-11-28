<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.0 27.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
$jshopConfig = JSFactory::getConfig();
HTMLHelper::_('bootstrap.tooltip');
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuConfigs('image');?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=config" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<input type="hidden" name="task" value="">
<input type="hidden" name="tab" value="3">

<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_IMAGE_VIDEO_PARAMETERS')?></h3>
<div class="card-body">    
<table class="admintable table-striped">
  <tr>
    <td class="key" style="width:200px;">
      <?php echo Text::_('JSHOP_IMAGE_CATEGORY_WIDTH')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_CATEGORY_WIDTH', Text::_('JSHOP_IMAGE_CATEGORY_WIDTH'))?>
    </td>
    <td>
      <input type="text" name="image_category_width" class = "form-control" id="image_category_width" value ="<?php echo $jshopConfig->image_category_width?>" />
    </td>
    <td>
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_CATEGORY_HEIGHT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_CATEGORY_HEIGHT', Text::_('JSHOP_IMAGE_CATEGORY_HEIGHT'))?>
    </td>
    <td>
      <input type="text" name="image_category_height" class = "form-control" id="image_category_height" value ="<?php echo $jshopConfig->image_category_height?>" />
    </td>
    <td>
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_CATEGORY_SAVE_FULL')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_CATEGORY_SAVE_FULL', Text::_('JSHOP_IMAGE_CATEGORY_SAVE_FULL'))?>
    </td>
    <td>
      <input type="hidden" name="image_category_save_full" value="0">
      <div class="form-check form-switch">
        <input role="switch" type="checkbox" name="image_category_save_full" class="form-check-input" id="image_category_save_full" value="1" <?php if ($jshopConfig->image_category_save_full) echo 'checked="checked"';?> />
      </div>
    </td>
    <td>
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_MANUFACTURER_SAVE_FULL')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_MANUFACTURER_SAVE_FULL', Text::_('JSHOP_IMAGE_MANUFACTURER_SAVE_FULL'))?>
    </td>
    <td>
      <input type="hidden" name="image_manufacturer_save_full" value="0">
      <div class="form-check form-switch">
        <input role="switch" type="checkbox" name="image_manufacturer_save_full" class="form-check-input" id="image_manufacturer_save_full" value="1" <?php if ($jshopConfig->image_manufacturer_save_full) echo 'checked="checked"';?> />
      </div>
    </td>
    <td>
    </td>
  </tr>
  <tr><td></td></tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_THUMB_WIDTH')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_WIDTH', Text::_('JSHOP_IMAGE_PRODUCT_THUMB_WIDTH'))?>
    </td>
    <td>
      <input type="text" name="image_product_width" class = "form-control" id="image_product_width" value ="<?php echo $jshopConfig->image_product_width?>" />
    </td>
    <td>
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_THUMB_HEIGHT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_HEIGHT', Text::_('JSHOP_IMAGE_PRODUCT_THUMB_HEIGHT'))?>
    </td>
    <td>
      <input type="text" name="image_product_height" class = "form-control" id="image_product_height" value ="<?php echo $jshopConfig->image_product_height?>" />
    </td>
  </tr>
  <tr><td></td></tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_FULL_WIDTH')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_FULL_WIDTH', Text::_('JSHOP_IMAGE_PRODUCT_FULL_WIDTH'))?>
    </td>
    <td>
      <input type="text" name="image_product_full_width" class = "form-control" id="image_product_full_width" value ="<?php echo $jshopConfig->image_product_full_width?>" />
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_FULL_HEIGHT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_FULL_HEIGHT', Text::_('JSHOP_IMAGE_PRODUCT_FULL_HEIGHT'))?>
    </td>
    <td>
      <input type="text" name="image_product_full_height" class = "form-control" id="image_product_full_height" value ="<?php echo $jshopConfig->image_product_full_height?>" />
    </td>
    <td>
    </td>
  </tr>
  <tr><td></td></tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_ORIGINAL_WIDTH')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_ORIGINAL_WIDTH', Text::_('JSHOP_IMAGE_PRODUCT_ORIGINAL_WIDTH'))?>
    </td>
    <td>
      <input type="text" name="image_product_original_width" class = "form-control" value="<?php echo $jshopConfig->image_product_original_width?>" />
    </td>
  </tr>
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_PRODUCT_ORIGINAL_HEIGHT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_PRODUCT_ORIGINAL_HEIGHT', Text::_('JSHOP_IMAGE_PRODUCT_ORIGINAL_HEIGHT'))?>
    </td>
    <td>
      <input type="text" name="image_product_original_height" class = "form-control" value="<?php echo $jshopConfig->image_product_original_height?>" />
    </td>
    <td>
    </td>
  </tr>  
  <tr>
    <td class="key">
      <?php echo Text::_('JSHOP_IMAGE_RESIZE_TYPE')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_RESIZE_TYPE', Text::_('JSHOP_IMAGE_RESIZE_TYPE'))?>
    </td>
    <td>
      <?php print $this->select_resize_type;?>
    </td>
    <td>
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_OC_image_quality')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_QUALITY', Text::_('JSHOP_OC_image_quality'))?>
    </td>
    <td>
        <input type="text" name="image_quality" class = "form-control" value ="<?php echo $jshopConfig->image_quality?>" />
    </td>
</tr>

<tr>
    <td class="key">
        <?php echo Text::_('JSHOP_OC_image_fill_color')?>
        <?php print HelperAdmin::helpPopup('JSHOP_HELP_IMAGE_FILL_COLOR', Text::_('JSHOP_OC_image_fill_color'))?>
    </td>
    <td>
      <?php print $this->image_fill_colors;?>
    </td>
</tr>
<?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
</table>
</div>
</div>


<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_PRODUCT_VIDEOS')?></h3>
<div class="card-body">    
<table class="admintable table-striped">
<tr>
    <td class="key" style="width:200px;">
      <?php echo Text::_('JSHOP_VIDEO_PRODUCT_WIDTH')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_VIDEO_PRODUCT_WIDTH', Text::_('JSHOP_VIDEO_PRODUCT_WIDTH'))?>
    </td>
    <td>
      <input type="text" name="video_product_width" class = "form-control" value ="<?php echo $jshopConfig->video_product_width?>" />      
    </td>
</tr>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_VIDEO_PRODUCT_HEIGHT')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_VIDEO_PRODUCT_HEIGHT', Text::_('JSHOP_VIDEO_PRODUCT_HEIGHT'))?>
    </td>
    <td>
      <input type="text" name="video_product_height" class = "form-control" value ="<?php echo $jshopConfig->video_product_height?>" />
    </td>    
</tr>
<tr>
    <td class="key">
      <?php echo Text::_('JSHOP_VIDEO_HTML5_TYPE')?>
      <?php print HelperAdmin::helpPopup('JSHOP_HELP_VIDEO_HTML5_TYPE', Text::_('JSHOP_VIDEO_HTML5_TYPE'))?>
    </td>
    <td>
      <input type="text" name="video_html5_type" class = "form-control" value ="<?php echo $jshopConfig->video_html5_type?>" />
    </td>    
</tr>

<?php $pkey="etemplatevar2";if (isset($this->$pkey)){print $this->$pkey;}?>
</table>
</div>
</div>

<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>
</div>