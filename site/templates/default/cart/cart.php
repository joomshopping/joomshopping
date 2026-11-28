<?php
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Language\Text;

/**
 * @version      5.11.0 23.11.2026
 * @author       MAXXmarketing GmbH
 * @package      Jshopping
 * @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
 * @license      GNU/GPL
 */
defined('_JEXEC') or die();

$countprod=count($this->products);
?>
<div class="jshop<?php if ($this->config->use_fontawesome) print " use_fontawesome"?>" id="comjshop">
<?php print $this->checkout_navigator?>

<form action="<?php print Helper::SEFLink('index.php?option=com_jshopping&controller=cart&task=refresh') ?>" method="post" name="updateCart" id="updateCart">

<?php print $this->_tmp_ext_html_cart_start ?>

<?php if ($countprod > 0) : ?>
    <table class="jshop cart">
    <tr>
        <th class="jshop_img_description_center">
            <?php print Text::_('JSHOP_IMAGE')?>
        </th>
        <th class="product_name">
            <?php print Text::_('JSHOP_ITEM')?>
        </th>
        <th class="single_price">
            <?php print Text::_('JSHOP_SINGLEPRICE')?>
        </th>
        <th class="quantity">
            <?php print Text::_('JSHOP_NUMBER')?>
        </th>
        <th class="total_price">
            <?php print Text::_('JSHOP_PRICE_TOTAL')?>
        </th>
        <th class="remove">
            <?php print Text::_('JSHOP_REMOVE')?>
        </th>
    </tr>
    <?php
    $i=1;
    foreach ($this->products as $key_id => $prod){
        echo $prod['_tmp_tr_before'];
    ?>
    <tr class="jshop_prod_cart <?php if ($i % 2 == 0) print "even"; else print "odd"?>">
        <td class="jshop_img_description_center">
            <div class="data">
                <?php echo $prod['_tmp_img_before']; ?>
                <a href="<?php print $prod['href'] ?>">
                    <img src="<?php print $this->image_product_path ?>/<?php
                    if ($prod['thumb_image'])
                        print $prod['thumb_image'];
                    else
                        print $this->no_image;
                    ?>" alt="<?php print htmlspecialchars($prod['product_name']); ?>" class="jshop_img" />
                </a>
                <?php echo $prod['_tmp_img_after']; ?>
            </div>
        </td>
        <td class="product_name">
            <div class="data">
                <a class="prodname" href="<?php print $prod['href'] ?>">
                    <?php print $prod['product_name'] ?>
                </a>
                <?php if ($this->config->show_product_code_in_cart) { ?>
                    <span class="jshop_code_prod">(<?php print $prod['ean'] ?>)</span>
                <?php } ?>
				<?php print $prod['_ext_product_name'] ?>
                <?php if ($prod['manufacturer'] != '') { ?>
                    <div class="manufacturer"><?php print Text::_('JSHOP_MANUFACTURER')?>: <span><?php print $prod['manufacturer'] ?></span></div>
                <?php } ?>
                <?php if ($this->config->manufacturer_code_in_cart && $prod['manufacturer_code']){?>
                    <div class="manufacturer_code"><?php print Text::_('JSHOP_MANUFACTURER_CODE')?>: <span><?php print $prod['manufacturer_code'] ?></span></div>
                <?php }?>
                <?php if ($this->config->real_ean_in_cart && $prod['real_ean']){?>
                    <div class="real_ean"><?php print Text::_('JSHOP_EAN')?>: <span><?php print $prod['real_ean'] ?></span></div>
                <?php }?>
                <?php print Helper::sprintAtributeInCart($prod['attributes_value']); ?>
                <?php print Helper::sprintFreeAtributeInCart($prod['free_attributes_value']); ?>
                <?php print Helper::sprintFreeExtraFiledsInCart($prod['extra_fields']); ?>
                <?php print $prod['_ext_attribute_html'] ?>
				<?php if ($this->config->show_delivery_time_step5 && isset($this->deliverytimes[$prod['delivery_times_id']])){?>
                    <div class="deliverytime">
                        <?php print Text::_('JSHOP_DELIVERY_TIME')?>:
                        <?php print $this->deliverytimes[$prod['delivery_times_id']]?>
                    </div>
                <?php }?>
            </div>
        </td>
        <td class="single_price">
            <div class="data">
				<span class="price">
					<?php print Helper::formatprice($prod['price']) ?>
				</span>
                <?php print $prod['_ext_price_html'] ?>
                <?php if ($this->config->show_tax_product_in_cart && $prod['tax'] > 0) { ?>
                    <span class="taxinfo"><?php print Helper::productTaxInfo($prod['tax']); ?></span>
                <?php } ?>
                <?php if ($this->config->cart_basic_price_show && $prod['basicprice'] > 0) { ?>
                    <div class="basic_price">
                        <?php print Text::_('JSHOP_BASIC_PRICE')?>:
                        <span><?php print Helper::sprintBasicPrice($prod); ?></span>
                    </div>
                <?php } ?>
            </div>
        </td>
        <td class="quantity">
            <div class="data">
                <span class="mobile-cart-inline">
                    <?php print Text::_('JSHOP_NUMBER')?>:
                </span>
				<?php if ($prod['not_qty_update']){?>
					<span class="qtyval"><?php print $prod['quantity'] ?></span>
				<?php }else{?>
					<input type="number" name="quantity[<?php print $key_id ?>]" value="<?php print $prod['quantity'] ?>" class="inputbox" min="0" aria-label="quantity">
				<?php }?>
                <?php print $prod['_qty_unit']; ?>
				<?php if (!$prod['not_qty_update']){?>
					<span class="cart_reload icon-refresh" title="<?php print Text::_('JSHOP_UPDATE_CART')?>"></span>
				<?php }?>
            </div>
        </td>
        <td class="total_price">
            <div class="data">
                <span class="mobile-cart-inline"><?php print Text::_('JSHOP_PRICE_TOTAL')?>:</span>
                <?php print Helper::formatprice($prod['price'] * $prod['quantity']); ?>
                <?php print $prod['_ext_price_total_html'] ?>
                <?php if ($this->config->show_tax_product_in_cart && $prod['tax'] > 0) { ?>
                    <span class="taxinfo"><?php print Helper::productTaxInfo($prod['tax']); ?></span>
                <?php } ?>
            </div>
        </td>
        <td class="remove">
            <div class="data">
                <?php if ($prod['not_delete']) { ?>
                    <?php echo $prod['not_delete_html'] ? $prod['not_delete_html'] : '-'; ?>
                <?php } else { ?>
                    <a class="button-img btn btn-danger btn-sm" href="<?php print $prod['href_delete']?>" onclick="return confirm('<?php print Text::_('JSHOP_CONFIRM_REMOVE')?>')" title="<?php print Text::_('JSHOP_REMOVE')?>">
                        <span class="fas fa-trash" aria-hidden="true"></span>
                        <span class="btn_text"><?php print Text::_('JSHOP_REMOVE')?></span>
                    </a>
                <?php } ?>
            </div>
        </td>
    </tr>
    <?php
        echo $prod['_tmp_tr_after'];
        $i++;
    }
    ?>
    </table>

    <?php if ($this->config->show_cart_clear){?>
        <div class="clear-cart">
            <a class="btn btn-danger clear-cart" href="<?php print Helper::SEFLink('index.php?option=com_jshopping&controller=cart&task=clear')?>" onclick="return confirm('<?php print Text::_('JSHOP_CONFIRM_REMOVE_ALL')?>')">
                <span class="fas fa-trash" aria-hidden="true"></span>
                <?php print Text::_('JSHOP_CLEAR_CART')?>
            </a>
        </div>
    <?php }?>

    <?php if ($this->config->show_weight_order) : ?>
        <div class="weightorder">
            <?php print Text::_('JSHOP_WEIGHT_PRODUCTS')?>: <span><?php print Helper::formatweight($this->weight);?></span>
        </div>
    <?php endif; ?>

    <?php if ($this->config->summ_null_shipping > 0) : ?>
        <div class="shippingfree">
            <?php printf(Text::_('JSHOP_FROM_PRICE_SHIPPING_FREE'), Helper::formatprice($this->config->summ_null_shipping, null, 1));?>
        </div>
    <?php endif; ?>

    <div class="cartdescr"><?php print $this->cartdescr; ?></div>

    <table class="jshop jshop_subtotal">
        <?php if (!$this->hide_subtotal){?>
            <tr class="subtotal">
                <td class="name">
                    <?php print Text::_('JSHOP_SUBTOTAL')?>
                </td>
                <td class="value">
                    <?php print Helper::formatprice($this->summ);?><?php print $this->_tmp_ext_subtotal?>
                </td>
            </tr>
        <?php } ?>

        <?php print $this->_tmp_html_after_subtotal?>

        <?php if ($this->discount > 0){ ?>
            <tr class="discount">
                <td class="name">
                    <?php print Text::_('JSHOP_RABATT_VALUE')?><?php print $this->_tmp_ext_discount_text?>
                </td>
                <td class="value">
                    <?php print Helper::formatprice(-$this->discount);?><?php print $this->_tmp_ext_discount?>
                </td>
            </tr>
        <?php } ?>
        <?php if (!$this->config->hide_tax){?>
            <?php foreach($this->tax_list as $percent=>$value){ ?>
                <tr class="tax">
                    <td class="name">
                        <?php print Helper::displayTotalCartTaxName();?>
                        <?php if ($this->show_percent_tax) print Helper::formattax($percent)."%"?>
                    </td>
                    <td class="value">
                        <?php print Helper::formatprice($value);?><?php print $this->_tmp_ext_tax[$percent]?>
                    </td>
                </tr>
            <?php } ?>
        <?php } ?>

        <tr class="total">
            <td class="name">
                <?php print Text::_('JSHOP_PRICE_TOTAL')?>
            </td>
            <td class="value">
                <?php print Helper::formatprice($this->fullsumm)?><?php print $this->_tmp_ext_total?>
            </td>
        </tr>

        <?php print $this->_tmp_html_after_total?>

        <?php if ($this->config->show_plus_shipping_in_product){?>
            <tr class="plusshipping">
                <td colspan="2" align="right">
                    <span class="plusshippinginfo"><?php print sprintf(Text::_('JSHOP_PLUS_SHIPPING'), $this->shippinginfo);?></span>
                </td>
            </tr>
        <?php }?>

        <?php if ($this->free_discount > 0){?>
            <tr class="free_discount">
                <td colspan="2" align="right">
                    <span class="free_discount"><?php print Text::_('JSHOP_FREE_DISCOUNT')?>: <?php print Helper::formatprice($this->free_discount); ?></span>
                </td>
            </tr>
        <?php }?>

    </table>
<?php else : ?>
    <div class="cart_empty_text"><?php print Text::_('JSHOP_CART_EMPTY')?></div>
<?php endif; ?>

<?php print $this->_tmp_html_before_buttons?>
<div class="jshop cart_buttons">
    <?php if ($countprod>0) : ?>
        <div class="alert alert-warning cart_qty_changed" id="cart_qty_changed" style="display:none"><?php print Text::_('JSHOP_CART_QTY_NOT_UPDATED')?></div>
    <?php endif; ?>
    <div id="checkout" class="d-flex justify-content-between">
        <div class="pull-left">
            <a href="<?php print $this->href_shop ?>" class="btn btn-arrow-left btn-secondary">
                <span class="fas fa-arrow-left" aria-hidden="true"></span>
                <?php print Text::_('JSHOP_BACK_TO_SHOP')?>
            </a>
        </div>
        <div class="pull-right">
        <?php if ($countprod>0) : ?>
            <a href="<?php print $this->href_checkout ?>" class="btn btn-arrow-right btn-success" id="checkout_btn">
                <?php print Text::_('JSHOP_CHECKOUT')?>
                <span class="fas fa-arrow-right" aria-hidden="true"></span>
            </a>
        <?php endif; ?>
        </div>
    </div>
</div>

<?php print $this->_tmp_html_after_buttons?>

</form>

<?php print $this->_tmp_ext_html_before_discount?>

<?php if ($this->use_rabatt && $countprod>0) : ?>
    <div class="cart_block_discount">
        <form name="rabatt" method="post" action="<?php print Helper::SEFLink('index.php?option=com_jshopping&controller=cart&task=discountsave'); ?>">
            <div class="jshop">
                <div class="span12">
                    <div class="name"><?php print Text::_('JSHOP_RABATT')?></div>
                    <input type="text" class="inputbox" name="rabatt" value="" />
                    <input type="submit" class="button btn btn-primary" value="<?php print Text::_('JSHOP_RABATT_ACTIVE')?>" />
                </div>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php print $this->_tmp_ext_html_after_discount?>

</div>