<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
* @version      5.11.1 03.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
$row=$this->product;
$lists=$this->lists;
$tax_value=$this->tax_value;
$jshopConfig=JSFactory::getConfig();
$currency = $this->currency;

$dispatcher = Factory::getApplication();
?>
<div class="jshop_edit product_edit">
<script type="text/javascript">jshopAdmin.lang_delete="<?php print Text::_('JSHOP_DELETE')?>";</script>
<form action="index.php?option=com_jshopping&controller=products" method="post" enctype="multipart/form-data" name="adminForm" id="adminForm">
<?php print $this->tmp_html_start ?? '';?>
<?php echo HTMLHelper::_('form.token');?>
<ul class="joomla-tabs nav nav-tabs">
    <?php if ($this->product->parent_id==0 || isset($this->ptab_descr)){?>
    <?php $i=0; foreach($this->languages as $lang){ $i++;?>
        <li class="nav-item">
            <a class="nav-link <?php if ($i==1){?>active<?php }?>" href="#<?php print $lang->language.'-page'?>" data-toggle="tab">
                <?php echo Text::_('JSHOP_DESCRIPTION')?><?php if ($this->multilang){?> (<?php print $lang->lang?>)<img class="tab_image" src="components/com_jshopping/images/flags/<?php print $lang->lang?>.gif" /><?php }?>
            </a>
        </li>
    <?php }?>
    <?php }?>
    <?php if ($this->product->parent_id==0 || isset($this->ptab_info)){?>
    <li class="nav-item"><a class="nav-link" href="#main-page" data-toggle="tab"><?php echo Text::_('JSHOP_INFO_PRODUCT')?></a></li>
    <?php }?>
    <?php if ($this->product->parent_id==0){
        $dispatcher->triggerEvent('onDisplayProductEditTabsTab', array(&$row, &$lists, &$tax_value));
    }?>
    <?php if ($jshopConfig->admin_show_attributes && ($this->product->parent_id==0  || isset($this->ptab_attr))){?>
        <li class="nav-item"><a href="#attribs-page" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_ATTRIBUTES')?></a></li>
    <?php }?>
    <?php if ($jshopConfig->admin_show_freeattributes && ($this->product->parent_id==0 || isset($this->ptab_free_attr))){?>
        <li class="nav-item"><a href="#product_freeattribute" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_FREE_ATTRIBUTES')?></a></li>
    <?php }?>
    <li class="nav-item"><a href="#product_images_tab" class = "nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_PRODUCT_IMAGES')?></a></li>
    <?php if ($jshopConfig->admin_show_product_video && ($this->product->parent_id==0 || isset($this->ptab_video))){?>
        <li class="nav-item"><a href="#product_videos" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_PRODUCT_VIDEOS')?></a></li>
    <?php }?>
    <?php if ($jshopConfig->admin_show_product_related && ($this->product->parent_id==0 || isset($this->ptab_related))){?>
        <li class="nav-item"><a href="#product_related" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_PRODUCT_RELATED')?></a></li>
    <?php }?>
    <?php if ($jshopConfig->admin_show_product_files){?>
        <li class="nav-item"><a href="#product_files" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_FILES')?></a></li>
    <?php }?>
    <?php if ($jshopConfig->admin_show_product_extra_field && ($this->product->parent_id==0 || isset($this->ptab_extra_field))){?>
        <li class="nav-item"><a href="#product_extra_fields" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_EXTRA_FIELDS')?></a></li>
    <?php }?>
    <?php if ($jshopConfig->admin_show_product_options && ($this->product->parent_id==0 || isset($this->ptab_options))){?>
        <li class="nav-item"><a href="#product_options" class="nav-link" data-toggle="tab"><?php echo Text::_('JSHOP_OPTIONS')?></a></li>
    <?php }?>
	<?php if ($this->product->parent_id==0){
       $dispatcher->triggerEvent('onDisplayProductEditTabsEndTab', array(&$row, &$lists, &$tax_value));	
    }else{
		$dispatcher->triggerEvent('onDisplayExtAttributProductEditTabsEndTab', array(&$row, &$lists, &$tax_value));	
	}?>
</ul>
<div id="editdata-document" class="tab-content">
<?php
	$pane = null;
	if ($this->product->parent_id==0 || isset($this->ptab_descr)){
        include(dirname(__FILE__)."/description.php");
     }
     if ($this->product->parent_id==0 || isset($this->ptab_info)){
        include(dirname(__FILE__)."/info.php");
     }
	if ($this->product->parent_id==0){
	   $dispatcher->triggerEvent('onDisplayProductEditTabs', array(&$pane, &$row, &$lists, &$tax_value, &$currency));
	}
	if ($jshopConfig->admin_show_attributes && ($this->product->parent_id==0 || isset($this->ptab_attr))){
		include(dirname(__FILE__)."/attribute.php");
	}
	if ($jshopConfig->admin_show_freeattributes && ($this->product->parent_id==0 || isset($this->ptab_free_attr))){
		include(dirname(__FILE__)."/freeattribute.php");
	}
	include(dirname(__FILE__)."/images.php");
	if ($jshopConfig->admin_show_product_video && ($this->product->parent_id==0 || isset($this->ptab_video))){
		include(dirname(__FILE__)."/videos.php");
	}
	if ($jshopConfig->admin_show_product_related && ($this->product->parent_id==0 || isset($this->ptab_related))){
		include(dirname(__FILE__)."/related.php");
	}
	if ($jshopConfig->admin_show_product_files) {
		include(dirname(__FILE__)."/files.php");
	}
	if ($jshopConfig->admin_show_product_extra_field && ($this->product->parent_id==0 || isset($this->ptab_extra_field))){
		include(dirname(__FILE__)."/extrafields.php");
	}
	if ($jshopConfig->admin_show_product_options && ($this->product->parent_id==0 || isset($this->ptab_options))){
		include(dirname(__FILE__)."/options.php");
	}
	if ($this->product->parent_id==0){
		$dispatcher->triggerEvent('onDisplayProductEditTabsEnd', array(&$pane, &$row, &$lists, &$tax_value, &$currency));
	}else{
		$dispatcher->triggerEvent('onDisplayExtAttributProductEditTabsEnd', array(&$pane, &$row, &$lists, &$tax_value, &$currency));
	}
?>
</div>
<input type="hidden" name="task" value="save" />
<input type="hidden" name="current_cat" value="<?php echo Factory::getApplication()->input->getVar('current_cat', 0)?>" />
<input type="hidden" name="product_id" value="<?php echo (int)$row->product_id?>" />
<input type="hidden" name="parent_id" value="<?php echo (int)$row->parent_id?>" />
<?php print $this->tmp_html_end ?? '';?>
</form>
</div>

<script type="text/javascript">
jshopAdmin.product_price_precision=<?php print intval($jshopConfig->product_price_precision)?>;
Joomla.submitbutton=function(task){
    if (task=='save' || task=='apply'){
        if (jshop.isEmpty(jQuery('#product_width_image').val()) && jshop.isEmpty(jQuery('#product_height_image'))){
           alert('<?php echo Text::_('JSHOP_WRITE_SIZE_BAD')?>');
           return false;
        }
    }
    Joomla.submitform(task, document.getElementById('adminForm'));
}
 
jshopAdmin.showHideAddPrice = function(){
    if (jQuery('#product_is_add_price').prop('checked')){
        jQuery('#tr_add_price').show();
    }else{
        jQuery('#tr_add_price').hide();
    }    
}
jshopAdmin.showHideAddPrice();
jshopAdmin.reloadDisplayProductExtraGroup();
<?php if ($jshopConfig->product_use_main_category_id) {?>
jshopAdmin.reloadSelectMainCategory(jQuery('select#category_id'));
<?php }?>
jshopAdmin.productEditFormLoaded();
</script>