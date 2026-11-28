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
$file_upload_via_ftp = $jshopConfig->server_files_select_disable ? 0 : $jshopConfig->product_file_upload_via_ftp;
?>
<div id="product_files" class="tab-pane">
	<div class="row">
	<div class="col-12 col-lg-10 col-xxl-8">
	<?php foreach ($lists['files'] as $file) { ?>
	<div class="card card-body p-2 mb-2 rows_file_prod_<?php print $file->id ?>">
	<table class="admintable w-100">
		<?php if ($jshopConfig->product_admin_demo_file) {?>
			<tr class="rows_file_prod_<?php print $file->id ?>">
				<td class="key" style="width:250px;"><?php print Text::_('JSHOP_DEMO_FILE') ?></td>
				<td id='product_demo_<?php print $file->id ?>'>
					<?php if ($file->demo) { ?>
						<a target="_blank" class="me-3" href="<?php print $jshopConfig->demo_product_live_path . "/" . $file->demo ?>"><?php print $file->demo ?></a>
						<a class="btn btn-sm btn-danger" href="#" onclick="if (confirm('<?php print Text::_('JSHOP_DELETE') ?>')) jshopAdmin.deleteFileProduct('<?php echo $file->id ?>','demo');return false;"><?php print Text::_('JSHOP_DELETE') ?></a>
					<?php } ?>
				</td>
			</tr>
			<tr class="rows_file_prod_<?php print $file->id ?>">
				<td class="key"><?php echo Text::_('JSHOP_DESCRIPTION_DEMO_FILE') ?></td>
				<td><input type="text" class="form-control w-100" name="product_demo_descr[<?php print $file->id; ?>]" value="<?php print htmlspecialchars($file->demo_descr); ?>" /></td>
			</tr>
		<?php } ?>
		<?php if ($jshopConfig->product_admin_sale_file) {?>
			<tr class="rows_file_prod_<?php print $file->id ?>">
				<td class="key" style="width:250px;"><?php print Text::_('JSHOP_FILE_SALE') ?></td>
				<td id='product_file_<?php print $file->id ?>'>
					<?php if ($file->file) { ?>
						<a target="_blank" class="me-3" href="index.php?option=com_jshopping&controller=products&task=getfilesale&id=<?php print $file->id ?>"><?php print $file->file ?></a>
						<a class="btn btn-sm btn-danger" href="#" onclick="if (confirm('<?php print Text::_('JSHOP_DELETE') ?>')) jshopAdmin.deleteFileProduct('<?php echo $file->id ?>','file');return false;"><?php print Text::_('JSHOP_DELETE') ?></a>
					<?php } ?>
				</td>
			</tr>
			<tr class="rows_file_prod_<?php print $file->id ?>">
				<td class="key"><?php echo Text::_('JSHOP_DESCRIPTION_FILE_SALE') ?></td>
				<td><input type="text" class="form-control w-100" name="product_file_descr[<?php print $file->id; ?>]" value="<?php print htmlspecialchars($file->file_descr); ?>" /></td>
			</tr>
		<?php }?>
		<tr class="rows_file_prod_<?php print $file->id ?>">
			<td class="key"><?php echo Text::_('JSHOP_ORDERING') ?></td>
			<td><input type="text" class="form-control small3" name="product_file_sort[<?php print $file->id; ?>]" value="<?php print $file->ordering; ?>" /></td>
		</tr>
		<?php
		if (isset($file->tmp_edit_data_tr)) {
			print $file->tmp_edit_data_tr;
		}
		?>
	</table>
	</div>
	<?php } ?>

	<?php
	$sort = count($lists['files']);
	$upload_show_count = 1;
	for ($i = 0; $i < $jshopConfig->product_file_upload_count; $i++) { ?>
	<div class="product_file_upload_item card card-body p-2 mb-2<?php if ($i >= $upload_show_count){?> d-none<?php }?>">
	<table class="admintable w-100">
		<?php if ($jshopConfig->product_admin_demo_file) {?>
			<tr>
				<td class="key" style="width:250px;"><?php print Text::_('JSHOP_DEMO_FILE') ?></td>
				<td>
						<?php if ($file_upload_via_ftp != 1) { ?>
							<input type="file" class="form-control w-100" name="product_demo_file_<?php print $i; ?>" />
						<?php } ?>
						<?php if ($file_upload_via_ftp == 2) { ?>
							<div class="small text-muted my-1">- <?php echo Text::_('JSHOP_OR')?> -</div>
						<?php } ?>
						<?php if ($file_upload_via_ftp) { ?>
							<div class="input-group">
								<input type="text" class="form-control" name="product_demo_file_name_<?php print $i; ?>" title="<?php print Text::_('JSHOP_UPLOAD_FILE_VIA_FTP') ?>" placeholder="<?php print Text::_('JSHOP_UPLOAD_FILE_VIA_FTP') ?>" />
								<button type="button" class="btn btn-primary" title="<?php echo Text::_('JSHOP_FILE_SELECT')?>"
								data-bs-toggle="modal" data-bs-target="#demofilesModal" onclick="jshopAdmin.cElName=<?php echo $i?>"><span class="icon-folder-open" aria-hidden="true"></span></button>
							</div>
						<?php } ?>
				</td>
			</tr>
			<tr>
				<td class="key"><?php echo Text::_('JSHOP_DESCRIPTION_DEMO_FILE') ?></td>
				<td><input type="text" class="form-control w-100" name="product_demo_descr_<?php print $i; ?>" value="" /></td>
			</tr>
		<?php }?>
		<?php if ($jshopConfig->product_admin_sale_file) {?>
			<tr>
				<td class="key" style="width:250px;"><?php print Text::_('JSHOP_FILE_SALE') ?></td>
				<td>
						<?php if ($file_upload_via_ftp != 1) { ?>
							<input type="file" class="form-control w-100" name="product_file_<?php print $i; ?>" />
						<?php } ?>
						<?php if ($file_upload_via_ftp == 2) { ?>
							<div class="small text-muted my-1">- <?php echo Text::_('JSHOP_OR')?> -</div>
						<?php } ?>
						<?php if ($file_upload_via_ftp) { ?>
							<div class="input-group">
								<input type="text" class="form-control" name="product_file_name_<?php print $i; ?>" title="<?php print Text::_('JSHOP_UPLOAD_FILE_VIA_FTP') ?>" placeholder="<?php print Text::_('JSHOP_UPLOAD_FILE_VIA_FTP') ?>" />
								<button type="button" class="btn btn-primary" title="<?php echo Text::_('JSHOP_FILE_SELECT')?>"
								data-bs-toggle="modal" data-bs-target="#salefilesModal" onclick="jshopAdmin.cElName=<?php echo $i?>"><span class="icon-folder-open" aria-hidden="true"></span></button>
							</div>
						<?php } ?>
				</td>
			</tr>
			<tr>
				<td class="key"><?php echo Text::_('JSHOP_DESCRIPTION_FILE_SALE') ?></td>
				<td><input type="text" class="form-control w-100" name="product_file_descr_<?php print $i; ?>" value="" /></td>
			</tr>
		<?php } ?>
		<tr>
			<td class="key"><?php echo Text::_('JSHOP_ORDERING') ?></td>
			<td><input type="text" class="form-control small3" name="product_file_sort_<?php print $i; ?>" value="<?php print $sort + $i ?>" /></td>
		</tr>
		<?php
		if (isset($this->tmp_product_file_edit_data_tr[$i])) {
			print $this->tmp_product_file_edit_data_tr[$i];
		}
		?>
	</table>
	</div>
	<?php } ?>
	<?php if ($jshopConfig->product_file_upload_count > $upload_show_count){?>
	<button type="button" class="btn btn-outline-primary btn-sm" onclick="jQuery('.product_file_upload_item.d-none').first().removeClass('d-none'); if (!jQuery('.product_file_upload_item.d-none').length) jQuery(this).hide();">
		<span class="icon-plus" aria-hidden="true"></span> <?php print Text::_('JSHOP_ADD')?>
	</button>
	<?php }?>
	<?php $pkey = 'plugin_template_files';
	if ($this->$pkey) {?>
	<table class="admintable w-100">
		<?php print $this->$pkey;?>
	</table>
	<?php } ?>
	</div>
	</div>

	<div class="helpbox mt-3">
		<div class="head"><?php echo Text::_('JSHOP_ABOUT_UPLOAD_FILES') ?></div>
		<div class="text">
			<?php print sprintf(Text::_('JSHOP_SIZE_FILES_INFO'), ini_get("upload_max_filesize"), ini_get("post_max_size")); ?>
		</div>
	</div>

	<?php print HTMLHelper::_(
        'bootstrap.renderModal',
        'demofilesModal',
        array(
            'title'       => Text::_('JSHOP_FILE_SELECT'),
            'backdrop'    => 'static',
            'url'         => 'index.php?option=com_jshopping&controller=productimages&task=demofiles&tmpl=component',
            'height'      => '400px',
            'width'       => '800px',
            'bodyHeight'  => 70,
            'modalWidth'  => 80
        )
    );?>

	<?php print HTMLHelper::_(
        'bootstrap.renderModal',
        'salefilesModal',
        array(
            'title'       => Text::_('JSHOP_FILE_SELECT'),
            'backdrop'    => 'static',
            'url'         => 'index.php?option=com_jshopping&controller=productimages&task=salefiles&tmpl=component',
            'height'      => '400px',
            'width'       => '800px',
            'bodyHeight'  => 70,
            'modalWidth'  => 80
        )
    );?>
</div>