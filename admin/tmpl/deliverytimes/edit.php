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

$row=$this->deliveryTimes; 
$edit=$this->edit; 
?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=deliverytimes" method="post" name="adminForm" id="adminForm">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
<table class="admintable" width="100%" >
   <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_PUBLISH')?>
     </td>
     <td>
       <input type="hidden" name="publish" value="<?php print ($row->publish == -1) ? -1 : 0?>" />
       <div class="form-check form-switch">
           <input role="switch" type="checkbox" class="form-check-input" name="publish" value="1" <?php if ($row->publish == 1) echo 'checked="checked"'?> />
       </div>
     </td>
   </tr>
   <?php
   foreach($this->languages as $lang){
   $field="name_".$lang->language;
   ?>
   <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_TITLE')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>*
     </td>
     <td>
       <input type="text" class="inputbox form-control" id="<?php print $field;?>" name="<?php print $field;?>" value="<?php echo $row->$field;?>" />
     </td>
   </tr>
   <?php }?>
   <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_MIN_DAYS')?>
     </td>
     <td>
       <input type="text" class="inputbox form-control" name="min_days" value="<?php echo $row->min_days?>" />
     </td>
   </tr>
   <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_DAYS')?>*
     </td>
     <td>
       <input type="text" class="inputbox form-control" name="days" value="<?php echo $row->days?>" />
     </td>
   </tr>   
   <?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
</table>
</fieldset>
</div>
<div class="clr"></div>
 
<input type="hidden" name="task" value="" />
<input type="hidden" name="f-id" value="<?php echo (int)$row->id?>" />
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>