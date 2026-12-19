<?php
use Joomla\CMS\Language\Text;

/**
* @version      5.11.1 03.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
$product_options_display = $lists['product_options_display'];
?>
<div id="product_options" class="tab-pane">
    <input type="hidden" name="product_options_list_send" value="1" />
    <div class="col-12 col-xxl-10">
    <table class="table table-striped" id="product_options_table">
        <thead>
            <tr>
                <th style="width:25%"><?php print Text::_('JSHOP_KEY')?></th>
                <th><?php print Text::_('JSHOP_VALUE')?></th>
                <th style="width:20%"><?php print Text::_('JSHOP_DISPLAY')?></th>
                <th style="width:1%"></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($row->product_options_list as $option){?>
            <tr>
                <td><input type="text" class="form-control" name="product_options_list[key][]" maxlength="64" value="<?php print htmlspecialchars($option->key)?>" /></td>
                <td><textarea class="form-control" rows="1" name="product_options_list[value][]"><?php print htmlspecialchars((string)$option->value)?></textarea></td>
                <td>
                    <select class="form-select" name="product_options_list[display][]">
                    <?php foreach($product_options_display as $k=>$v){?>
                        <option value="<?php print $k?>"<?php if ($k == $option->display){?> selected="selected"<?php }?>><?php print $v?></option>
                    <?php }?>
                    </select>
                </td>
                <td><button type="button" class="btn btn-sm btn-danger" title="<?php print Text::_('JSHOP_DELETE')?>" onclick="jQuery(this).closest('tr').remove();"><span class="icon-delete" aria-hidden="true"></span></button></td>
            </tr>
        <?php }?>
        </tbody>
    </table>
    <template id="product_options_row_tmpl">
        <tr>
            <td><input type="text" class="form-control" name="product_options_list[key][]" maxlength="64" value="" /></td>
            <td><textarea class="form-control" rows="1" name="product_options_list[value][]"></textarea></td>
            <td>
                <select class="form-select" name="product_options_list[display][]">
                <?php foreach($product_options_display as $k=>$v){?>
                    <option value="<?php print $k?>"><?php print $v?></option>
                <?php }?>
                </select>
            </td>
            <td><button type="button" class="btn btn-sm btn-danger" title="<?php print Text::_('JSHOP_DELETE')?>" onclick="jQuery(this).closest('tr').remove();"><span class="icon-delete" aria-hidden="true"></span></button></td>
        </tr>
    </template>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="jQuery('#product_options_table tbody').append(document.getElementById('product_options_row_tmpl').innerHTML);">
        <span class="icon-plus" aria-hidden="true"></span> <?php print Text::_('JSHOP_ADD')?>
    </button>
    </div>
    <?php $pkey='plugin_template_options'; if ($this->$pkey){ print $this->$pkey;}?>
</div>
