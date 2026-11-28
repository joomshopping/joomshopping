<?php
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$row=$this->tax;
$edit=$this->edit;
?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=taxes" method="post"name="adminForm" id="adminForm">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
<table width="100%" class="admintable">
   <tr>
     <td class="key" style="width:250px;">
       <?php echo Text::_('JSHOP_PUBLISH')?>
     </td>
     <td>
       <input type="hidden" name="publish" value="<?php print ($row->publish == -1) ? -1 : 0?>" />
       <div class="form-check form-switch">
           <input role="switch" type="checkbox" class="form-check-input" name="publish" value="1" <?php if ($row->publish == 1) echo 'checked="checked"'?> />
       </div>
     </td>
   </tr>
   <tr>
     <td class="key" style="width:250px;">
       <?php echo Text::_('JSHOP_TITLE')?>*
     </td>
     <td>
       <input type="text" class="inputbox form-control" id="tax_name" name="tax_name" value="<?php echo $row->tax_name;?>" />
     </td>
   </tr>
   <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_VALUE')?>*
     </td>
     <td>
       <input type="text" class="inputbox form-control" id="tax_value" name="tax_value" value="<?php echo $row->tax_value;?>" /> %
       <?php echo HelperAdmin::tooltip(Text::_('JSHOP_VALUE_TAX_INFO'));?>
     </td>
   </tr>
   <?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
 </table>
</fieldset>
</div>
<div class="clr"></div>

<input type="hidden" name="task" value="<?php echo Factory::getApplication()->input->getVar('task')?>" />
<input type="hidden" name="edit" value="<?php echo $edit;?>" />
<?php if ($edit) {?>
<input type="hidden" name="tax_id" value="<?php echo (int)$row->tax_id?>" />
<?php }?>
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
<script type="text/javascript">
Joomla.submitbutton=function(task){
     if (task == 'save' || task == 'apply'){
         var taxValue=jQuery('#tax_value').val();
         if (isNaN(taxValue)){
           alert ('<?php echo Text::_('JSHOP_WRITE_TAX_NO_VALID')?>');
           return 0;
         } else if (taxValue < 0 || taxValue >= 100){
           alert ('<?php echo Text::_('JSHOP_WRITE_TAX_BIG_LESS')?>');
           return 0;
         }
     }
     Joomla.submitform(task);
 }
</script>
</div>