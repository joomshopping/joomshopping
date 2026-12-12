<?php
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
<div id="product_freeattribute" class="tab-pane">
   <div class="col100">
   <table class="table table-striped admintable">
   <thead>
     <tr>
       <th width="250"><?php print Text::_('JSHOP_FREE_ATTRIBUTES')?></th>
       <th></th>
     </tr>
   </thead>
   <tbody>
   <?php foreach($this->listfreeattributes as $freeattrib){?>
     <tr>
       <td class="key align-middle">
         <label for="freeattribut_<?php print $freeattrib->id?>" class="mb-0"><?php echo $freeattrib->name;?></label>
       </td>
       <td class="align-middle">
         <input type="hidden" name="freeattribut[<?php print $freeattrib->id?>]" value="0" />
         <div class="form-check form-switch mb-0">
           <input type="checkbox" class="form-check-input" role="switch" id="freeattribut_<?php print $freeattrib->id?>" name="freeattribut[<?php print $freeattrib->id?>]" value="1" <?php if (!empty($freeattrib->pactive)) echo 'checked="checked"'?> />
         </div>
       </td>
       <?php if (isset($freeattrib->ext_html)) print $freeattrib->ext_html?>
     </tr>
   <?php }?>
   <?php $pkey='plugin_template_freeattribute'; if ($this->$pkey){ print $this->$pkey;}?>
   </tbody>
   </table>
   <a class="btn btn-primary" href="index.php?option=com_jshopping&controller=freeattributes" target="_blank"><?php print Text::_('JSHOP_FREE_ATTRIBUTES')?></a>
   </div>
   <div class="clr"></div>
</div>
