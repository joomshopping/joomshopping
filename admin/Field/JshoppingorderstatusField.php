<?php
/**
 * @version      5.11.0 23.11.2026
 * @author       MAXXmarketing GmbH
 * @package      Jshopping
 * @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
 * @license      GNU/GPL
 */

namespace Joomla\Component\Jshopping\Administrator\Field;

defined('_JEXEC') or die;


use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;

class JshoppingorderstatusField extends ListField
{
	protected $type = 'jshoppingorderstatus';

	protected function getOptions(): array
	{
		$options = [];
		require_once(JPATH_SITE . '/components/com_jshopping/bootstrap.php');
		$list = JSFactory::getModel("orderstatus")->getListItems(['publish' => 1, 'current' => $this->value]);
		
		$default = $this->element['default'] ?? null;
        if (isset($default) && ((string)$default) === '') {
            $options[] = HTMLHelper::_('select.option', '', '');
        }
		
		foreach ($list as $status) {
			$options[] = HTMLHelper::_('select.option', $status->status_id, $status->name);
		}
		return $options;
	}
}