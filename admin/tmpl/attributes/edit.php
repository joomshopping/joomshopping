<?php
use Joomla\CMS\Language\Text;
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
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=attributes" method="post" name="adminForm" id="adminForm" enctype = "multipart/form-data">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
<table class="admintable" width="100%" >
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_PUBLISH') ?>
        </td>
        <td>
            <?php if ($this->attribut->publish < 0){?>
                <input type="hidden" name="publish" value="-1"><?php echo Text::_('JTRASHED')?>
            <?php }else{?>
                <input type="hidden" name="publish" value="0">
                <div class="form-check form-switch">
                    <input role="switch" class="form-check-input" type="checkbox" name="publish" value="1" <?php if ($this->attribut->publish == 1) echo 'checked="checked"'?>>
                </div>
            <?php }?>
        </td>
    </tr>
    <?php 
    foreach($this->languages as $lang){
    $name="name_".$lang->language;
    ?>
    <tr>
       <td class="key">
         <?php echo Text::_('JSHOP_TITLE')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>* 
       </td>
       <td>
         <input type="text" class="inputbox form-control" name="<?php print $name?>" value="<?php echo $this->attribut->$name?>" />
       </td>
    </tr>
    <?php } ?>
    <?php 
    foreach($this->languages as $lang){
    $description="description_".$lang->language;
    ?>
    <tr>
       <td class="key">
         <?php echo Text::_('JSHOP_DESCRIPTION')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>
       </td>
       <td>
		 <textarea class="inputbox form-control" name="<?php print $description?>"><?php echo $this->attribut->$description?></textarea>
       </td>
    </tr>
    <?php } ?>
    
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_TYPE_ATTRIBUT')?>*
        </td>
        <td>
            <?php echo $this->type_attribut;?>
            <?php echo HelperAdmin::tooltip(Text::_('JSHOP_INFO_TYPE_ATTRIBUT'))?>
        </td>
    </tr>
    
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_DEPENDENT')?>*
        </td>
        <td>
             <?php echo $this->dependent_attribut;?>
             <?php echo HelperAdmin::tooltip(Text::_('JSHOP_INFO_DEPENDENT_ATTRIBUT'))?>
        </td>
    </tr>
    <tr>
       <td class="key">
         <?php echo Text::_('JSHOP_REQUIRED')?>
       </td>
       <td>
           <input type="hidden" name="required" value="0">
           <div class="form-check form-switch">
               <input role="switch" class="form-check-input" type="checkbox" name="required" value="1" <?php if ($this->attribut->required) print "checked";?> >
           </div>
       </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_GROUP')?>
     </td>
     <td>
       <?php echo $this->lists['group'];?>
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_SHOW_FOR_CATEGORY')?>*
     </td>
     <td>
       <?php echo $this->lists['allcats'];?>
     </td>
   </tr>
   <tr id="tr_categorys" <?php if ($this->attribut->allcats=="1") print "style='display:none;'";?>>
     <td  class="key">
       <?php echo Text::_('JSHOP_CATEGORIES')?>*
     </td>
     <td>
       <input type="hidden" name="category_id_send" value="1" />
       <?php echo $this->lists['categories'];?>
     </td>
   </tr>
    <?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
</table>
</fieldset>
</div>
<div class="clr"></div>

<input type="hidden" name="task" value="" />
<input type="hidden" name="hidemainmenu" value="0" />
<input type="hidden" name="attr_id" value="<?php echo (int)$this->attribut->attr_id?>" />
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>