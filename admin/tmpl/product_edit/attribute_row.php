<?php
use Joomla\CMS\Language\Text;

/**
* @version      5.11.2 13.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

// one row of the dependent attributes table
// $v - product attribute row, $attr_tmp_row_num - row number in the form, $lists, $jshopConfig
// $read_mode - 1: values as text, the row is not sent with the form; 0: inputs
// $td_row - html of the addon cells (null - not set for this row)
// $edit_values - 1: attribute values can be changed (pencil -> select)
$_esc = function($val){
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
};
$_cell = function($name, $val) use ($read_mode, $_esc){
    if ($read_mode){
        return "<td class='attr_td_read'>".$_esc($val)."</td>";
    }
    return "<td><input type='text' name='".$name."[]' class='form-control' value='".$_esc($val)."'></td>";
};
$_publish = (int)($v->publish ?? 1);

print "<tr id='attr_row_".$attr_tmp_row_num."' data-row-num='".$attr_tmp_row_num."' data-product-attr-id='".(int)$v->product_attr_id."'";
// price / quantity for the min price and quantity recalculation in the form (read mode rows have no inputs)
print " data-price='".floatval($v->price)."' data-count='".floatval($v->count)."'";
print " class='".($read_mode ? "attr_row_read" : "attr_row_edit")."'";
if (!$read_mode && $td_row === null){
    print " data-keep-td-row='1'";
}
print ">";
foreach($lists['all_attributes'] as $key => $value){
    if (in_array($key, $lists['attribs_dep_active'])){
        $tmp_field = "attr_".$value->attr_id;
        $tmp_val = $v->$tmp_field;
        $tmp_val_val = $lists['attribs_values'][$tmp_val]->name ?? '';
        if (($lists['attribs_values'][$tmp_val]->publish ?? 0) < 0){
            $tmp_val_val .= " (".Text::_('JTRASHED').")";
        }
        $image_ = "";
        if (isset($lists['attribs_values'][$tmp_val]->image) && $lists['attribs_values'][$tmp_val]->image != ''){
            $image_ = "<img src='".$jshopConfig->image_attributes_live_path."/".$lists['attribs_values'][$tmp_val]->image."' align='left' hspace='5' width='16' height='16' style='margin-right:5px;' class='img_attrib'>";
        }
        $hidden = $read_mode ? "" : "<input type='hidden' name='attrib_id[".(int)$value->attr_id."][]' value='".(int)$tmp_val."'>";
        $cell = $hidden."<span class='attr_value_text'>".$image_.$tmp_val_val."</span>";
        if (!$read_mode && !empty($edit_values)){
            // the select is shown by the pencil button, until then the value is sent by the hidden input
            $options = "";
            foreach($lists['attribs_values'] as $_val){
                if ($_val->attr_id == $value->attr_id && ($_val->publish >= 0 || $_val->value_id == $tmp_val)){
                    $_name = $_val->name.($_val->publish < 0 ? " (".Text::_('JTRASHED').")" : "");
                    $options .= "<option value='".(int)$_val->value_id."'".($_val->value_id == $tmp_val ? " selected" : "").">".$_esc($_name)."</option>";
                }
            }
            $cell .= " <button type='button' class='btn btn-link btn-sm p-0 ms-1 attr_value_edit_btn' title='".$_esc(Text::_('JSHOP_EDIT'))."' onclick='jshopAdmin.attributeRowValueEdit(this)'><span class='icon-pencil-2' aria-hidden='true'></span></button>";
            $cell .= "<select name='attrib_id[".(int)$value->attr_id."][]' class='form-select' style='display:none' disabled data-prev='".(int)$tmp_val."' onchange='jshopAdmin.attributeRowValueChange(this)'>".$options."</select>";
        }
        print "<td class='atr' data-attr-id='".(int)$value->attr_id."' data-value-id='".(int)$tmp_val."'>".$cell."</td>";
    }
}
print $_cell('attrib_price', floatval($v->price));
print $td_row ?? '';
if ($jshopConfig->stock){
    print $_cell('attr_count', $v->count);
}
if ($jshopConfig->disable_admin['product_ean'] == 0){
    print $_cell('attr_ean', $v->ean);
}
if ($jshopConfig->disable_admin['manufacturer_code'] == 0){
    print $_cell('attr_manufacturer_code', $v->manufacturer_code);
}
if ($jshopConfig->disable_admin['real_ean'] == 0){
    print $_cell('attr_real_ean', $v->real_ean);
}
if ($jshopConfig->admin_show_weight){
    print $_cell('attr_weight', $v->weight);
}
if ($jshopConfig->admin_show_product_basic_price){
    print $_cell('attr_weight_volume_units', $v->weight_volume_units);
}
if ($jshopConfig->disable_admin['product_old_price'] == 0){
    print $_cell('attrib_old_price', $v->old_price);
}
if ($jshopConfig->admin_show_product_bay_price){
    print $_cell('attrib_buy_price', floatval($v->buy_price));
}
print "<td class='center attr_td_publish'>";
if ($v->product_attr_id){
    print "<button type='button' class='tbody-icon attr_publish_btn' data-id='".(int)$v->product_attr_id."' data-publish='".$_publish."' title='".($_publish ? Text::_('JSHOP_PUBLISH') : Text::_('JSHOP_UNPUBLISH'))."' onclick='jshopAdmin.attributePublish(this)'><span class='".($_publish ? "icon-publish" : "icon-unpublish")."' aria-hidden='true'></span></button>";
}
print "</td>";
print "<td class='attr_adt_val'>";
if ($read_mode){
    print "<button type='button' class='btn btn-sm btn-primary attr_edit_btn' onclick='jshopAdmin.attributeEditRow(this)'><span class='icon-edit' aria-hidden='true'></span> ".Text::_('JSHOP_EDIT')."</button> ";
}
if ($jshopConfig->use_extend_attribute_data){
    print "<a class='btn btn-sm btn-secondary' target='_blank' href='index.php?option=com_jshopping&controller=products&task=edit&product_attr_id=".(int)$v->product_attr_id."' onclick='jshopAdmin.editAttributeExtendParams(".(int)$v->product_attr_id.");return false;'>".Text::_('JSHOP_ATTRIBUTE_EXTEND_PARAMS')."</a>";
}
print "</td>";
print "<td class='center'>";
if (!$read_mode){
    print "<input type='hidden' name='product_attr_id[]' value='".(int)$v->product_attr_id."'>";
}
print "<input type='checkbox' class='form-check-input ch_attr_delete' value='".$attr_tmp_row_num."'></td>";
print "</tr>";
