<?php
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\HTML\HTMLHelper;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

?>
<script type="text/javascript">
	jshopAdmin.JSHOP_IMAGE_SELECT = "<?php echo Text::_('JSHOP_IMAGE_SELECT')?>";
</script>

<div id="product_images_tab" class="tab-pane <?php if ($this->product->parent_id!=0 && !isset($this->ptab_descr)){?>active<?php }?>">
    <div class="product_image_list gap-2 mb-3">
    <?php
    $i=0;      
    if (count($lists['images']))
    foreach($lists['images'] as $image){
    ?>          
        <div class="product_image_list_item border rounded bg-white shadow-sm p-2" id="foto_product_<?php print $image->image_id?>">
            <div class="mb-1"><input type="text" class="form-control middle2" name="old_image_descr[<?php print $image->image_id?>]" placeholder="<?php print Text::_('JSHOP_IMG_ALT')?>" title="<?php print Text::_('JSHOP_IMG_ALT')?>" value="<?php print htmlspecialchars($image->name);?>" ></div>
            <?php if ($jshopConfig->product_img_seo) {?>
            <div class="mb-1"><input type="text" class="form-control middle2" name="old_image_title[<?php print $image->image_id?>]" placeholder="<?php print Text::_('JSHOP_TITLE')?>" title="<?php print Text::_('JSHOP_TITLE')?>" value="<?php print htmlspecialchars($image->title);?>" ></div>
            <div class="mb-1"><input type="text" class="form-control middle2" name="old_image_name[<?php print $image->image_id?>]" placeholder="<?php print Text::_('JSHOP_IMG_NAME')?>" title="<?php print Text::_('JSHOP_IMG_NAME')?>"></div>
            <?php } ?>
            <div class="image_block">
                <a target="_blank" href="<?php echo Helper::getPatchProductImage($image->image_name, 'full', 1)?>">
                <img src="<?php echo Helper::getPatchProductImage($image->image_name, 'thumb', 1)?>">
                </a>
            </div>
            <?php print Text::_('JSHOP_ORDERING')?>: <input type="text" class = "form-control small form-control-inline" name="old_image_ordering[<?php print $image->image_id?>]" value="<?php print $image->ordering;?>" class="small" />
            <div style="height:3px;"></div>
            <div class="form-check d-inline-block text-start">
                <input class="form-check-input" type="radio" name="set_main_image" id="set_main_image_<?php echo $image->image_id?>" value="<?php echo $image->image_id?>" <?php if ($row->image == $image->image_name) echo 'checked="checked"';?>/>
                <label class="form-check-label" for="set_main_image_<?php echo $image->image_id?>"><?php echo Text::_('JSHOP_SET_MAIN_IMAGE')?></label>
            </div>
  			<?php if (isset($image->tmp_data_img)) print $image->tmp_data_img?>
            <div class="link_delete_foto">
                <?php if ($jshopConfig->use_extend_attribute_data && count($lists['list_attribs_active'])){?>
                <a class="btn btn-sm btn-primary" href="#" onclick="jshopAdmin.productImageAttrPopoup('<?php echo $image->image_id?>');return false;">
                    <?php print Text::_('JSHOP_ATTRIBUTES')?>
                </a>
                <input type="hidden" name="old_image_attrs[<?php print $image->image_id?>]" value="<?php print ($image->attrs);?>" >
                <?php } ?>
                <a class="btn btn-sm btn-danger" href="#" onclick="if (confirm('<?php print Text::_('JSHOP_DELETE_IMAGE')?>')) jshopAdmin.deleteFotoProduct('<?php echo $image->image_id?>');return false;">
                    <?php print Text::_('JSHOP_DELETE')?>
                </a>
            </div>
        </div>
    <?php } ?>
   </div>
   <div style="height:10px;"></div>
   <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4 col-xxl-3 jshop_image_upload">
            <fieldset class="adminform card card-body h-100">
            <legend><?php echo Text::_('JSHOP_UPLOAD_IMAGE')?></legend>
            <div style="height:4px;"></div>
            <?php $upload_show_count = 3;?>
            <?php for($i=0; $i < $jshopConfig->product_image_upload_count; $i++){?>
            <div class="product_image_upload_item card card-body p-2 mb-2<?php if ($i >= $upload_show_count){?> d-none<?php }?>">
                <div class="mb-1">
                    <input type="text" class="form-control w-100" name="product_image_descr_<?php print $i;?>" placeholder="<?php print Text::_('JSHOP_IMG_ALT')?>" title="<?php print Text::_('JSHOP_IMG_ALT')?>">
                </div>
                <?php if ($jshopConfig->product_img_seo) {?>
                <div class="mb-1">
                    <input type="text" class="form-control w-100" name="product_image_title_<?php print $i;?>" placeholder="<?php print Text::_('JSHOP_TITLE')?>" title="<?php print Text::_('JSHOP_TITLE')?>">
                </div>
                <div class="mb-1 product_img_name">
                    <input type="text" class="form-control w-100" name="product_image_name_<?php print $i;?>" placeholder="<?php print Text::_('JSHOP_IMG_NAME')?>" title="<?php print Text::_('JSHOP_IMG_NAME')?>">
                </div>
                <?php } ?>
                <div class="product_file_image mb-1">
                    <input type="file" class="product_image form-control w-100" name="product_image_<?php print $i;?>">
                </div>
                <div class="product_folder_image mb-1" style="display:none;">
                    <div class="input-group">
                        <input type="text" class="form-control" name="product_folder_image_<?php print $i;?>" >
                        <button type="button" name="select_image_<?php print $i;?>" class="btn btn-primary" title="<?php echo Text::_('JSHOP_IMAGE_SELECT')?>"
                        data-bs-toggle="modal" data-bs-target="#aModal" onclick="jshopAdmin.cElName=<?php echo $i?>"><span class="icon-folder-open" aria-hidden="true"></span></button>
                    </div>
                </div>
                <div class="form-check form-switch mb-0">
                    <input type="checkbox" class="form-check-input" role="switch" value="1" name="image_from_folder_<?php print $i;?>" id="image_from_folder_<?php print $i;?>" onclick="jshopAdmin.changeProductField(this);">
                    <label class="form-check-label" for="image_from_folder_<?php print $i;?>">
                        <?php print Text::_('JSHOP_IMAGE_SELECT')?>
                    </label>
                </div>
                <?php 
                if (isset($this->plugin_template_images_load)){
                    print $this->plugin_template_images_load[$i];
                }
                ?>
            </div>
            <?php } ?>
            <?php if ($jshopConfig->product_image_upload_count > $upload_show_count){?>
            <button type="button" class="btn btn-outline-primary btn-sm align-self-start" id="product_image_upload_more" onclick="jQuery('.product_image_upload_item.d-none').first().removeClass('d-none'); if (!jQuery('.product_image_upload_item.d-none').length) jQuery(this).hide();">
                <span class="icon-plus" aria-hidden="true"></span> <?php print Text::_('JSHOP_ADD')?>
            </button>
            <?php }?>
            </fieldset>
        </div>
        
        <div class="col-12 col-sm-6 col-md-auto jshop_image_size">
            <fieldset class="adminform card card-body h-100">
            <legend><?php echo Text::_('JSHOP_IMAGE_THUMB_SIZE')?></legend>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_im_product" id="size_1" checked="checked" onclick="jshopAdmin.setDefaultSize(<?php echo $jshopConfig->image_product_width; ?>,<?php echo $jshopConfig->image_product_height; ?>, 'product')" value="1" />
                    <label class="form-check-label" for="size_1"><?php echo Text::_('JSHOP_IMAGE_SIZE_1')?></label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_im_product" value="3" id="size_3" onclick="jshopAdmin.setOriginalSize('product')" value="3"/>
                    <label class="form-check-label" for="size_3"><?php echo Text::_('JSHOP_IMAGE_SIZE_3')?></label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_im_product" id="size_2" onclick="jshopAdmin.setManualSize('product')" value="2" />
                    <label class="form-check-label" for="size_2"><?php echo Text::_('JSHOP_IMAGE_SIZE_2')?></label>
                    <?php echo HelperAdmin::tooltip(Text::_('JSHOP_IMAGE_SIZE_INFO'))?>
                </div>
                <div class="key1"><?php echo Text::_('JSHOP_IMAGE_WIDTH')?></div>
                <div class="value1"><input type="text" class = "form-control" id="product_width_image" name="product_width_image" value="<?php echo $jshopConfig->image_product_width?>" disabled="disabled" /></div>
                <div class="key1"><?php echo Text::_('JSHOP_IMAGE_HEIGHT')?></div>
                <div class="value1"><input type="text" class = "form-control" id="product_height_image" name="product_height_image" value="<?php echo $jshopConfig->image_product_height?>" disabled="disabled" /></div>
            </fieldset>
        </div>

        <div class="col-12 col-sm-6 col-md-auto jshop_image_size">
            <fieldset class="adminform card card-body h-100">
            <legend><?php echo Text::_('JSHOP_IMAGE_SIZE')?></legend>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_full_product" id="size_full_1" onclick="jshopAdmin.setDefaultSize(<?php echo $jshopConfig->image_product_full_width; ?>,<?php echo $jshopConfig->image_product_full_height; ?>, 'product_full')" value="1" checked="checked" />
                    <label class="form-check-label" for="size_full_1"><?php echo Text::_('JSHOP_IMAGE_SIZE_1')?></label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_full_product" id="size_full_3" onclick="jshopAdmin.setFullOriginalSize('product_full')" value="3" />
                    <label class="form-check-label" for="size_full_3"><?php echo Text::_('JSHOP_IMAGE_SIZE_3')?></label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="size_full_product" id="size_full_2" onclick="jshopAdmin.setFullManualSize('product_full')" value="2"/>
                    <label class="form-check-label" for="size_full_2"><?php echo Text::_('JSHOP_IMAGE_SIZE_2')?></label>
                    <?php echo HelperAdmin::tooltip(Text::_('JSHOP_IMAGE_SIZE_INFO'))?>
                </div>
                <div class="key1"><?php echo Text::_('JSHOP_IMAGE_WIDTH')?></div>
                <div class="value1"><input type="text" class = "form-control" id="product_full_width_image" name="product_full_width_image" value="<?php echo $jshopConfig->image_product_full_width; ?>" disabled="disabled" /></div>
                <div class="key1"><?php echo Text::_('JSHOP_IMAGE_HEIGHT')?></div>
                <div class="value1"><input type="text" class = "form-control" id="product_full_height_image" name="product_full_height_image" value="<?php echo $jshopConfig->image_product_full_height; ?>" disabled="disabled" /></div>
            </fieldset>
        </div>
    </div>
    
    <?php $pkey='plugin_template_images'; if ($this->$pkey){ print $this->$pkey;}?>
    <br/>
    <div class="helpbox">
        <div class="head"><?php echo Text::_('JSHOP_ABOUT_UPLOAD_FILES')?></div>
        <div class="text">
            <?php print Text::_('JSHOP_IMAGE_UPLOAD_EXT_INFO')?><br/>
            <?php print sprintf(Text::_('JSHOP_SIZE_FILES_INFO'), ini_get("upload_max_filesize"), ini_get("post_max_size"));?>
        </div>
    </div>

    <?php print HTMLHelper::_(
        'bootstrap.renderModal',
        'aModal',
        array(
            'title'       => Text::_('JSHOP_IMAGE_SELECT'),
            'backdrop'    => 'static',
            'url'         => 'index.php?option=com_jshopping&controller=productimages&task=display&tmpl=component',
            'height'      => '400px',
            'width'       => '800px',
            'bodyHeight'  => 70,
            'modalWidth'  => 80
        )
    );?>

    <?php
    if ($jshopConfig->use_extend_attribute_data){
        print HTMLHelper::_(
            'bootstrap.renderModal',
            'image_attr_popup',
            array(
                'modal-dialog-scrollable' => true,
                'title'       => Text::_('JSHOP_IMAGE')." / ".Text::_('JSHOP_ATTRIBUTES'),            
                'footer'      => '<button type="button" class="btn btn-primary btn-save">'.Text::_('JAPPLY').'</button>',
            ),
            $this->loadTemplate($this->_image_attr_popup ?? 'image_attr_popup')
        );
    }
    ?>

</div>