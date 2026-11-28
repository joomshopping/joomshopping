<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
$row=$this->productLabel;
?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=productlabels" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
<table class="admintable" width="100%">
	<tr>
		<td class="key">
			<?php echo Text::_('JSHOP_PUBLISH')?>
		</td>
		<td>
			<input type="hidden" name="publish" value="0">
			<div class="form-check form-switch">
			    <input role="switch" class="form-check-input" type="checkbox" name="publish" value="1" <?php if ($row->publish == 1) echo 'checked="checked"'?>>
			</div>
		</td>
	</tr>
	<?php 
		foreach($this->languages as $lang){
		$name = "name_".$lang->language;
	?>
	<tr>
		<td class="key">
			<?php echo Text::_('JSHOP_NAME')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>*
		</td>
		<td>
			<input type="text" class="inputbox form-control" name="<?php print $name?>" value="<?php echo $row->$name;?>" />
		</td>
	</tr>
	<?php } ?>
	<tr>
		<td class="key"><?php print Text::_('JSHOP_IMAGE')?></td>
		<td>
			<?php if ($row->image) {?>
				<div id="image_block">
					<div><img src="<?php echo $this->config->image_labels_live_path."/".$row->image?>" alt=""/></div>
					<div style="padding-bottom:5px;" class="link_delete_foto">
                        <a class="btn btn-micro btn-danger" href="#" onclick="if (confirm('<?php print Text::_('JSHOP_DELETE_IMAGE')?>')) jshopAdmin.deleteFotoLabel('<?php echo $row->id?>');return false;">
                            <?php print Text::_('JSHOP_DELETE_IMAGE')?>
                        </a>
                    </div>
				</div>
			<?php }?>    
			<input type="file" name="image" />
		</td>
	</tr>
	<?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>    
</table>
</fieldset>
</div>
<div class="clr"></div>
 
<input type="hidden" name="old_image" value="<?php print $row->image;?>" />
<input type="hidden" name="task" value="" />
<input type="hidden" name="f-id" value="<?php echo (int)$row->id?>" />
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>