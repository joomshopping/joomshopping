<?php
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\Component\Jshopping\Site\Helper\Helper;

/**
* @version      5.11.2 13.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
?>
<div id="attribs-page" class="tab-pane">
<div id="attr_delete_ids" style="display:none"></div>
<?php if ( (count($lists['all_independent_attributes'])+count($lists['all_attributes']))>0 ){?>
    <script type="text/javascript">
        jshopAdmin.lang_error_attribute="<?php print Text::_('JSHOP_ERROR_ADD_ATTRIBUTE')?>";
        jshopAdmin.lang_attribute_exist="<?php print Text::_('JSHOP_ATTRIBUTE_EXIST')?>";
        jshopAdmin.folder_image_attrib="<?php print $jshopConfig->image_attributes_live_path?>";
        jshopAdmin.use_basic_price="<?php print $jshopConfig->admin_show_product_basic_price?>";
        jshopAdmin.use_bay_price="<?php print $jshopConfig->admin_show_product_bay_price?>";
        jshopAdmin.use_stock="<?php print intval($jshopConfig->stock)?>";
		jshopAdmin.use_weight="<?php print (int)$jshopConfig->admin_show_weight?>";
        jshopAdmin.use_product_ean="<?php print (int)!$jshopConfig->disable_admin['product_ean']?>";
        jshopAdmin.use_manufacturer_code="<?php print (int)!$jshopConfig->disable_admin['manufacturer_code']?>";
        jshopAdmin.use_real_ean="<?php print (int)!$jshopConfig->disable_admin['real_ean']?>";
        jshopAdmin.use_product_old_price="<?php print (int)!$jshopConfig->disable_admin['product_old_price']?>";
        jshopAdmin.attr_ind_required = {};
        <?php foreach($lists['all_independent_attributes'] as $ind_attr){?>
        jshopAdmin.attr_ind_required[<?php print (int)$ind_attr->attr_id?>] = <?php print (int)($ind_attr->required ?? 0)?>;
        <?php }?>
        jshopAdmin.attrib_images=new Object();
        <?php foreach($lists['attribs_values'] as $k=>$v){?>
        jshopAdmin.attrib_images[<?php print $v->value_id?>]="<?php print $v->image?>";
        <?php }?>
    </script>
<?php }?>
<?php if (count($lists['all_attributes'])){ ?>
    <script type="text/javascript">
        jshopAdmin.attribs_dep_active = <?php print json_encode($lists['attribs_dep_active'])?>;
        jshopAdmin.attrib_names = <?php print json_encode($lists['attrib_names']);?>;
        jshopAdmin.attrib_ids = new Array();
        jshopAdmin.attrib_exist = new Object();
        jshopAdmin.attr_publish_token = "<?php print Session::getFormToken()?>";
        jshopAdmin.lang_attr_publish = "<?php print Text::_('JSHOP_PUBLISH', true)?>";
        jshopAdmin.lang_attr_unpublish = "<?php print Text::_('JSHOP_UNPUBLISH', true)?>";
        <?php $i=0; foreach($lists['all_attributes'] as $key=>$value){ ?>
            jshopAdmin.attrib_ids[<?php print $i++;?>] = "<?php echo $value->attr_id ?>";
        <?php } ?>
        <?php
        $attr_tmp_row_num=0;
        if (count($lists['attribs'])){
            
            foreach($lists['attribs'] as $k=>$v){
                $attr_tmp_row_num++;
                print "jshopAdmin.attrib_exist[".$attr_tmp_row_num."]={};\n";
                foreach($lists['all_attributes'] as $key=>$value){
                        $tmp_field="attr_".$value->attr_id;
                        $tmp_val=$v->$tmp_field;
                        print "jshopAdmin.attrib_exist[".$attr_tmp_row_num."][".$value->attr_id."]='".$tmp_val."';\n";
                }
            
            }
        }
        print "jshopAdmin.attr_tmp_row_num=$attr_tmp_row_num;\n";
        ?>       
        </script>
       
        <table class="table table-striped table-dependent-attribute" id="list_attr_value">
        <thead>
        <tr>
        <?php foreach($lists['all_attributes'] as $key=>$value){ ?>
            <?php if (in_array($key, $lists['attribs_dep_active'])) {?>
                <th class="atr" data-attr-id="<?php print (int)$value->attr_id?>"><?php echo $value->name?><button type="button" class="btn btn-link btn-sm p-0 ms-1 attr_column_remove_btn" title="<?php print Text::_('JSHOP_ATTRIBUTE_COLUMN_REMOVE')?>" onclick="jshopAdmin.attributeColumnRemove(<?php print (int)$value->attr_id?>)"><span class="icon-times" aria-hidden="true"></span></button></th>
            <?php } ?>
        <?php } ?>
            <th><?php print Text::_('JSHOP_PRICE')?></th>
            <?php print $this->dep_attr_td_header?>
			<?php if ($jshopConfig->stock){?>
                <th><?php print Text::_('JSHOP_QUANTITY_PRODUCT')?></th>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['product_ean'] == 0){?>
                <th><?php print Text::_('JSHOP_EAN_PRODUCT')?></th>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['manufacturer_code'] == 0){?>
                <th><?php print Text::_('JSHOP_MANUFACTURER_CODE')?></th>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['real_ean'] == 0){?>
                <th><?php print Text::_('JSHOP_EAN')?></th>
            <?php }?>
			<?php if ($jshopConfig->admin_show_weight){?>
                <th><?php print Text::_('JSHOP_PRODUCT_WEIGHT')?> (<?php print Helper::sprintUnitWeight()?>)</th>
			<?php }?>
            <?php if ($jshopConfig->admin_show_product_basic_price){?>
                <th><?php print Text::_('JSHOP_WEIGHT_VOLUME_UNITS')?></th>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['product_old_price'] == 0){?>
                <th><?php print Text::_('JSHOP_OLD_PRICE')?></th>
            <?php }?>
            <?php if ($jshopConfig->admin_show_product_bay_price){?>
                <th><?php print Text::_('JSHOP_PRODUCT_BUY_PRICE')?></th>
            <?php }?>
            <th class="center attr_td_publish"><?php print Text::_('JSHOP_PUBLISH')?></th>
            <th class="attr_adt_val"></th>
            <th class="center attr_td_del">
                <input class='form-check-input' type='checkbox' id='ch_attr_delete_all' onclick="jshopAdmin.selectAllListAttr(this.checked)">
            </th>
        </tr>
        </thead>
        <tbody>
        <?php
        $read_mode = (int)$jshopConfig->product_attribute_read_mode;
        $edit_values = 1;
        $attr_tmp_row_num = 0;
        foreach($lists['attribs'] as $k=>$v){
            $attr_tmp_row_num++;
            $td_row = $this->dep_attr_td_row[$k] ?? '';
            include(__DIR__."/attribute_row.php");
        }
        ?>
        </tbody>
        </table>
        <?php
        // min price / different prices of the dependent attributes, recalculated by js only after a change of the rows
        $dep_prices = array_unique(array_map('floatval', array_column($lists['attribs'], 'price')));
        ?>
        <input type="hidden" id="attr_dep_min_price" value="<?php print count($dep_prices) ? min($dep_prices) : ''?>" data-different="<?php print count($dep_prices) > 1 ? 1 : 0?>">
        <?php if ($read_mode){?>
        <script type="text/javascript">
            // rows in the read mode are not sent with the form (addon inputs too)
            jQuery('#list_attr_value tr.attr_row_read :input[name]').prop('disabled', true);
        </script>
        <?php }?>
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <div class="attr_column_add d-flex flex-wrap gap-1 align-items-center">
                <select id="attr_column_add_attr" class="form-select form-select-sm w-auto" style="min-width:9rem" onchange="jshopAdmin.attributeColumnAddSelect()">
                    <option value="0"><?php print Text::_('JSHOP_SELECT')?></option>
                    <?php foreach($lists['all_attributes'] as $value){?>
                        <?php if ((!isset($value->hidden_for_category) || $value->hidden_for_category == 0) && empty($value->trash)){?>
                        <option value="<?php print (int)$value->attr_id?>"><?php print $value->name?></option>
                        <?php }?>
                    <?php }?>
                </select>
                <select id="attr_column_add_value" class="form-select form-select-sm w-auto" style="min-width:9rem"></select>
                <button type="button" class="btn btn-sm btn-secondary" onclick="jshopAdmin.attributeColumnAdd()"><span class="icon-plus" aria-hidden="true"></span> <?php print Text::_('JSHOP_ATTRIBUTE_COLUMN_ADD')?></button>
            </div>
            <div class="text-end ms-auto">
                <button type="button" class="btn btn-sm btn-success" onclick="jshopAdmin.publishListAttr(1)"><span class="icon-publish" aria-hidden="true"></span> <?php echo Text::_('JTOOLBAR_PUBLISH')?></button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="jshopAdmin.publishListAttr(0)"><span class="icon-unpublish" aria-hidden="true"></span> <?php echo Text::_('JTOOLBAR_UNPUBLISH')?></button>
                <input type='button' class='btn btn-sm btn-danger' value='<?php echo Text::_('JSHOP_DELETE')?>' onclick='jshopAdmin.deleteListAttr()'>
            </div>
        </div>
        <script type="text/javascript">
            jshopAdmin.lang_attr_column_remove = "<?php print Text::_('JSHOP_ATTRIBUTE_COLUMN_REMOVE', true)?>";
            jshopAdmin.lang_attr_duplicate = "<?php print Text::_('JSHOP_ATTRIBUTE_COMBINATION_DUPLICATE', true)?>";
            jshopAdmin.attributeColumnControls();
        </script>
        <br/>

        <div class="col width-55">
        <fieldset class="adminform dep_attrs_form" style="margin-left:0px;">
        <legend><b><?php echo Text::_('JSHOP_ADD_ATTRIBUT')?></b></legend>
            <table class="admintable">
            <?php
            foreach($lists['all_attributes'] as $key => $value){
                if ((!isset($value->hidden_for_category) || $value->hidden_for_category == 0) && empty($value->trash)) {
            ?>
                <tr class="tr_dattrs" dattr_id="<?php echo $value->attr_id?>">
                    <td class="key"><?php echo $value->name?></td>
                    <td><?php echo $value->values_select;?></td><?php echo $value->tmp_after_values_select ?? '';?>
                </tr>    
            <?php }
            }
            ?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_PRICE')?>*</td>
                <td><input type="text" class = "form-control middle2" id="attr_price" value="<?php echo $row->product_price?>"></td>
            </tr>
			<?php print $this->dep_attr_td_footer;?>
            <?php if ($jshopConfig->stock){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_QUANTITY_PRODUCT')?>*</td>
                <td><input type="text" class = "form-control middle2" id="attr_count" value="1"></td> 
            </tr>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['product_ean'] == 0){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_EAN_PRODUCT')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_ean" value="<?php echo $row->product_ean?>"></td>
            </tr>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['manufacturer_code'] == 0){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_MANUFACTURER_CODE')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_manufacturer_code" value="<?php echo $row->manufacturer_code?>"></td>
            </tr>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['real_ean'] == 0){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_EAN')?></td>
                <td><input type="text" class="form-control middle2" id="attr_real_ean" value="<?php echo $row->real_ean?>"></td>
            </tr>
            <?php }?>
			<?php if ($jshopConfig->admin_show_weight){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_PRODUCT_WEIGHT')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_weight" value="<?php echo $row->product_weight?>"> <?php print Helper::sprintUnitWeight();?></td>
            </tr>
			<?php }?>
            <?php if ($jshopConfig->admin_show_product_basic_price){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_WEIGHT_VOLUME_UNITS')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_weight_volume_units" value="<?php echo $row->weight_volume_units?>"></td>
            </tr>
            <?php }?>
            <?php if ($jshopConfig->disable_admin['product_old_price'] == 0){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_OLD_PRICE')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_old_price" value="<?php echo $row->product_old_price?>"></td>
            </tr>
            <?php }?>
            <?php if ($jshopConfig->admin_show_product_bay_price){?>
            <tr>
                <td class="key"><?php print Text::_('JSHOP_PRODUCT_BUY_PRICE')?></td>
                <td><input type="text" class = "form-control middle2" id="attr_buy_price" value="<?php echo $row->product_buy_price?>"> </td>
            </tr>
            <?php }?>
            <tr>
                <td></td>
                <td>
                <div style="width:130px;text-align:right;">
                <?php print $lists['dep_attr_button_add']?>
                </div>
                </td>
            </tr>
            </table>
        </fieldset>
       </div>
       <div class="clr"></div>
       <br/>
    <?php
    }
   
   
    if (count($lists['all_independent_attributes'])){
    foreach($lists['all_independent_attributes'] as $ind_attr){
        if (!isset($ind_attr->hidden_for_category) || $ind_attr->hidden_for_category == 0) {
    ?>
        
        <div style="padding-top:20px;">
        <table class="table table-striped" id="list_attr_value_ind_<?php print $ind_attr->attr_id?>">
        <thead>
        <tr>
            <th width="150"><?php print $ind_attr->name?></th>
            <th width="120"><?php print Text::_('JSHOP_PRICE_MODIFICATION')?></th>
            <th width="120"><?php print Text::_('JSHOP_PRICE')?></th>
            <?php if ($jshopConfig->disable_admin['product_old_price'] == 0){?>
            <th width="120"><?php print Text::_('JSHOP_OLD_PRICE')?></th>
            <?php }?>
			<?php print $this->ind_attr_td_header?>
            <th><?php print Text::_('JSHOP_DELETE')?></th>
        </tr>
        </thead>
        <?php 
        if (isset($lists['ind_attribs_gr'][$ind_attr->attr_id]) && is_array($lists['ind_attribs_gr'][$ind_attr->attr_id])){
        foreach($lists['ind_attribs_gr'][$ind_attr->attr_id] as $ind_attr_val){?>
        <tr id='attr_ind_row_<?php print $ind_attr_val->attr_id?>_<?php print $ind_attr_val->attr_value_id?>'>
            <td>
            <?php if ($lists['attribs_values'][$ind_attr_val->attr_value_id]->image!=''){?>
                <img src='<?php print $jshopConfig->image_attributes_live_path."/".$lists['attribs_values'][$ind_attr_val->attr_value_id]->image?>' align='left' hspace='5' width='16' height='16' style='margin-right:5px;' class='img_attrib'>
            <?php }?>
            <input type='hidden' id='attr_ind_<?php print $ind_attr_val->attr_id?>_<?php print $ind_attr_val->attr_value_id?>' name='attrib_ind_id[]' value='<?php print $ind_attr_val->attr_id?>'>
            <input type='hidden' name="attrib_ind_value_id[]" value='<?php print $ind_attr_val->attr_value_id?>'>
            <input type='hidden' name="attrib_ind_row_id[]" value='<?php print (int)$ind_attr_val->id?>'>
            <?php print $lists['attribs_values'][$ind_attr_val->attr_value_id]->name;?>
            <?php if (($lists['attribs_values'][$ind_attr_val->attr_value_id]->publish ?? 0) < 0){ print " (".Text::_('JTRASHED').")";}?>
            </td>
            <td><input type='text' class='small3 form-control' name='attrib_ind_price_mod[]' value='<?php print $ind_attr_val->price_mod?>'></td>
            <td><input type='text' class='small3 form-control' name='attrib_ind_price[]' value='<?php print floatval($ind_attr_val->addprice)?>'></td>
            <?php if ($jshopConfig->disable_admin['product_old_price'] == 0){?>
            <td><input type='text' class='small3 form-control' name='attrib_ind_old_price[]' value='<?php print floatval($ind_attr_val->old_price ?? 0)?>'></td>
            <?php }?>
            <?php if (isset($this->ind_attr_td_row[$ind_attr_val->attr_value_id])) print $this->ind_attr_td_row[$ind_attr_val->attr_value_id]?>
            <td><a class="btn btn-danger" href='#' onclick="jshopAdmin.deleteRowAttribInd(this);return false;"><i class="icon-delete"></i></a></td>
        </tr>
        <?php }
        }
        ?>
        </table>
        </div>

        <?php if (empty($ind_attr->trash)){?>
        <div style="padding-top:5px;" class="input-inline">
        <table cellpadding="4" class="table">
        <tr>
            <td width="150"><?php print $ind_attr->values_select;?></td>
            <td width="120"><?php print $ind_attr->price_modification_select;?></td>
            <td width="120"><input type="text" class='small3 form-control' id="attr_ind_price_tmp_<?php print $ind_attr->attr_id?>" value="0"></td>
            <?php if ($jshopConfig->disable_admin['product_old_price'] == 0){?>
            <td width="120"><input type="text" class='small3 form-control' id="attr_ind_old_price_tmp_<?php print $ind_attr->attr_id?>" value="0" placeholder="<?php print Text::_('JSHOP_OLD_PRICE')?>" title="<?php print Text::_('JSHOP_OLD_PRICE')?>"></td>
            <?php }?>
            <?php if (isset($this->ind_attr_td_footer[$ind_attr->attr_id])) print $this->ind_attr_td_footer[$ind_attr->attr_id]?>
            <td><?php print $ind_attr->submit_button;?></td><?php print $ind_attr->tmp_after_submit_button ?? '';?>
        </tr>
        </table>
        </div>
        <?php }?>
    <?php }
    }
    ?>
    
   <br/><br/>
   <?php
   }   
   ?>
   <?php $pkey='plugin_template_attribute'; if ($this->$pkey){ print $this->$pkey;}?>
   <a class="btn btn-primary" href="index.php?option=com_jshopping&controller=attributes" target="_blank"><?php print Text::_('JSHOP_LIST_ATTRIBUTES')?></a>
</div>