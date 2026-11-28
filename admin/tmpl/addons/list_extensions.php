<?php
/**
* @version      5.10.0 09.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();

use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;

/** @var array $ext_rows modules / plugins rows of the addons list */
/** @var int $num row number */
?>
<?php foreach($ext_rows as $row){?>
<tr class="row<?php print $num % 2;?> addons-extension addons-<?php print $row->type?>">
    <td>
        <?php print $num + 1;?>
    </td>
    <td>
        <?php if ($row->type == 'plugin'){?>
            <span class="badge bg-info" title="<?php print Text::_('JSHOP_PLUGIN')?>">P</span>
        <?php }else{?>
            <span class="badge bg-success" title="<?php print Text::_('JSHOP_MODULE')?>">M</span>
        <?php }?>
    </td>
    <td>
        <?php print htmlspecialchars($row->name);?>
        <div class="small text-muted">
            <?php if ($row->type == 'plugin'){?>
                <?php print htmlspecialchars($row->folder.'/'.$row->element)?>
            <?php }else{?>
                <?php print htmlspecialchars($row->element)?><?php if ($row->client_id){?> (<?php print Text::_('JADMINISTRATOR')?>)<?php }?>
            <?php }?>
            <a href="<?php print $row->manager_url?>" title="<?php print Text::_('JSHOP_SEARCH')?>"><i class="icon-search"></i></a>
        </div>
    </td>
    <td>
        <?php if (isset($row->avialable_version_update)){?>
            <div class="avialable_version_update">
                <?php if (isset($row->url_update)){?>
                    <a class="a_addon_update" xhref="<?php print $row->url_update?>" j_ver="<?php print $row->web_addon->last_file->j_ver ?? ''?>" js_ver="<?php print $row->web_addon->last_file->js_ver ?? ''?>">
                        <?php print $row->version?>
                        <i class="icon-refresh"></i>
                    </a>
                <?php }else{?>
                    <?php print $row->version?>
                <?php }?>
            </div>
        <?php }else{?>
            <?php print $row->version;?>
        <?php }?>
    </td>
    <?php if ($this->config->disable_admin['addons_catalog'] == 0) {?>
    <td>
        <?php if (isset($row->last_version)){?>
            <div <?php if (isset($row->avialable_version_update)){?>class="latest"<?php }?>>
                <a target="_blank" href="<?php print $row->catalog_url?>">
                    <?php print $row->last_version?>
                </a>
            </div>
        <?php }?>
    </td>
    <?php }?>
    <td class="center"></td>
    <td class="center">
        <?php if ($row->config_url){?>
        <a class="btn btn-micro btn-nopad" href="<?php print $row->config_url?>">
            <i class="icon-edit"></i>
        </a>
        <?php }?>
    </td>
    <td class="center"></td>
    <td class="center">
        <a class="tbody-icon" href="index.php?option=com_jshopping&controller=addons&task=extpublish&id=<?php print $row->extension_id?>&value=<?php print $row->enabled ? 0 : 1?>&<?php print Session::getFormToken()?>=1"
            title="<?php print Text::_($row->enabled ? 'JSHOP_UNPUBLISH' : 'JSHOP_PUBLISH')?>">
            <?php if ($row->enabled){?>
                <span class="icon-publish" aria-hidden="true"></span>
            <?php }else{?>
                <span class="icon-unpublish" aria-hidden="true"></span>
            <?php }?>
        </a>
    </td>
    <td class="center">
        <a class="btn btn-micro btn-nopad" href="index.php?option=com_jshopping&controller=addons&task=extremove&id=<?php print $row->extension_id?>&<?php print Session::getFormToken()?>=1"
            onclick="return confirm('<?php print Text::_('JSHOP_DELETE_ALL_DATA')?>')">
            <i class="icon-delete"></i>
        </a>
    </td>
    <td class="center">
        <?php print $row->extension_id;?>
    </td>
</tr>
<?php $num++;}?>
