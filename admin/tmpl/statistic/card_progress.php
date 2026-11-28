<?php
/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

$percent = $item['total'] ? round($item['active'] / $item['total'] * 100) : 0;
?>
<div class="col">
    <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="me-2">
                    <div class="text-muted small jshop_stat_title"><?php print $item['title']?></div>
                    <div class="fs-3 fw-bold lh-1"><?php print (int)$item['total']?></div>
                </div>
                <span class="jshop_stat_icon bg-<?php print $item['color']?> text-white"><span class="<?php print $item['icon']?>" aria-hidden="true"></span></span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span><?php print $item['label']?>: <b><?php print (int)$item['active']?></b></span>
                <span class="text-muted"><?php print $percent?>%</span>
            </div>
            <div class="progress" style="height:6px;">
                <div class="progress-bar bg-<?php print $item['color']?>" role="progressbar" style="width:<?php print $percent?>%" aria-valuenow="<?php print $percent?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <?php if (!empty($item['extra'])){?>
            <ul class="list-unstyled small mb-0 mt-2">
                <?php foreach($item['extra'] as $extra){?>
                <li class="d-flex justify-content-between"><span><?php print $extra['label']?></span><span class="badge bg-<?php print $item['color']?>"><?php print (int)$extra['value']?></span></li>
                <?php }?>
            </ul>
            <?php }?>
        </div>
    </div>
</div>
