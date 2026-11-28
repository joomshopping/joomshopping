<?php

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
?>
<div id="product_videos" class="tab-pane">
   <?php if (count($lists['videos'])){?>
   <div class="product_image_list gap-2 mb-3">
    <?php foreach ($lists['videos'] as $video){ 
		if (!$video->video_preview) $video->video_preview="video.gif";
		$show_video_code=($video->video_code != '') ? 1 : 0;
    ?>
        <div class="product_image_list_item border rounded bg-white shadow-sm p-2" id="video_product_<?php print $video->video_id?>">
            <div class="image_block">
				<?php if ($show_video_code) { ?>
				<a target="_blank" href="index.php?option=com_jshopping&controller=products&task=getvideocode&video_id=<?php print $video->video_id?>">
				<?php } else { ?>
                <a target="_blank" href="<?php echo $jshopConfig->video_product_live_path."/".$video->video_name;?>">
				<?php } ?>
                    <img width="80" src="<?php echo $jshopConfig->video_product_live_path."/".$video->video_preview ?>" border="0" />
                </a>
            </div>
            <div class="link_delete_foto">
                <a class="btn btn-sm btn-danger" href="#" onclick="if (confirm('<?php print Text::_('JSHOP_DELETE_VIDEO')?>')) jshopAdmin.deleteVideoProduct('<?php echo $video->video_id?>');return false;">
                    <?php print Text::_('JSHOP_DELETE_VIDEO')?>
                </a>
            </div>
        </div>
    <?php } ?>
   </div>
   <?php } ?>
    <div class="row">
    <div class="col-12 col-md-8 col-lg-6 col-xxl-5">
    <?php $upload_show_count = 1;?>
    <?php for ($i=0; $i < $jshopConfig->product_video_upload_count; $i++){?>
    <div class="product_video_upload_item card card-body p-2 mb-2<?php if ($i >= $upload_show_count){?> d-none<?php }?>">
    <table class="admintable w-100">
        <tr>
            <td class="key" style="width:200px;">
                <?php print Text::_('JSHOP_UPLOAD_VIDEO')?>
            </td>
            <td>
                <div class="pvf_file">
                    <input type="file" class="form-control w-100" name="product_video_<?php print $i;?>" />
                </div>
                <?php if ($jshopConfig->show_insert_code_in_product_video) { ?>
                    <div class="mt-1 pvf_code">
                        <textarea rows="5" cols="22" class="form-control w-100" name="product_video_code_<?php print $i;?>" style="display: none;"></textarea>
                        <div class="form-check form-switch pt-1 mb-0">
                            <input type="checkbox" class="form-check-input" role="switch" id="product_video_code_check_<?php print $i;?>" onclick="jshopAdmin.changeVideoFileField(this, 'code');">
                            <label class="form-check-label" for="product_video_code_check_<?php print $i;?>"><?php print Text::_('JSHOP_INSERT_CODE')?></label>
                        </div>
                    </div>
                <?php } ?>
                <div class="mt-1 pvf_sel">
                    <div class="product_folder_video mb-1" style="display:none;">
                        <div class="input-group">
                            <input type="text" class="form-control" name="product_folder_video_<?php print $i;?>" >
                            <button type="button" class="btn btn-primary" title="<?php echo Text::_('JSHOP_VIDEO_SELECT')?>"
                            data-bs-toggle="modal" data-bs-target="#videosModal" onclick="jshopAdmin.cElName=<?php echo $i?>"><span class="icon-folder-open" aria-hidden="true"></span></button>
                        </div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="checkbox" class="form-check-input" role="switch" id="product_video_folder_check_<?php print $i;?>" onclick="jshopAdmin.changeVideoFileField(this, 'folder');">
                        <label class="form-check-label" for="product_video_folder_check_<?php print $i;?>"><?php print Text::_('JSHOP_VIDEO_SELECT')?></label>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td class="key"><?php print Text::_('JSHOP_UPLOAD_VIDEO_IMAGE')?></td>
            <td><input type="file" class="form-control w-100" name="product_video_preview_<?php print $i;?>" /></td>
        </tr>
    </table>
    </div>
    <?php }?>
    <?php if ($jshopConfig->product_video_upload_count > $upload_show_count){?>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="jQuery('.product_video_upload_item.d-none').first().removeClass('d-none'); if (!jQuery('.product_video_upload_item.d-none').length) jQuery(this).hide();">
        <span class="icon-plus" aria-hidden="true"></span> <?php print Text::_('JSHOP_ADD')?>
    </button>
    <?php }?>
	<?php if ($jshopConfig->show_insert_code_in_product_video) { ?>
	<script type="text/javascript">
		jshopAdmin.updateAllVideoFileField();
	</script>
	<?php } ?>
    </div>
    </div>
    <div class="clr"></div>
    <br/>
    <?php $pkey='plugin_template_video'; if ($this->$pkey){ print $this->$pkey;}?>
    <div class="helpbox">
        <div class="head"><?php echo Text::_('JSHOP_ABOUT_UPLOAD_FILES')?></div>
        <div class="text">
            <?php print sprintf(Text::_('JSHOP_SIZE_FILES_INFO'), ini_get("upload_max_filesize"), ini_get("post_max_size"));?>
        </div>
    </div>

    <?php print HTMLHelper::_(
        'bootstrap.renderModal',
        'videosModal',
        array(
            'title'       => Text::_('JSHOP_VIDEO_SELECT'),
            'backdrop'    => 'static',
            'url'         => 'index.php?option=com_jshopping&controller=productimages&task=videos&tmpl=component',
            'height'      => '400px',
            'width'       => '800px',
            'bodyHeight'  => 70,
            'modalWidth'  => 80
        )
    );?>
</div>