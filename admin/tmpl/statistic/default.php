<?php
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\Helper;
use Joomla\CMS\Uri\Uri;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$rows=$this->rows;
$paid_status=$this->paid_status;

$active_c=$nonactive_c=0;
foreach($this->category as $res){
    if ($res['category_publish']=='1') $active_c=$res['amount'];
    if ($res['category_publish']=='0') $nonactive_c=$res['amount'];
}
$active_m=$nonactive_m=0;
foreach($this->manufacture as $res){
    if ($res['manufacturer_publish']=='1') $active_m=$res['amount'];
    if ($res['manufacturer_publish']=='0') $nonactive_m=$res['amount'];
}
$active_p=$nonactive_p=0;
foreach($this->product as $res){
    if ($res['product_publish']=='1') $active_p=$res['amount'];
    if ($res['product_publish']=='0') $nonactive_p=$res['amount'];
}
$main_cards = array(
    array('title'=>Text::_('JSHOP_ORDERS'), 'icon'=>'icon-cart', 'color'=>'danger', 'total'=>$this->orders_total, 'active'=>$this->orders_paid, 'label'=>Text::_('JSHOP_TOTAL_PAID')),
    array('title'=>Text::_('JSHOP_CUSTOMERS'), 'icon'=>'icon-users', 'color'=>'primary', 'total'=>$this->customer, 'active'=>$this->customer_enabled ?? 0, 'label'=>Text::_('JSHOP_ENABLED'),
        'extra'=>array(array('label'=>Text::_('JSHOP_LOGGEDIN'), 'value'=>$this->customer_loggedin))),
);
$inventory = array(
    array('title'=>Text::_('JSHOP_CATEGORY_INVENTORY'), 'icon'=>'icon-folder-open', 'color'=>'success', 'total'=>$active_c+$nonactive_c, 'active'=>$active_c, 'label'=>Text::_('JSHOP_ACTIVE')),
    array('title'=>Text::_('JSHOP_MANUFACTURE_INVENTORY'), 'icon'=>'icon-briefcase', 'color'=>'warning', 'total'=>$active_m+$nonactive_m, 'active'=>$active_m, 'label'=>Text::_('JSHOP_ACTIVE')),
    array('title'=>Text::_('JSHOP_PRODUCT_INVENTORY'), 'icon'=>'icon-cubes', 'color'=>'info', 'total'=>$active_p+$nonactive_p, 'active'=>$active_p, 'label'=>Text::_('JSHOP_ACTIVE')),
);
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuOptions();?>
<form action="index.php?option=com_jshopping&controller=statistic" method="post" name="adminForm" id="adminForm">
<?php print $this->tmp_html_start?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-6 g-3 mb-4 jshop_stat_cards">
<?php foreach($main_cards as $item){ include(__DIR__."/card_progress.php"); }?>
    <div class="col">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="me-2 text-muted small jshop_stat_title"><?php print Text::_('JSHOP_USERGROUPS')?></div>
                    <span class="jshop_stat_icon bg-secondary text-white"><span class="icon-users-cog" aria-hidden="true"></span></span>
                </div>
                <ul class="list-unstyled small mb-0">
                <?php foreach($this->usergroups as $res){?>
                    <li class="d-flex justify-content-between mb-1"><span><?php print htmlspecialchars($res['usergroup_name'])?></span><span class="badge bg-secondary"><?php print (int)$res['amount']?></span></li>
                <?php }?>
                </ul>
            </div>
        </div>
    </div>
<?php foreach($inventory as $item){ include(__DIR__."/card_progress.php"); }?>
</div>
<?php
$total_count = $total_sum = $paid_count = $paid_sum = 0;
foreach($rows as $row){
    $amount = $this->period[$row['status_id']]['amount'] ?? 0;
    $sum = $this->period[$row['status_id']]['total_sum'] ?? 0;
    $total_count += $amount;
    $total_sum += $sum;
    if (in_array($row['status_id'], $paid_status)){
        $paid_count += $amount;
        $paid_sum += $sum;
    }
}
?>
<div class="card shadow-sm border-0 mb-3 jshop_stat_orders">
    <div class="card-header bg-white">
        <div class="d-flex flex-wrap align-items-end gap-2">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-period="day"><?php print Text::_('JSHOP_THIS_DAY')?></button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-period="week"><?php print Text::_('JSHOP_THIS_WEEK')?></button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-period="month"><?php print Text::_('JSHOP_THIS_MONTH')?></button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-period="year"><?php print Text::_('JSHOP_THIS_YEAR')?></button>
            </div>
            <div>
                <label for="date_from" class="form-label small mb-0"><?php print Text::_('JSHOP_DATE_FROM')?></label>
                <input type="date" name="date_from" id="date_from" class="form-control form-control-sm" value="<?php print htmlspecialchars($this->date_from)?>">
            </div>
            <div>
                <label for="date_to" class="form-label small mb-0"><?php print Text::_('JSHOP_DATE_TO')?></label>
                <input type="date" name="date_to" id="date_to" class="form-control form-control-sm" value="<?php print htmlspecialchars($this->date_to)?>">
            </div>
            <div>
                <label for="status_id" class="form-label small mb-0"><?php print Text::_('JSHOP_ORDER_STATUS')?></label>
                <?php print $this->lists['status']?>
            </div>
            <div>
                <label for="payment_id" class="form-label small mb-0"><?php print Text::_('JSHOP_PAYMENTS')?></label>
                <?php print $this->lists['payments']?>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><span class="icon-search" aria-hidden="true"></span> <?php print Text::_('JSHOP_SHOW')?></button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="jshop_stat_clear"><?php print Text::_('JSHOP_CLEAR')?></button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
            <tr>
                <th><?php print Text::_('JSHOP_STATUS')?></th>
                <th class="text-end"><?php print Text::_('JSHOP_COUNT')?></th>
                <th class="text-end"><?php print Text::_('JSHOP_PRICE')?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach($rows as $row){?>
            <tr>
                <td><b><?php print $row['name']?></b></td>
                <td class="text-end"><?php print (int)($this->period[$row['status_id']]['amount'] ?? 0)?></td>
                <td class="text-end"><?php print Helper::formatprice($this->period[$row['status_id']]['total_sum'] ?? 0)?></td>
            </tr>
            <?php }?>
            </tbody>
            <?php if (!$this->status_id){?>
            <tfoot>
            <tr>
                <th><?php print Text::_('JSHOP_TOTAL_PAID')?></th>
                <th class="text-end"><?php print $paid_count?></th>
                <th class="text-end"><?php print Helper::formatprice($paid_sum)?></th>
            </tr>
            <tr>
                <th><?php print Text::_('JSHOP_TOTAL')?></th>
                <th class="text-end"><?php print $total_count?></th>
                <th class="text-end"><?php print Helper::formatprice($total_sum)?></th>
            </tr>
            </tfoot>
            <?php }?>
        </table>
    </div>
</div>
<?php print $this->tmp_html_end?>
<div class="clearfix"></div>
<input type="hidden" name="task">
</form>
</div>
<script>
jQuery(function(){
    function jshopStatDate(d){
        return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
    }
    function jshopStatPeriodFrom(period){
        var now = new Date(), from = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        switch(period){
            case 'week': from.setDate(from.getDate() - (from.getDay() + 6) % 7); break;
            case 'month': from.setDate(1); break;
            case 'year': from = new Date(now.getFullYear(), 0, 1); break;
        }
        return jshopStatDate(from);
    }
    var jshopStatActive = false;
    jQuery('.jshop_stat_orders [data-period]').each(function(){
        var btn = jQuery(this);
        if (!jshopStatActive && jQuery('#date_from').val() == jshopStatPeriodFrom(btn.data('period')) && jQuery('#date_to').val() == jshopStatDate(new Date())){
            btn.removeClass('btn-outline-secondary').addClass('btn-secondary active');
            jshopStatActive = true;
        }
    }).on('click', function(){
        jQuery('#date_from').val(jshopStatPeriodFrom(jQuery(this).data('period')));
        jQuery('#date_to').val(jshopStatDate(new Date()));
        document.adminForm.submit();
    });
    jQuery('#jshop_stat_clear').on('click', function(){
        jQuery('#date_from, #date_to').val('');
        jQuery('#status_id, #payment_id').val('0');
        document.adminForm.submit();
    });
	jshopAdmin.setMainMenuActive('<?php print Uri::base()?>index.php?option=com_jshopping&controller=other');
});
</script>