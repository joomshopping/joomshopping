<?php
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\Component\Jshopping\Administrator\Helper\HelperAdmin;
use Joomla\CMS\Language\Text;

/**
* @version      5.11.0 24.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
defined('_JEXEC') or die();
$jshopConfig=JSFactory::getConfig();
OutputFilter::objectHTMLSafe($jshopConfig, ENT_QUOTES);
$vendor=$this->vendor;
$lists=$this->lists;
HTMLHelper::_('bootstrap.tooltip');
?>

<div id="j-main-container" class="j-main-container">
<?php HelperAdmin::displaySubmenuConfigs('storeinfo');?>
<div class="jshop_edit">
<form action="index.php?option=com_jshopping&controller=config" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
<?php print $this->tmp_html_start?>
<input type="hidden" name="task" value="">
<input type="hidden" name="tab" value="5">
<input type="hidden" name="vendor_id" value="<?php print $vendor->id;?>">

<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_STORE_INFO')?></h3>
  <div class="card-body">
    <table class="admintable table-striped" width="100%" >
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_NAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_SHOP_NAME', Text::_('JSHOP_STORE_NAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="shop_name" value="<?php echo $vendor->shop_name?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_COMPANY')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_COMPANY_NAME', Text::_('JSHOP_STORE_COMPANY'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="company_name" value="<?php echo $vendor->company_name?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_URL')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_URL', Text::_('JSHOP_STORE_URL'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="url" value="<?php echo $vendor->url?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_LOGO')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_LOGO', Text::_('JSHOP_LOGO'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="logo" value="<?php echo $vendor->logo?>" />
     </td>
    </tr>    
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_ADRESS')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADRESS', Text::_('JSHOP_STORE_ADRESS'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="adress" value="<?php echo $vendor->adress?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_CITY')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_CITY', Text::_('JSHOP_STORE_CITY'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="city" value="<?php echo $vendor->city?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_ZIP')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_ZIP', Text::_('JSHOP_STORE_ZIP'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="zip"  value="<?php echo $vendor->zip?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_STATE')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_STATE', Text::_('JSHOP_STORE_STATE'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="state" value="<?php echo $vendor->state?>" />
     </td>
    </tr>
    <tr>
     <td class="key">
       <?php echo Text::_('JSHOP_STORE_COUNTRY')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_COUNTRY', Text::_('JSHOP_STORE_COUNTRY'))?>
     </td>
     <td>
       <?php echo $lists['countries'];?>
     </td>
    </tr>    
    </table>
  </div>
</div>


<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_CONTACT_INFO')?></h3>
  <div class="card-body">
    <table class="admintable table-striped" width="100%" >
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_CONTACT_FIRSTNAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_F_NAME', Text::_('JSHOP_CONTACT_FIRSTNAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="f_name" value="<?php echo $vendor->f_name?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_CONTACT_LASTNAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_L_NAME', Text::_('JSHOP_CONTACT_LASTNAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="l_name" value="<?php echo $vendor->l_name?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_CONTACT_MIDDLENAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_MIDDLENAME', Text::_('JSHOP_CONTACT_MIDDLENAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="middlename" value="<?php echo $vendor->middlename?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_CONTACT_PHONE')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PHONE', Text::_('JSHOP_CONTACT_PHONE'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="phone" value="<?php echo $vendor->phone?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_CONTACT_FAX')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_FAX', Text::_('JSHOP_CONTACT_FAX'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="fax" value="<?php echo $vendor->fax?>" />
     </td>
    </tr> 
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_EMAIL')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_EMAIL', Text::_('JSHOP_EMAIL'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="email" value="<?php echo $vendor->email?>" />
     </td>
    </tr>
    </table>
</div>
</div>


<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_BANK')?></h3>
  <div class="card-body">
    <table class="admintable table-striped" width="100%" >
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_BANK_NAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_BANK_INFO', Text::_('JSHOP_BENEF_BANK_NAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_bank_info" value="<?php echo $vendor->benef_bank_info?>" />
     </td>
    </tr>

    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_BIC')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_BIC', Text::_('JSHOP_BENEF_BIC'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_bic" value="<?php echo $vendor->benef_bic?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_CONTO')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_CONTO', Text::_('JSHOP_BENEF_CONTO'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_conto" value="<?php echo $vendor->benef_conto?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_PAYEE')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_PAYEE', Text::_('JSHOP_BENEF_PAYEE'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_payee" value="<?php echo $vendor->benef_payee?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_IBAN')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_IBAN', Text::_('JSHOP_BENEF_IBAN'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_iban" value="<?php echo $vendor->benef_iban?>" />
     </td>
    </tr>
	<tr>
		<td class="key">
			<?php echo Text::_('JSHOP_BIC_BIC')?>
			<?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_BIC_BIC', Text::_('JSHOP_BIC_BIC'))?>
		</td>
		<td>
			<input size="55" type = "text" class = "inputbox form-control" name = "benef_bic_bic" value = "<?php echo $vendor->benef_bic_bic?>" />
		</td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_BENEF_SWIFT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_BENEF_SWIFT', Text::_('JSHOP_BENEF_SWIFT'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="benef_swift" value="<?php echo $vendor->benef_swift?>" />
     </td>
    </tr>
    </table>
  </div>
</div>

<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_INTERM_BANK')?></h3>
  <div class="card-body">    
    <table class="admintable table-striped" width="100%" >
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_INTERM_NAME')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_INTERM_NAME', Text::_('JSHOP_INTERM_NAME'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="interm_name" value="<?php echo $vendor->interm_name?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_INTERM_SWIFT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_INTERM_SWIFT', Text::_('JSHOP_INTERM_SWIFT'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="interm_swift" value="<?php echo $vendor->interm_swift?>" />
     </td>
    </tr>
    </table>
</div>
</div>

<div class="card jshop_edit">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_STORE_INFO')?></h3>
  <div class="card-body">
    <table class="admintable table-striped" width="100%" >
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_IDENTIFICATION_NUMBER')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_IDENTIFICATION_NUMBER', Text::_('JSHOP_IDENTIFICATION_NUMBER'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="identification_number" value="<?php echo $vendor->identification_number?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_TAX_NUMBER')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_TAX_NUMBER', Text::_('JSHOP_TAX_NUMBER'))?>
     </td>
     <td>
       <input size="55" type="text" class="inputbox form-control" name="tax_number" value="<?php echo $vendor->tax_number?>" />
     </td>
    </tr>
    <tr>
     <td  class="key">
       <?php echo Text::_('JSHOP_ADDITIONAL_INFORMATION')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_ADDITIONAL_INFORMATION', Text::_('JSHOP_ADDITIONAL_INFORMATION'))?>
     </td>
     <td>
        <textarea rows="5" cols="55" name="additional_information" class = "form-control"><?php echo $vendor->additional_information?></textarea>
     </td>
    </tr>
    </table>
  </div>
</div>

<?php if ($jshopConfig->generate_pdf) { ?>
<div class="card jshop_edit" id="jshop_pdf_config">
<h3 class="card-header bg-primary text-white"><?php echo Text::_('JSHOP_PDF_CONFIG')?></h3>
  <div class="card-body">
    <table class="admintable table-striped" width="100%" >
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_PDF_HEADER')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_HEADER', Text::_('JSHOP_PDF_HEADER'))?>
    </td>
    <td>
        <?php if ($this->pdf_images['header']){?>
            <div class="mb-2">
                <img src="<?php print $this->pdf_images['header']?>" style="max-width:300px;max-height:150px;" alt="" />
            </div>
            <div class="form-check mb-2">
                <input type="checkbox" class="form-check-input" name="delete_pdf_header" id="delete_pdf_header" value="1" />
                <label class="form-check-label" for="delete_pdf_header"><?php print Text::_('JSHOP_DELETE_IMAGE')?></label>
            </div>
        <?php }?>
        <input size="55" type="file" name="header" value="" />
    </td>
    </tr>

    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_WIDTH')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_HEADER_WIDTH', Text::_('JSHOP_IMAGE_WIDTH'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_parameters[pdf_header_width]" value="<?php echo $jshopConfig->pdf_header_width?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_HEIGHT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_HEADER_HEIGHT', Text::_('JSHOP_IMAGE_HEIGHT'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_parameters[pdf_header_height]" value="<?php echo $jshopConfig->pdf_header_height?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_LEFT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_HEADER_LEFT', Text::_('JSHOP_IMAGE_LEFT'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_header_left" value="<?php echo (int)$jshopConfig->pdf_header_left?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_TOP')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_HEADER_TOP', Text::_('JSHOP_IMAGE_TOP'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_header_top" value="<?php echo (int)$jshopConfig->pdf_header_top?>" />
    </td>
    </tr>
    <tr>
    <td> </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_PDF_FOOTER')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_FOOTER', Text::_('JSHOP_PDF_FOOTER'))?>
    </td>
    <td>
        <?php if ($this->pdf_images['footer']){?>
            <div class="mb-2">
                <img src="<?php print $this->pdf_images['footer']?>" style="max-width:300px;max-height:150px;" alt="" />
            </div>
            <div class="form-check mb-2">
                <input type="checkbox" class="form-check-input" name="delete_pdf_footer" id="delete_pdf_footer" value="1" />
                <label class="form-check-label" for="delete_pdf_footer"><?php print Text::_('JSHOP_DELETE_IMAGE')?></label>
            </div>
        <?php }?>
        <input size="55" type="file" name="footer" value="" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_WIDTH')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_FOOTER_WIDTH', Text::_('JSHOP_IMAGE_WIDTH'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_parameters[pdf_footer_width]" value="<?php echo $jshopConfig->pdf_footer_width?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_HEIGHT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_FOOTER_HEIGHT', Text::_('JSHOP_IMAGE_HEIGHT'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_parameters[pdf_footer_height]" value="<?php echo $jshopConfig->pdf_footer_height?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_LEFT')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_FOOTER_LEFT', Text::_('JSHOP_IMAGE_LEFT'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_footer_left" value="<?php echo (int)$jshopConfig->pdf_footer_left?>" />
    </td>
    </tr>
    <tr>
    <td  class="key">
       <?php echo Text::_('JSHOP_IMAGE_TOP')?>
       <?php print HelperAdmin::helpPopup('JSHOP_HELP_PDF_FOOTER_TOP', Text::_('JSHOP_IMAGE_TOP'))?>
    </td>
    <td>
        <input size="55" type="text" class="inputbox form-control" name="pdf_footer_top" value="<?php echo (int)$jshopConfig->pdf_footer_top?>" />
    </td>
    </tr>
    <tr>
    <td class="key">
        <?php print Text::_('JSHOP_PDF_PREVIEW_INFO1')?>
    </td>
    <td>
        <a class="btn btn-secondary" id="jshop_pdf_preview" target="_blank" href="index.php?option=com_jshopping&controller=config&task=preview_pdf&config_id=<?php echo $jshopConfig->id?>"><?php echo Text::_('JSHOP_PDF_PREVIEW')?></a>
    </td>
    </tr>
    </table>
    <script>
    (function(){
        var box = document.getElementById('jshop_pdf_config');
        var btn = document.getElementById('jshop_pdf_preview');
        var disable = function(){
            btn.classList.add('disabled');
            btn.setAttribute('aria-disabled', 'true');
            btn.setAttribute('tabindex', '-1');
        };
        box.addEventListener('input', disable);
        box.addEventListener('change', disable);
    })();
    </script>

  </div>
</div>
<?php } ?>

<?php $pkey="etemplatevar";if ($this->$pkey){print $this->$pkey;}?>
<?php print $this->tmp_html_end?>
<?php print HTMLHelper::_('form.token');?>
</form>
</div>
</div>