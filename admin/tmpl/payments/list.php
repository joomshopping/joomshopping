<?php
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$rows = $this->rows;
$count = count($rows);
$i = 0;
$saveOrder = $this->filter_order_Dir=="asc" && $this->filter_order=="payment_ordering";
if ($saveOrder){
    $saveOrderingUrl = 'index.php?option=com_jshopping&controller=payments&task=saveorder&tmpl=component&ajax=1';
	Joomla\CMS\HTML\HTMLHelper::_('draggablelist.draggable');
}
?>

<div id="j-main-container" class="j-main-container">
    <?php HelperAdmin::displaySubmenuOptions();?>
    <form action="index.php?option=com_jshopping&controller=payments" method="post" name="adminForm" id="adminForm">
    <?php print $this->tmp_html_start?>

    <div class="js-filters">
        <?php print $this->tmp_html_filter ?? ''?>
        <div>
            <?php print $this->filterinput['publish']?>
        </div>
        <div>
            <input name="filter[text_search]" value="<?php echo htmlspecialchars($this->ifilter['text_search'] ?? '');?>" class="form-control" placeholder="<?php print Text::_('JSHOP_SEARCH')?>" type="text">
        </div>
        <div>
            <button type="submit" class="btn btn-primary hasTooltip" title="<?php print Text::_('JSHOP_SEARCH')?>">
                <span class="icon-search" aria-hidden="true"></span>
            </button>
        </div>
        <div>
            <button type="button" class="btn btn-primary js-stools-btn-clear"><?php echo Text::_('JSEARCH_FILTER_CLEAR'); ?></button>
        </div>
        <?php print $this->tmp_html_filter_end ?? ''?>
    </div>

    <table class="table table-striped" width="70%">
    <thead>
      <tr>
        <th scope="col" style="width:1%" class="text-center d-none d-md-table-cell">
            <?php echo HTMLHelper::_('grid.sort', $this->filter_order!='payment_ordering' ? '#' : '', 'payment_ordering', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <th width="20">
          <input class="form-check-input" type="checkbox" name="checkall-toggle" value="" title="<?php echo Text::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
        </th>
        <th align="left">
          <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_TITLE'), 'name', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <th width="12%" align="left">
          <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_CODE'), 'payment_code', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <th width="15%" align="left">
          <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_ALIAS'), 'payment_class', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <?php echo $this->tmp_extra_column_headers?>
        <th width = "15%" align = "left">
            <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_SCRIPT_NAME'), 'scriptname', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
        <th width="50" class="center">
          <?php echo Text::_('JSHOP_PUBLISH')?>
        </th>
        <th width="50" class="center">
            <?php print Text::_('JSHOP_EDIT')?>
        </th>
        <th width="40" class="center">
            <?php echo HTMLHelper::_('grid.sort', Text::_('JSHOP_ID'), 'payment_id', $this->filter_order_Dir, $this->filter_order); ?>
        </th>
      </tr>
    </thead>
    <tbody <?php if ($saveOrder) :?> class="js-draggable" data-url="<?php echo $saveOrderingUrl; ?>" data-direction="<?php echo strtolower($this->filter_order_Dir); ?>" data-nested="false"<?php endif; ?>>
    <?php foreach($rows as $row){?>
    <tr class="row<?php echo $i % 2; ?>" data-draggable-group="1" item-id="<?php echo $row->payment_id; ?>" parents="" level="1">
        <td class="order text-center d-none d-md-table-cell">
            <span class="sortable-handler <?php if (!$saveOrder) echo 'inactive';?>">
                <span class="icon-ellipsis-v" aria-hidden="true"></span>
            </span>
            <?php if ($saveOrder){ ?>
                <input type="text" class="hidden" name="order[]" value="<?php echo $row->payment_ordering; ?>">
            <?php } ?>
        </td>
       <td>
         <?php echo HTMLHelper::_('grid.id', $i, $row->payment_id);?>
       </td>
       <td>
         <a title="<?php echo Text::_('JSHOP_EDIT_PAYMENT')?>" href="index.php?option=com_jshopping&controller=payments&task=edit&payment_id=<?php echo $row->payment_id; ?>"><?php echo $row->name;?></a>
       </td>
       <td>
         <?php echo $row->payment_code;?>
       </td>
       <td>
         <?php echo $row->payment_class;?>
       </td>
       <?php echo $row->tmp_extra_column_cells?>
       <td>
         <?php echo $row->scriptname;?>
       </td>
       <td class="center">
         <?php echo HTMLHelper::_('jgrid.published', $row->payment_publish == -1 ? -2 : $row->payment_publish, $i);?>
       </td>
       <td class="center">
            <a class="btn btn-micro btn-nopad" href='index.php?option=com_jshopping&controller=payments&task=edit&payment_id=<?php print $row->payment_id?>'>
                <i class="icon-edit"></i>
            </a>
       </td>
       <td class="center">
            <?php print $row->payment_id;?>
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
<script>
jQuery(function(){
	jshopAdmin.setMainMenuActive('<?php print Uri::base()?>index.php?option=com_jshopping&controller=other');
});
</script>