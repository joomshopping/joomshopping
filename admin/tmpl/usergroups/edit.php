<?php
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Factory;
use Joomla\CMS\Editor\Editor;
use Joomla\CMS\HTML\HTMLHelper;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$usergroup=$this->usergroup;
?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=usergroups" method="post" name="adminForm" id="adminForm">
<?php print $this->tmp_html_start?>
<div class="col100">
<fieldset class="adminform">
    <table class="admintable" width="100%">
    <?php
    foreach($this->languages as $lang){
    $name = "name_".$lang->language;
    ?>
    <tr>
       <td class="key" width = "20%">
         <?php echo Text::_('JSHOP_TITLE')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>* 
       </td>
       <td>
         <input type = "text" class = "inputbox form-control" name = "<?php print $name?>" value = "<?php echo $usergroup->$name?>" />
       </td>
    </tr>
    <?php } ?>
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_PUBLISH')?>
        </td>
        <td>
            <input type="hidden" name="publish" value="<?php print ($usergroup->publish == -1) ? -1 : 0?>" />
            <div class="form-check form-switch">
                <input role="switch" type="checkbox" class="form-check-input" name="publish" value="1" <?php if ($usergroup->publish == 1) echo 'checked="checked"'?> />
            </div>
        </td>
    </tr>
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_USERGROUP_IS_DEFAULT')?>                
        </td>
        <td>
            <div class="form-check form-switch">
                <input role="switch" class="form-check-input" type="checkbox" name="usergroup_is_default" <?php if ($usergroup->usergroup_is_default) echo 'checked="checked"';?> value="1" />
                <?php echo HelperAdmin::tooltip(Text::_('JSHOP_USERGROUP_IS_DEFAULT_DESCRIPTION'));?>
            </div>
        </td>
    </tr>
    <tr>
        <td class="key">
            <?php echo Text::_('JSHOP_USERGROUP_DISCOUNT')?>*    
        </td>
        <td>
            <input class="inputbox form-control" type="text" name="usergroup_discount" value="<?php echo $usergroup->usergroup_discount;?>" /> %
        </td>
    </tr>
    <?php
    foreach($this->languages as $lang){
    $name = "description_".$lang->language;
    ?>
	<tr>
		<td class="key">
            <?php echo Text::_('JSHOP_DESCRIPTION')?> <?php if ($this->multilang) print "(".$lang->lang.")";?>
		</td>
        <td>
            <?php 
            $editor = Editor::getInstance(Factory::getConfig()->get('editor'));
            print $editor->display('description'.$lang->id, $usergroup->$name, '100%', '350', '75', '20');
            ?>
        </td>
    </tr>
    <?php }?>
    <?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
</table>
</fieldset>
</div>
<div class="clr"></div>

<input type="hidden" name="task" value="save" />
<input type="hidden" name="usergroup_id" value="<?php echo (int)$usergroup->usergroup_id;?>" />
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>