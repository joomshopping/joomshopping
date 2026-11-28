<?php
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$rows=$this->rows; $count=count ($rows); $i=0;
$saveOrder = $this->filter_order_Dir=="asc" && $this->filter_order=="ordering";
$jshopConfig = JSFactory::getConfig();
if ($saveOrder){
    $saveOrderingUrl = 'index.php?option=com_jshopping&controller=productfieldvalues&task=saveorder&tmpl=component&ajax=1';
	Joomla\CMS\HTML\HTMLHelper::_('draggablelist.draggable');
}
?>

<div id="j-main-container" class="j-main-container">
    <?php HelperAdmin::displaySubmenuOptions("productfields");;?>
    <form action="index.php?option=com_jshopping&controller=productfieldvalues&field_id=<?php print $this->field_id?>" method="post" name="adminForm" id="adminForm">

    <?php print $this->tmp_html_start?>

    <div class="js-filters">

        <?php print $this->tmp_html_filter?>

        <div>
            <?php echo $this->filterinput['publish']?>
        </div>
        <div>
            <?php echo $this->filterinput['used']?>
        </div>
        <div>
            <input name="filter[search]" value="<?php echo htmlspecialchars($this->ifilter['search'] ?? '');?>" class="form-control" placeholder="<?php print Text::_('JSHOP_SEARCH')?>" type="text">
        </div>        
        <div>
            <span class="input-group-btn">
                <button type="submit" class="btn btn-secondary hasTooltip" title="<?php print Text::_('JSHOP_SEARCH')?>">
                    <span class="icon-search" aria-hidden="true"></span>
                </button>
                <button type="button" class="btn btn-secondary hasTooltip js-stools-btn-clear"><?php echo Text::_('JSEARCH_FILTER_CLEAR'); ?></button>
            </span>
        </div>

        <?php print $this->tmp_html_filter_end?>

    </div>

    <table class="table table-striped">
    <thead>
    <tr>
        <th scope="col" style="width:1%" class="text-center d-none d-md-table-cell">
            <?php echo HTMLHelper::_('grid.sort', $this->filter_order!='ordering' ? '#' : '', 'ordering', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <th width="20">
          <input class="form-check-input" type="checkbox" name="checkall-toggle" value="" title="<?php echo Text::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
        </th>
        <th align="left">
          <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_TITLE'), 'name', $this->filter_order_Dir, $this->filter_order); ?>
          <?php print $this->tmp_html_name_sort_end?>
        </th>
	    <?php if ($jshopConfig->shop_mode == 1){?>
            <th width="50" class="center">
			    <?php echo Text::_('JSHOP_PRODUCTS')?>
            </th>
	    <?php }?>
        <th width="50" class="center">
            <?php echo Text::_('JSHOP_PUBLISH')?>
        </th>
        <th width="50" class="center">
            <?php echo Text::_('JSHOP_EDIT')?>
        </th>
        <th width="40" class="center">
            <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_ID'), 'id', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
      </tr>
    </thead>
    <tbody <?php if ($saveOrder) :?> class="js-draggable" data-url="<?php echo $saveOrderingUrl; ?>" data-direction="<?php echo strtolower($this->filter_order_Dir); ?>" data-nested="false"<?php endif; ?>>
    <?php foreach ($rows as $row){?>
    <tr class="row<?php echo $i % 2; ?>" data-draggable-group="1" item-id="<?php echo $row->id; ?>" parents="" level="1">
        <td class="order text-center d-none d-md-table-cell">
            <span class="sortable-handler <?php if (!$saveOrder) echo 'inactive';?>">
                <span class="icon-ellipsis-v" aria-hidden="true"></span>
            </span>
            <?php if ($saveOrder){ ?>
                <input type="text" class="hidden" name="order[]" value="<?php echo $row->ordering; ?>">
            <?php } ?>
        </td>
       <td>
         <?php echo HTMLHelper::_('grid.id', $i, $row->id);?>
       </td>
        <td>
	       <?php if ($row->count_products==0){?><i class="icon icon-exclamation-circle" title="<?php print Text::_('JSHOP_ITEM_NOT_USED')?>"></i><?php }?>
           <a href="index.php?option=com_jshopping&controller=productfieldvalues&task=edit&field_id=<?php print $this->field_id?>&id=<?php echo $row->id; ?>"><?php echo $row->name;?></a>
        </td>
	    <?php if ($jshopConfig->shop_mode == 1){?>
            <td class="center">
                <?php if ($row->count_products){?>
                <a href="index.php?option=com_jshopping&controller=products&category_id=0&limitstart=0&extra_field_id=<?php print $this->field_id?>&extra_field_value_id=<?php print $row->id?>"><?php echo $row->count_products?></a>
                <?php }else{?>
                <?php echo $row->count_products?>
                <?php }?>
            </td>
	    <?php }?>
        <td class="center">
            <?php echo HTMLHelper::_('jgrid.published', $row->publish == -1 ? -2 : $row->publish, $i);?>
        </td>
        <td class="center">
            <a class="btn btn-micro btn-nopad" href='index.php?option=com_jshopping&controller=productfieldvalues&task=edit&field_id=<?php print $this->field_id?>&id=<?php print $row->id;?>'>
                <i class="icon-edit"></i>
            </a>
        </td>
        <td class="center">
            <?php print $row->id;?>
        </td>
    </tr>
    <?php
    $i++;
    }
    ?>
    </tbody>
    </table>

    <input type="hidden" name="filter_order" value="<?php echo $this->filter_order?>" />
    <input type="hidden" name="filter_order_Dir" value="<?php echo $this->filter_order_Dir?>" />
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="hidemainmenu" value="0" />
    <input type="hidden" name="boxchecked" value="0" />
    <?php print $this->tmp_html_end?>
    <?php print HTMLHelper::_('form.token');?>
    </form>
</div>