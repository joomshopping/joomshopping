<?php
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\CMS\Language\Text;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\CMS\Session\Session;

/**
* @version      5.10.0 27.10.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
use Joomla\Component\Jshopping\Site\Lib\Csv;
use Joomla\Component\Jshopping\Site\Lib\UploadFile;
use Joomla\CMS\Toolbar\ToolbarHelper;
defined('_JEXEC') or die();

class IeSimpleImport extends IeController{
    
    function view(){
        $app = Factory::getApplication();
        $jshopConfig = JSFactory::getConfig();
        $ie_id = $this->ie_id;
        $_importexport = JSFactory::getTable('ImportExport'); 
        $_importexport->load($ie_id);
        $name = $_importexport->get('name');
        $ie_params = $this->getIeParams($_importexport);
            
        ToolbarHelper::title(Text::_('JSHOP_IMPORT'). ' "'.$name.'"', 'generic.png' ); 
        ToolbarHelper::custom("backtolistie", "arrow-left", 'arrow-left', Text::_('JSHOP_BACK_TO').' "'.Text::_('JSHOP_PANEL_IMPORT_EXPORT').'"', false );        
        ToolbarHelper::spacer();
        ToolbarHelper::save("save", Text::_('JSHOP_IMPORT'));    
        
        include(dirname(__FILE__)."/form.php");  
    }

    function save(){
        $app = Factory::getApplication();
        if ($app->isClient('administrator')){
            Session::checkToken() or die('Invalid Token');
        }
        $jshopConfig = JSFactory::getConfig();

        $ie_id = $app->input->getInt("ie_id");
        if (!$ie_id) $ie_id = $this->get('ie_id');
        
        $lang = JSFactory::getLang();
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        
        $_importexport = JSFactory::getTable('ImportExport'); 
        $_importexport->load($ie_id);
        $alias = $_importexport->get('alias');
        $_importexport->set('endstart', time());
        $ie_params = $this->getIeParams($_importexport);
        $params = $app->input->getVar("params");
        if (is_array($params) && $app->isClient('administrator')){
            $ie_params = $params;
        }
        $ie_params['encoding'] = $this->getSafeEncoding($ie_params['encoding'] ?? '');
        $this->setIeParams($_importexport, $ie_params);
        $_importexport->store();
                
        //get list tax
        $query = "SELECT tax_id, tax_value FROM `#__jshopping_taxes`";
        $db->setQuery($query);        
        $rows = $db->loadObjectList();
        $listTax = array();
        foreach($rows as $row){
            $listTax[intval($row->tax_value)] = $row->tax_id;
        }
        
        //get list category
        $query = "SELECT category_id as id, `".$lang->get("name")."` as name FROM `#__jshopping_categories`";
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        $listCat = array();
        foreach($rows as $row){
            $listCat[$row->name] = $row->id;
        }
        
        $_products = JSFactory::getModel('products');
        
        $dir = $jshopConfig->importexport_path.$alias."/";
        
        $upload = new UploadFile($_FILES['file']);
        $upload->setAllowFile(array('csv'));
        $upload->setDir($dir);
        if ($upload->upload()){
            $filename = $dir."/".$upload->getName();
            @chmod($filename, $jshopConfig->upload_file_chmod);
            $csv = new Csv();
            $data = $csv->read($filename);
            if (is_array($data)){                
                foreach($data as $k=>$row){                    
                    if (count($row)<2 || $k==0) continue;
                                        
                    $tax_value = intval($row[5]);                    
                    if (!isset($listTax[$tax_value])){
                        $tax = JSFactory::getTable('tax');
                        $tax->set('tax_name', $tax_value);
                        $tax->set('tax_value', $tax_value);
                        $tax->store();
                        $listTax[$tax_value] = $tax->get("tax_id");                        
                    }
                    
                    $category_name = mb_convert_encoding((string)$row[6], 'UTF-8', $ie_params['encoding']);
                    if (!isset($listCat[$category_name]) && $category_name!=""){
                        $cat = JSFactory::getTable("category");
                        $query = "SELECT max(ordering) FROM `#__jshopping_categories`";
                        $db->setQuery($query);        
                        $ordering = $db->loadResult() + 1;
                        $cat->set($lang->get("name"), $category_name);
                        $cat->set("products_page", $jshopConfig->count_products_to_page);
                        $cat->set("products_row", $jshopConfig->count_products_to_row);
                        $cat->set("category_publish", 0);
                        $cat->set("ordering", $ordering);                        
                        $cat->store();
                        $listCat[$category_name] = $cat->get("category_id");                        
                    }
                    
                    
                    $product = JSFactory::getTable('product');
                    $product->set("product_ean", $row[1]);
                    $product->set("product_quantity", $row[2]);
                    $product->set("product_date_added", $row[3]);
                    $product->set("product_price", $row[4]);
                    $product->set("min_price", $row[4]);
                    $product->set("product_tax_id", $listTax[$tax_value]);                                        
                    $product->set("currency_id", $jshopConfig->mainCurrency);
                    $product->set($lang->get("name"), mb_convert_encoding((string)$row[7], 'UTF-8', $ie_params['encoding']));
                    $product->set($lang->get("short_description"), mb_convert_encoding((string)$row[8], 'UTF-8', $ie_params['encoding']));
                    $product->set($lang->get("description"), mb_convert_encoding((string)$row[9], 'UTF-8', $ie_params['encoding']));
                    $product->store();
                    $product_id = $product->get("product_id");
                    $category_id = $listCat[$category_name];
                    if ($category_name!="" && $category_id){
                        $_products->setCategoryToProduct($product_id, array($category_id));
                    }
                    
                    unset($product);
                }
            }
            @unlink($filename);
        }else{            
            JSError::raiseWarning("", Text::_('JSHOP_ERROR_UPLOADING'));
        }
                
        if (!$app->input->getInt("noredirect")){
            $app->redirect("index.php?option=com_jshopping&controller=importexport&task=view&ie_id=".$ie_id);
        }
    }
    
}