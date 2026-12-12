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

$row=$this->row;
?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=shippingextprice" method="post" name="adminForm" id="adminForm">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
    <table class="admintable" width="100%" >
   	<tr>
     	<td class="key" width="30%">
       		<?php echo Text::_('JSHOP_PUBLISH')?>
     	</td>
     	<td>
            <input type="hidden" name="published" value="0" />
       		<div class="form-check form-switch">
       		    <input role="switch" class="form-check-input" type="checkbox" name="published" value="1" <?php if ($row->published) echo 'checked="checked"'?> />
       		</div>
     	</td>
   	</tr>    
   	<tr>
     	<td class="key">
       		<?php echo Text::_('JSHOP_TITLE')?>*
     	</td>
     	<td>
       		<input type="text" class="inputbox form-control" name="name" value="<?php echo $row->name?>" />
     	</td>
   	</tr>
    <tr>
         <td class="key">
               <?php echo Text::_('JSHOP_DESCRIPTION')?>
         </td>
         <td>
            <textarea class="form-control" name="description" cols="40" rows="5"><?php echo $row->description?></textarea>               
         </td>
       </tr>
    <tr>
         <td class="key">
            <?php echo Text::_('JSHOP_SHIPPINGS')?>
         </td>
         <td>
            <?php foreach($this->list_shippings as $shipping){?>
                <input type="hidden" name="shipping[<?php print $shipping->shipping_id?>]" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" role="switch" type="checkbox" name="shipping[<?php print $shipping->shipping_id?>]" id="shipping_<?php print $shipping->shipping_id?>" value="1" <?php if (!isset($this->shippings_conects[$shipping->shipping_id]) || $this->shippings_conects[$shipping->shipping_id]!=="0") print "checked"?>>
                    <label class="form-check-label" for="shipping_<?php print $shipping->shipping_id?>"><?php print $shipping->name;?></label>
                </div>
            <?php }?>
         </td>
    </tr>
    <?php        
        $row->exec->showConfigForm($row->getParams(), $row, $this);
    ?>
   <?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
</table>
</fieldset>
</div>
<div class="clr"></div>

<input type="hidden" name="task" value="" />
<input type="hidden" name="id" value="<?php echo (int)$row->id?>" />
<input type="hidden" name="params_send" value="1" />
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>