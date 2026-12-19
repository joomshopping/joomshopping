<?php
/**
* @version      5.11.2 19.12.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Helper;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Session\Session;
use Joomla\Component\Jshopping\Site\Lib\JSFactory;
use Joomla\Filesystem\Folder;
use Joomla\CMS\Installer\Installer;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Jshopping\Site\Helper\Error as JSError;
use Joomla\CMS\Date\Date;
use Joomla\Component\Jshopping\Site\Lib\TreeObjectList;
use Joomla\Component\Jshopping\Site\Lib\ShopItemMenu;

defined('_JEXEC') or die();

class Helper{
    
    public static function getJsFrontRequestController(){
        $input = Factory::getApplication()->input;
        $controller = $input->getCmd('controller');
        if (!$controller) $controller = $input->getCmd('view');
        if (!$controller) $controller = "category";
        return $controller;
    }
    
    /**
     * Fires the event "on{Class}{Function}{Name}" and returns the (modified) variables.
     * $function / $class override the caller's method / class name in the event name,
     * so that code moved into a new method keeps firing the old (legacy) event.
     */
    public static function js_add_trigger($vars = [], $name = '', $function = '', $class = ''){
        list(,$caller) = debug_backtrace();
        $caller['class'] = isset($caller['class']) ? $caller['class'] : "";
        if ($function != ''){
            $caller['function'] = $function;
        }
        if ($class != ''){
            $caller['class'] = $class;
        }
        $trigger_name = 'on'.ucfirst(str_replace('\\', '', $caller['class'])).ucfirst($caller['function']).ucfirst($name);
        Factory::getApplication()->triggerEvent($trigger_name, array(&$caller['object'], &$vars));
        return $vars;
    }

    public static function setMetaData($title, $keyword, $description, $params=null){
        $config = Factory::getConfig();
        $document =Factory::getDocument();
        if ($title=='' && $params && $params->get('page_title')!=''){
            $title = $params->get('page_title');
        }
        if ($keyword=='' && $params && $params->get('menu-meta_keywords')!=''){
            $keyword = $params->get('menu-meta_keywords');
        }
        if ($description=='' && $params && $params->get('menu-meta_description')!=''){
            $description = $params->get('menu-meta_description');
        }
        if ($config->get('sitename_pagetitles')==1){
            $title = $config->get('sitename')." - ".$title;
        }
        if ($config->get('sitename_pagetitles')==2){
            $title = $title." - ".$config->get('sitename');
        }
        $document->setTitle($title);
        $document->setMetadata('keywords',$keyword);
        $document->setMetadata('description',$description);
        if (!$params){
            $params = Factory::getApplication()->getParams();
        }
        if ($params->get('robots')){
            $document->setMetadata('robots', $params->get('robots'));
        }
    }

    public static function parseArrayToParams($array) {
        $str = '';
        foreach ($array as $key => $value) {
            $str .= $key."=".$value."\n";
        }
        return $str;
    }

    public static function parseParamsToArray($string) {
        $temp = explode("\n",$string);
		$array = [];
        foreach ($temp as $key => $value) {
            if(!$value) continue;
            $temp2 = explode("=",$value);
            $array[$temp2[0]] = $temp2[1];
        }
        return $array;
    }

    public static function getParseParamsSerialize($data){
        if ($data!=""){
            return unserialize($data, ['allowed_classes' => ['stdClass']]);
        }else{
            return [];
        }
    }

    public static function outputDigit($digit, $count_null) {
        $length = strlen(strval($digit));
        for ($i = 0; $i < $count_null - $length; $i++) {
            $digit = '0'.$digit;
        }
        return $digit;
    }

    public static function splitValuesArrayObject($array_object,$property_name) {
        $return = '';
        if (is_array($array_object)){
            foreach($array_object as $key=>$value){
                $return .= $array_object[$key]->$property_name.', ';
            }
            $return = "( ".substr($return,0,strlen($return) - 2)." )";
        }
        return $return;
    }

    public static function getTextNameArrayValue($names, $values){
        $return = '';
        foreach ($names as $key=>$value){
            $return .= $names[$key].": ".$values[$key]."\n";
        }
        return $return;
    }

    public static function strToHex($string){
        $hex='';
        for ($i=0;$i<strlen($string);$i++){
            $hex .= dechex(ord($string[$i]));
        }
        return $hex;
    }

    public static function hexToStr($hex){
        $string='';
        for ($i=0;$i<strlen($hex)-1;$i+=2){
            $string .= chr(hexdec($hex[$i].$hex[$i+1]));
        }
        return $string;
    }

    public static function insertValueInArray($value, &$array) {
        if ($key = array_search($value, $array)) return $key;
        $array[$value] = $value;
        ksort($array);
        return $key-1;
    }

    public static function appendExtendPathWay($array, $page) {
        $app =Factory::getApplication();
        $pathway = $app->getPathway();
        Factory::getApplication()->triggerEvent('onBeforeAppendExtendPathWay', array(&$array, &$page, &$pathway));
        foreach($array as $cat){
            $pathway->addItem($cat->name, self::SEFLink('index.php?option=com_jshopping&controller=category&task=view&category_id='.$cat->category_id, 1));
        }
        Factory::getApplication()->triggerEvent('onAfterAppendExtendPathWay', array(&$array, &$page, &$pathway));
    }

    public static function appendPathWay($page, $url = ""){
        $app =Factory::getApplication();
        $pathway = $app->getPathway();
        Factory::getApplication()->triggerEvent('onBeforeAppendPathWay', array(&$page, &$url, &$pathway));
        if ($url!=""){
            $pathway->addItem($page, $url);
        }else{
            $pathway->addItem($page);
        }
        Factory::getApplication()->triggerEvent('onAfterAppendPathWay', array(&$page, &$url, &$pathway));
    }

    public static function getMainCurrencyCode(){
        $jshopConfig = JSFactory::getConfig();
        $currency = JSFactory::getTable('currency');
        $currency->load($jshopConfig->mainCurrency);
    return $currency->currency_code;
    }

    public static function formatprice($price, $currency_code = null, $currency_exchange = 0, $style_currency = 0) {
        $jshopConfig = JSFactory::getConfig();
		$price = floatval($price);

        if ($currency_exchange){
            $price = $price * $jshopConfig->currency_value;
        }
        if ($jshopConfig->formatprice_style_currency_span && $style_currency!=-1){
            $style_currency = 1;
        }
        if (!$currency_code){
            $currency_code = $jshopConfig->currency_code;
        }
        if ($jshopConfig->decimal_count<0){
            $price = round($price, intval($jshopConfig->decimal_count));
        }
        $price = number_format($price, intval($jshopConfig->decimal_count), $jshopConfig->decimal_symbol, $jshopConfig->thousand_separator);
        if ($style_currency==1) $currency_code = '<span class="currencycode">'.$currency_code.'</span>';
        $return = str_replace("Symb", $currency_code, str_replace("00", $price, $jshopConfig->format_currency[$jshopConfig->currency_format]));
        extract(self::js_add_trigger(get_defined_vars(), "after"));
        return $return;
    }

    public static function formatEPrice($price){
        $jshopConfig = JSFactory::getConfig();
        return number_format($price, intval($jshopConfig->product_price_precision), '.', '');
    }

    public static function formatdate($date, $showtime = 0){
        if (self::datenull($date)) {
            return '';
        }
        $jshopConfig = JSFactory::getConfig();
        $format = $jshopConfig->store_date_format;
        if ($showtime) $format = $format." %H:%M:%S";
        return @strftime($format, strtotime($date));
    }

    public static function formattax($val){
        $jshopConfig = JSFactory::getConfig();
        $val = floatval($val);
        return str_replace(".", $jshopConfig->decimal_symbol, $val);
    }

    public static function formatweight($val, $unitid = 0, $show_unit = 1){
        $jshopConfig = JSFactory::getConfig();
        if (!$unitid){
            $unitid = $jshopConfig->main_unit_weight;
        }
        $units = JSFactory::getAllUnits();
        $unit = $units[$unitid];
        if ($show_unit){
            $sufix = " ".$unit->name;
        }else{
            $sufix = "";
        }
        $val = floatval($val);
        return str_replace(".", $jshopConfig->decimal_symbol, $val).$sufix;
    }

    public static function formatqty($val){
        return floatval($val);
    }

    public static function getRoundPriceProduct($price){
        $jshopConfig = JSFactory::getConfig();
        if ($jshopConfig->price_product_round){
            $price = round($price, intval($jshopConfig->decimal_count));
        }
        return $price;
    }

    public static function sprintCurrency($id, $field = 'currency_code'){
        $all_currency = JSFactory::getAllCurrency();
	return $all_currency[$id]->$field ?? null;
    }

    public static function sprintUnitWeight(){
        $jshopConfig = JSFactory::getConfig();
        $units = JSFactory::getAllUnits();
        $unit = $units[$jshopConfig->main_unit_weight];
    return $unit->name;
    }

    /**
    * get system language
    *
    * @param int $client (0 - site, 1 - admin)
    */
    public static function getAllLanguages($client=0){
        $pattern = '#(.*?)\(#is';
        $rows = [];
        $path = JPATH_ROOT.'/language';
        $dirs = Folder::folders($path);
        foreach($dirs as $dir){
            $files = Folder::files( $path.'/'.$dir, '^([-_A-Za-z]*)\.xml$' );
            foreach($files as $file){
                $data = Installer::parseXMLInstallFile($path.'/'.$dir.'/'.$file);
				if (!is_array($data) || strtolower($file) != 'install.xml') {
                    continue;
                }
                $row = new \StdClass();
                $row->descr = $data['name'];
                $row->language = $dir;
                $row->lang = substr($row->language, 0, 2);
                $row->name = $data['name'];
                preg_match($pattern, $row->name, $matches);
                if (isset($matches[1])) $row->name = trim($matches[1]);
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public static function installNewLanguages($defaultLanguage = "", $show_message = 1){
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $jshopConfig = JSFactory::getConfig();
        $session =Factory::getSession();
        $joomlaLangs = self::getAllLanguages();	
        $checkedlanguage = $session->get('jshop_checked_language');
        if (is_array($checkedlanguage)){
            $newlanguages = 0;
            foreach($joomlaLangs as $lang){
                if (!in_array($lang->language, $checkedlanguage)) $newlanguages++;
            }
            if ($newlanguages==0) return 0;
        }

        $query = "select * from #__jshopping_languages";
        $db->setQuery($query);
        $shopLangs = $db->loadObjectList();
        $shopLangsTag = [];
        foreach($shopLangs as $lang){
            $shopLangsTag[] = $lang->language;
        }

        if (!$defaultLanguage) $defaultLanguage = $jshopConfig->defaultLanguage;

        $checkedlanguage = [];
        $installed_new_lang = 0;

        foreach($joomlaLangs as $lang){
            $checkedlanguage[] = $lang->language;
            if (!in_array($lang->language, $shopLangsTag)){
                $ml = JSFactory::getLang();
                if ($ml->addNewFieldLandInTables($lang->language, $defaultLanguage)){
                    $installed_new_lang = 1;
                    $query = "insert into #__jshopping_languages set `language`='".$db->escape($lang->language)."', `name`='".$db->escape($lang->name)."', `publish`='1', ordering=1";
                    $db->setQuery($query);
                    $db->execute();
                    if ($show_message){
                        Factory::getApplication()->enqueueMessage(Text::_('JSHOP_INSTALLED_NEW_LANGUAGES').": ".$lang->name, 'notice');
                    }
                }
            }
        }
        $session->set("jshop_checked_language", $checkedlanguage);
        return 1;
    }

    public static function recurseTree($cat, $level, $all_cats, &$categories, $is_select){
        $probil = '';
        if ($is_select){
            for ($i = 0; $i < $level; $i++) {
                $probil .= '-- ';
            }
            $cat->name = ($probil . $cat->name);
            $categories[] = HTMLHelper::_('select.option', $cat->category_id, $cat->name, 'category_id', 'name');
        } else {
            $cat->level = $level;
            $categories[] = $cat;
        }
        foreach($all_cats as $categ) {
            if ($categ->category_parent_id == $cat->category_id){
                self::recurseTree($categ, ++$level, $all_cats, $categories, $is_select);
                $level--;
            }
        }
        return $categories;
    }

    public static function buildTreeCategory($publish = 1, $is_select = 1, $access = 1){
        $list = JSFactory::getTable('category')->getAllCategories($publish, $access, 'name');
        $tree = new TreeObjectList($list, array(
            'parent' => 'category_parent_id',
            'id' => 'category_id',
            'is_select' => $is_select
        ));
        return $tree->getList();
    }

    public static function _getCategoryParent($cat, $parent){
        $res = [];
        foreach($cat as $obj){
            if ($obj->category_parent_id == $parent){
                $res[] = $obj;
            }
        }
    return $res;
    }

    public static function _getResortCategoryTree(&$cats, $allcats){
        foreach($cats as $k=>$v){
            $cats_sub = self::_getCategoryParent($allcats, $v->category_id);
            if (count($cats_sub)){
                self::_getResortCategoryTree($cats_sub, $allcats);
            }
            $cats[$k]->subcat = $cats_sub;
        }
    }

    public static function getTreeCategory($publish = 1, $access = 1){
        $allcats = JSFactory::getTable('category')->getAllCategories($publish, $access, 'name');
        $cats = self::_getCategoryParent($allcats, 0);
        self::_getResortCategoryTree($cats, $allcats);
    return $cats;
    }

    /**
    * check date Format date yyyy-mm-dd
    */
    public static function checkMyDate($date) {
        if (trim($date)=="") return false;
        $arr = explode("-",$date);
    return checkdate($arr[1],$arr[2],$arr[0]);
    }

    public static function checkUserLogin(){
        $jshopConfig = JSFactory::getConfig();
        $user = Factory::getUser();
        header("Cache-Control: no-cache, must-revalidate");
        if(!$user->id) {
            $app =Factory::getApplication();
            $return = base64_encode($_SERVER['REQUEST_URI']);
            $session =Factory::getSession();
            $session->set("return", $return);
            $app->redirect(self::SEFLink('index.php?option=com_jshopping&controller=user&task=login', 1, 1, $jshopConfig->use_ssl));
            exit();
        }
    return 1;
    }

    /**
    * CSRF check for frontend forms.
    * Valid token - true. Missing/invalid token - false in strict mode (frontend_csrf_strict),
    * otherwise true (old templates without token). Plugins can change the result.
    */
    public static function checkFrontendToken($action = ''){
        $jshopConfig = JSFactory::getConfig();
        $app = Factory::getApplication();
        if ($app->input->post->get(Session::getFormToken(), '', 'alnum')){
            return true;
        }
        $result = !$jshopConfig->frontend_csrf_strict;
        $app->triggerEvent('onCheckFrontendToken', array(&$result, $action));
        return $result;
    }

    public static function addLinkToProducts(&$products, $default_category_id = 0, $useDefaultItemId = 0){
        $jshopConfig = JSFactory::getConfig();
        Factory::getApplication()->triggerEvent('onBeforeAddLinkToProducts', array(&$products, &$default_category_id, &$useDefaultItemId));
        foreach($products as $key=>$value){
            $category_id = (!$default_category_id)?($products[$key]->category_id):($default_category_id);
            if (!$category_id) $category_id = 0;
            $products[$key]->product_link = self::SEFLink('index.php?option=com_jshopping&controller=product&task=view&category_id='.$category_id.'&product_id='.$products[$key]->product_id, $useDefaultItemId);
            $products[$key]->buy_link = '';
            if ($jshopConfig->show_buy_in_category && !empty($products[$key]->_display_price)){
                if (!($jshopConfig->hide_buy_not_avaible_stock && ($products[$key]->product_quantity <= 0))){
                    $products[$key]->buy_link = self::SEFLink('index.php?option=com_jshopping&controller=cart&task=add&category_id='.$category_id.'&product_id='.$products[$key]->product_id, 1);
                }
            }
        }
    }

    public static function getJHost(){
        return $_SERVER["HTTP_HOST"];
    }

    public static function getClearHost(){
        return self::replaceWWW($_SERVER["HTTP_HOST"]);
    }

    public static function searchChildCategories($category_id,$all_categories,&$cat_search) {
        foreach ($all_categories as $all_cat) {
            if($all_cat->category_parent_id == $category_id) {
                Helper::searchChildCategories($all_cat->category_id, $all_categories, $cat_search);
                $cat_search[] = $all_cat->category_id;
            }
        }
    }
    public static function getDirectUrlItemId($url, $lang = ''){
        $shim = ShopItemMenu::getInstance($lang);
        return $shim->getIdByUrl($url);
    }

    public static function getThisURLMainPageShop(){
        $shopMainPageItemid = self::getShopMainPageItemid();
        $Itemid = Factory::getApplication()->input->getInt("Itemid");
    return ($shopMainPageItemid==$Itemid && $Itemid!=0);
    }

    public static function getShopMainPageItemid($lang=''){
    static $Itemid;
        if (!isset($Itemid[$lang])){
            $shim = ShopItemMenu::getInstance($lang);
            $Itemid[$lang] = $shim->getShop();
            if (!$Itemid[$lang]){
                $Itemid[$lang] = $shim->getProducts();
            }
        }
    return $Itemid[$lang];
    }

    public static function getShopManufacturerPageItemid($lang=''){
    static $Itemid;
        if (!isset($Itemid[$lang])){
            $shim = ShopItemMenu::getInstance($lang);
            $Itemid[$lang] = $shim->getManufacturer();
        }
    return $Itemid[$lang];
    }

    public static function getDefaultItemid($link = '', $search = '') {
        $Itemid = 0;
        $lang = '';
        if ($link!=''){
            $url = parse_url($link);
            if (isset($url['query'])) {
                parse_str($url['query'], $query);
            }
            if (isset($query['lang'])){
                $lang = $query['lang'];
            }
            if (isset($query)) {
                $shim = ShopItemMenu::getInstance($lang);
                $Itemid = $shim->getItemIdFromQuery($query, $search);
            }
        }
        if ($Itemid){
            return $Itemid;
        }else{
            return self::getShopMainPageItemid($lang);
        }
    }

    /**
    * set Sef Link
    *
    * @param string $link
    * @param int $useDefaultItemId - (0 - current itemid, 1 - shop page itemid, 2 -manufacturer itemid, 3 - direct item menu, 4 - by query item menu, 5 - by controller item menu)
    * @param int $redirect
    */
    public static function SEFLink($link, $useDefaultItemId = 1, $redirect = 0, $ssl=null){
        $app = Factory::getApplication();
        PluginHelper::importPlugin('jshoppingproducts');
        Factory::getApplication()->triggerEvent('onLoadJshopSEFLink', array(&$link, &$useDefaultItemId, &$redirect, &$ssl));
        $defaultItemid = self::getDefaultItemid($link);
        if ($useDefaultItemId==5){
            $Itemid = self::getDefaultItemid($link, 'by_controller');
        } elseif ($useDefaultItemId==4){
            $Itemid = self::getDefaultItemid($link, 'by_query');
        } elseif ($useDefaultItemId==3){
            $Itemid = self::getDirectUrlItemId($link);
        } elseif ($useDefaultItemId==2){
            $Itemid = self::getShopManufacturerPageItemid();
            if (!$Itemid) $Itemid = $defaultItemid;
        } elseif ($useDefaultItemId==1){
            $Itemid = $defaultItemid;
        } else {
            $Itemid = $app->input->getInt('Itemid');
            if (!$Itemid) $Itemid = $defaultItemid;
        }
        Factory::getApplication()->triggerEvent('onAfterLoadJshopSEFLinkItemid', array(&$Itemid, &$link, &$useDefaultItemId, &$redirect, &$ssl));
        if (!preg_match('/Itemid=/', $link) && $Itemid){
            if (!preg_match('/\?/', $link)) $sp = "?"; else $sp = "&";
            $link .= $sp.'Itemid='.$Itemid;
        }
        $link = Route::_($link, (($redirect) ? (false) : (true)), $ssl);
        if ($app->isClient('administrator')){
            $link = str_replace('/administrator', '', $link);
        }
    return $link;
    }

    public static function getFullUrlSefLink($link, $useDefaultItemId = 0, $redirect = 0, $ssl=null){
        $app = Factory::getApplication();
        $liveurlhost = Uri::getInstance()->toString(array("scheme",'host', 'port'));
        if ($app->isClient('administrator')) {
			$shop_item_id = self::getDefaultItemid($link);
            $router = Factory::getContainer()->get('Joomla\\CMS\\Router\\SiteRouter');
            if (!preg_match('/Itemid=/', $link)){
                if (!preg_match('/\?/', $link)) $sp = "?"; else $sp = "&";
                $link .= $sp."Itemid=".$shop_item_id;
            }
            $uri = $router->build($link);
            $url = $uri->toString();
            $fullurl = $liveurlhost.str_replace('/administrator', '', $url);
        }else{
            $fullurl = $liveurlhost.self::SEFLink($link, $useDefaultItemId, $redirect, $ssl);
        }
        return $fullurl;
    }

    public static function compareX64($a, $b, $comma_separated = 0){
        if (base64_encode($a) == $b) {
            return true;
        }
        if ($comma_separated && $b) {
            $items = explode(',', (string)base64_decode($b));
            return in_array($a, $items);
        }
        return false;
    }

    public static function replaceNbsp($string) {
    return (str_replace(" ","_",$string));
    }

    public static function replaceToNbsp($string) {
    return (str_replace("_"," ",$string));
    }

    public static function replaceWWW($str){
    return str_replace("www.","",$str);
    }

    public static function sprintRadioList($list, $name, $params, $key, $val, $actived = null, $separator = ' '){
        $html = "";
        $id = str_replace("[","",$name);
        $id = str_replace("]","",$id);
        foreach($list as $obj){
            $id_text = $id.$obj->$key;
            if ($obj->$key == $actived) $sel = ' checked="checked"'; else $sel = '';
            $html.='<span class="input_type_radio"><input type="radio" name="'.$name.'" id="'.$id_text.'" value="'.$obj->$key.'"'.$sel.' '.$params.'> <label for="'.$id_text.'">'.$obj->$val."</label></span>".$separator;
        }
    return $html;
    }

    // full path of $name inside $dir, or '' if the file does not exist or points outside $dir (../, symlink)
    public static function getFilePathInDir($dir, $name){
        $name = (string)$name;
        if ($name === '' || str_contains($name, "\0")) {
            return '';
        }
        $base = realpath($dir);
        $path = realpath($dir.'/'.$name);
        if ($base === false || $path === false || !str_starts_with($path, $base.DIRECTORY_SEPARATOR)) {
            return '';
        }
        return $path;
    }

    public static function getSafeFileName($name){
        return str_replace(array('..', '/', '\\'), '', (string)$name);
    }

    public static function unserializeData($data){
        return unserialize((string)$data, ['allowed_classes' => ['stdClass']]);
    }

    public static function isSafeSerialized($data){
        if (!is_string($data) || $data === ''){
            return true;
        }
        $value = @unserialize($data, ['allowed_classes' => ['stdClass']]);
        if ($value === false && $data !== serialize(false)){
            return false;
        }
        return self::hasOnlyStdClassObjects($value);
    }

    private static function hasOnlyStdClassObjects($value){
        if (is_object($value) && !($value instanceof \stdClass)){
            return false;
        }
        if (is_array($value) || is_object($value)){
            foreach((array)$value as $v){
                if (!self::hasOnlyStdClassObjects($v)){
                    return false;
                }
            }
        }
        return true;
    }

    public static function saveToLog($file, $text, $date_add = 1){
        $jshopConfig = JSFactory::getConfig();
        if (!$jshopConfig->savelog) return 0;
        if ($file=='paymentdata.log' && !$jshopConfig->savelogpaymentdata) return 0;
        $f = fopen($jshopConfig->log_path.$file, "a+");
		if ($f) {
            if ($date_add) {
                $text = self::getJsDate('now', 'Y-m-d H:i:s')." ".$text;
            }
			fwrite($f, $text."\r\n");
			fclose($f);
			return 1;
		} else {
			return 0;
		}
    }

    public static function displayTextJSC(){
        $conf = JSFactory::getConfig();
        if (self::getJsFrontRequestController()!='content' && !self::compareX64(self::replaceWWW(self::getJHost()),$conf->licensekod)){
            print $conf->copyrightText;
        }
    }

    public static function filterHTMLSafe(&$mixed, $quote_style=ENT_QUOTES, $exclude_keys='' ){
        if (is_object( $mixed )){
            foreach (get_object_vars( $mixed ) as $k => $v){
                if (is_array( $v ) || is_object( $v ) || $v == NULL) {
                    continue;
                }
                if (is_string( $exclude_keys ) && $k == $exclude_keys) {
                    continue;
                } else if (is_array( $exclude_keys ) && in_array( $k, $exclude_keys )) {
                    continue;
                }
                $mixed->$k = htmlspecialchars( $v, $quote_style, 'UTF-8' );
            }
        }
    }

    public static function saveAsPrice($val){
		if (!isset($val)) return 0;
        $val = str_replace(",", ".", $val);
        preg_match('/-?[0-9]+(\.[0-9]+)?/', $val, $matches);
        return isset($matches[0]) ? floatval($matches[0]) : 0;
    }

    public static function getPriceDiscount($price, $discount){
        return $price - ($price*$discount/100);
    }

    public static function getSeoSegment($str){
        return str_replace(":", "-", $str);
    }

    public static function setPrevSelLang($lang){
        $session =Factory::getSession();
        $session->set("js_history_sel_lang", $lang);
    }
    public static function getPrevSelLang(){
        $session =Factory::getSession();
        return $session->get("js_history_sel_lang");
    }

    public static function setFilterAlias($alias){
        $alias = str_replace(" ","-",$alias);
        $alias = (string) preg_replace('/[\x00-\x1F\x7F<>"\'$#%&\?\/\.\)\(\{\}\+\=\[\]\\\,:;]/', '', $alias);
        $alias = JString::strtolower($alias);
    return $alias;
    }

    public static function showMarkStar($rating){
        $jshopConfig = JSFactory::getConfig();
        $count = floor($jshopConfig->max_mark / $jshopConfig->rating_starparts);
        $star_width = $jshopConfig->rating_star_width;
        $width = $count * $star_width;
        $rating = round($rating);
        $width_active = intval($rating * $star_width / $jshopConfig->rating_starparts);
        $html = "<div class='stars_no_active' style='width:".$width."px'>";
        $html .= "<div class='stars_active' style='width:".$width_active."px'>";
        $html .= "</div>";
        $html .= "</div>";
    return $html;
    }

    public static function getNameImageLabel($id, $type = 1){
    static $listLabels;
        $jshopConfig = JSFactory::getConfig();
        if (!$jshopConfig->admin_show_product_labels) return "";
        if (!is_array($listLabels)){
            $productLabel = JSFactory::getTable('productlabel');
            $listLabels = $productLabel->getListLabels();
        }
		$obj = $listLabels[$id] ?? null;
        if ($type==1)
            return $obj->image ?? '';
        elseif ($type==3)
            return (int)($obj->publish ?? 0);
        else
            return $obj->name ?? '';
    }

    public static function getPriceFromCurrency($price, $currency_id = 0, $current_currency_value = 0){
        $jshopConfig = JSFactory::getConfig();
        if ($currency_id){
            $all_currency = JSFactory::getAllCurrency();
            $value = $all_currency[$currency_id]->currency_value ?? 1;
            if ($value == 0){
                $value = 1;
            }
            $pricemaincurrency = $price / $value;
        }else{
            $pricemaincurrency = $price;
        }
        if (!$current_currency_value){
            $current_currency_value = $jshopConfig->currency_value;
        }
    return floatval($pricemaincurrency) * floatval($current_currency_value);
    }

    public static function listProductUpdateData($products, $setUrl = 0){
        $app = Factory::getApplication();
        $jshopConfig = JSFactory::getConfig();
        $userShop = JSFactory::getUserShop();
        $taxes = JSFactory::getAllTaxes();
        if ($jshopConfig->product_list_show_manufacturer){
            $manufacturers = JSFactory::getAllManufacturer();
        }
        if ($jshopConfig->product_list_show_vendor){
            $vendors = JSFactory::getAllVendor();
        }
        if ($jshopConfig->show_delivery_time){
            $deliverytimes = JSFactory::getAllDeliveryTime();
        }

        $image_path = $jshopConfig->image_product_live_path;
        $noimage = $jshopConfig->noimage;

        PluginHelper::importPlugin('jshoppingproducts');        

        foreach($products as $key=>$value){
            $products[$key]->_tmp_var_start = "";
            $products[$key]->_tmp_var_image_block = "";
            $products[$key]->_tmp_var_bottom_foto = "";
            $products[$key]->_tmp_var_old_price_ext = "";
            $products[$key]->_tmp_var_bottom_price = "";
            $products[$key]->_tmp_var_bottom_old_price = "";
            $products[$key]->_tmp_var_price_ext  = "";
            $products[$key]->_tmp_var_top_buttons = "";
            $products[$key]->_tmp_var_buttons = "";
            $products[$key]->_tmp_var_bottom_buttons = "";
            $products[$key]->_tmp_var_end = "";
            $use_userdiscount = 1;
            $products[$key]->user_discount = 0;
            if ($jshopConfig->user_discount_not_apply_prod_old_price && $products[$key]->product_old_price>0){
                $use_userdiscount = 0;
            }else{
                $products[$key]->user_discount = $userShop->percent_discount;
            }
            $products[$key]->_original_product_price0 = $products[$key]->product_price;
            $app->triggerEvent('onListProductUpdateDataProduct', array(&$products, &$key, &$value, &$use_userdiscount));

            $products[$key]->_original_product_price = $products[$key]->product_price;
            $products[$key]->product_price_wp = $products[$key]->product_price;
            $products[$key]->product_price_default = 0;
            if ($jshopConfig->product_list_show_min_price){
                if ($products[$key]->min_price > 0) $products[$key]->product_price = $products[$key]->min_price;
            }
            $products[$key]->show_price_from = 0;
            if ($jshopConfig->product_list_show_min_price && $value->different_prices){
                $products[$key]->show_price_from = 1;
            }

            $products[$key]->product_price = self::getPriceFromCurrency($products[$key]->product_price, $products[$key]->currency_id);
            $products[$key]->product_old_price = self::getPriceFromCurrency($products[$key]->product_old_price, $products[$key]->currency_id);
            $products[$key]->product_price_wp = self::getPriceFromCurrency($products[$key]->product_price_wp, $products[$key]->currency_id);

            $products[$key]->product_price = self::getPriceCalcParamsTax($products[$key]->product_price, $products[$key]->tax_id);
            $products[$key]->product_old_price = self::getPriceCalcParamsTax($products[$key]->product_old_price, $products[$key]->tax_id);
            $products[$key]->product_price_wp = self::getPriceCalcParamsTax($products[$key]->product_price_wp, $products[$key]->tax_id);

            if ($products[$key]->user_discount && $use_userdiscount){
                if ($products[$key]->user_discount > 0) {
                    $products[$key]->product_price_default = $products[$key]->_original_product_price;
                    $products[$key]->product_price_default = self::getPriceFromCurrency($products[$key]->product_price_default, $products[$key]->currency_id);
                    $products[$key]->product_price_default = self::getPriceCalcParamsTax($products[$key]->product_price_default, $products[$key]->tax_id);
                }

                $products[$key]->product_price = self::getPriceDiscount($products[$key]->product_price, $products[$key]->user_discount);
                $products[$key]->product_old_price = self::getPriceDiscount($products[$key]->product_old_price, $products[$key]->user_discount);
                $products[$key]->product_price_wp = self::getPriceDiscount($products[$key]->product_price_wp, $products[$key]->user_discount);
            }

            if ($jshopConfig->list_products_calc_basic_price_from_product_price){
                $products[$key]->basic_price_info = self::getProductBasicPriceInfo($value, $products[$key]->product_price_wp);
            }else{
                $products[$key]->basic_price_info = self::getProductBasicPriceInfo($value, $products[$key]->product_price);
            }

            if ($value->tax_id){
                $products[$key]->tax = $taxes[$value->tax_id];
            } else {
				$products[$key]->tax = 0;
			}

            if ($jshopConfig->product_list_show_manufacturer && $value->product_manufacturer_id && isset($manufacturers[$value->product_manufacturer_id])){
                $products[$key]->manufacturer = $manufacturers[$value->product_manufacturer_id];
            }else{
                $products[$key]->manufacturer = new \stdClass();
                $products[$key]->manufacturer->name = '';
            }
            if ($jshopConfig->admin_show_product_extra_field){
                $products[$key]->extra_field = self::getProductExtraFieldForProduct($value);
            } else {
                $products[$key]->extra_field = '';
            }
			if ($jshopConfig->product_list_show_vendor && isset($vendors[$value->vendor_id])){
                $vendordata = $vendors[$value->vendor_id];
                $vendordata->products = self::SEFLink("index.php?option=com_jshopping&controller=vendor&task=products&vendor_id=".$vendordata->id,1);
                $products[$key]->vendor = $vendordata;
            }else{
                $products[$key]->vendor = '';
            }
            if ($jshopConfig->hide_delivery_time_out_of_stock && $products[$key]->product_quantity<=0){
                $products[$key]->delivery_times_id = 0;
                $value->delivery_times_id = 0;
            }
            if ($jshopConfig->show_delivery_time && isset($value->delivery_times_id) && $value->delivery_times_id) {
                $products[$key]->delivery_time = $deliverytimes[$value->delivery_times_id] ?? '';
            }else{
                $products[$key]->delivery_time = '';
            }
            $products[$key]->_display_price = self::getDisplayPriceForProduct($products[$key]->product_price);
            if (!$products[$key]->_display_price){
                $products[$key]->product_old_price = 0;
                $products[$key]->product_price_default = 0;
                $products[$key]->basic_price_info['price_show'] = 0;
                $products[$key]->tax = 0;
            }
            if ($jshopConfig->product_list_show_qty_stock){
                $products[$key]->qty_in_stock = Helper::getDataProductQtyInStock($products[$key]);
            }
            $image = self::getPatchProductImage($products[$key]->image, 'thumb');
            $products[$key]->product_name_image = $products[$key]->image;
            $products[$key]->product_thumb_image = $image;
            if (!$image) $image = $noimage;
            $products[$key]->image = $image_path."/".$image;
            $products[$key]->template_block_product = "product.php";
            if (!$jshopConfig->admin_show_product_labels) $products[$key]->label_id = null;
            if ($products[$key]->label_id && Helper::getNameImageLabel($products[$key]->label_id, 3) != 1) $products[$key]->label_id = null;
            if ($products[$key]->label_id){
                $image = Helper::getNameImageLabel($products[$key]->label_id);
                if ($image){
                    $products[$key]->_label_image = $jshopConfig->image_labels_live_path."/".$image;
                } else {
					$products[$key]->_label_image = null;
				}
                $products[$key]->_label_name = Helper::getNameImageLabel($products[$key]->label_id, 2);
            }
            if ($jshopConfig->display_short_descr_multiline){
                $products[$key]->short_description = nl2br($products[$key]->short_description ?? '');
            }            
            if ($jshopConfig->product_use_main_category_id && isset($products[$key]->main_category_id) && $products[$key]->main_category_id && self::checkCategoryAccess($products[$key]->main_category_id)) {
                $products[$key]->orig_category_id = $products[$key]->category_id;
                $products[$key]->category_id = $products[$key]->main_category_id;
            }
            if (!$jshopConfig->product_img_seo) {
                $products[$key]->img_alt = $products[$key]->name;
                $products[$key]->img_title = $products[$key]->name;
            } else {
                $main_image = self::getProductImageInfo($products[$key]->product_id, $products[$key]->product_name_image);
                $products[$key]->img_alt = $main_image->name ?? '';
                $products[$key]->img_title = $main_image->title ?? '';
            }
        }

        if ($setUrl){
            self::addLinkToProducts($products, 0, 1);
        }

        $app->triggerEvent('onListProductUpdateData', array(&$products));
    return $products;
    }

    public static function getProductImageInfo($product_id, $image_name) {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = "SELECT * FROM `#__jshopping_products_images` WHERE product_id=".$db->q($product_id)." AND image_name=".$db->q($image_name);
        $db->setQuery($query);
        return $db->loadObject();
    }

    public static function checkCategoryAccess($cat_id) {
		static $res = [];
		if (!isset($res[$cat_id])) {
			$app = Factory::getApplication();
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$user = Factory::getUser();
			$groups = implode(',', $user->getAuthorisedViewLevels());
			$adv_query =' AND cat.access IN ('.$groups.')';
			$query = "SELECT cat.category_id FROM `#__jshopping_categories` AS cat
				WHERE cat.category_publish=1 AND cat.category_id=".(int)$cat_id." ".$adv_query;
			$app->triggerEvent('onListProductUpdateDatacheckCategoryAccess', array(&$cat_id, &$query));
			$db->setQuery($query);
			$res[$cat_id] = ($db->loadResult() > 0);
		}
		return $res[$cat_id];
    }

    public static function getProductBasicPriceInfo($obj, $price){
        $jshopConfig = JSFactory::getConfig();
        $price_show = $obj->weight_volume_units!=0;

        if (!$jshopConfig->admin_show_product_basic_price || $price_show==0){
            return array("price_show"=>0);
        }

        $units = JSFactory::getAllUnits();
        $unit = $units[$obj->basic_price_unit_id];
        $basic_price = round($price, $jshopConfig->decimal_count) / $obj->weight_volume_units * $unit->qty;

        return array("price_show"=>$price_show, "basic_price"=>$basic_price, "name"=>$unit->name, "unit_qty"=>$unit->qty);
    }

    public static function getProductExtraFieldForProduct($product){
        $fields = JSFactory::getAllProductExtraField();
        $fieldvalues = JSFactory::getAllProductExtraFieldValue(1);
        $displayfields = JSFactory::getDisplayListProductExtraFieldForCategory($product->category_id);
        $rows = [];
        foreach($displayfields as $field_id){
            if (!isset($fields[$field_id]) || $fields[$field_id]->publish != 1) {
                continue;
            }
            $field_name = "extra_field_".$field_id;
            if ($fields[$field_id]->type != 1){
                if ($product->$field_name!=0 && $product->$field_name!=''){
                    $listid = explode(',', $product->$field_name);
                    $tmp = [];
                    foreach($listid as $extrafiledvalueid){
						if (isset($fieldvalues[$extrafiledvalueid])) {
							$tmp[] = $fieldvalues[$extrafiledvalueid];
						}
                    }
                    if (empty($tmp)) {
                        continue;
                    }
                    $extra_field_value = implode(", ", $tmp);
                    $rows[$field_id] = array("name"=>$fields[$field_id]->name, "description"=>$fields[$field_id]->description, "value"=>$extra_field_value);
                }
            }else{
                if ($product->$field_name!=""){
                    $rows[$field_id] = array("name"=>$fields[$field_id]->name, "description"=>$fields[$field_id]->description, "value"=>$product->$field_name);
                }
            }
        }
    return $rows;
    }

    public static function getPriceTaxRatioForProducts($products, $group='tax'){
        $prodtaxes = [];
        foreach($products as $k=>$v){
            if (!isset($prodtaxes[$v[$group]])) $prodtaxes[$v[$group]] = 0;
            $prodtaxes[$v[$group]]+= $v['price']*$v['quantity'];
        }
        $sumproducts = array_sum($prodtaxes);
        foreach($prodtaxes as $k=>$v){
            if ($sumproducts>0){
                $prodtaxes[$k] = $v/$sumproducts;
            } else {
                $prodtaxes[$k] = 0;
            }
        }
    return $prodtaxes;
    }

    public static function getFixBrutopriceToTax($price, $tax_id){
        $jshopConfig = JSFactory::getConfig();
        if ($jshopConfig->no_fix_brutoprice_to_tax==1){
            return $price;
        }
        $taxoriginal = JSFactory::getAllTaxesOriginal();
        $taxes = JSFactory::getAllTaxes();
        $tax = $taxes[$tax_id] ?? 0;
        $tax2 = $taxoriginal[$tax_id] ?? 0;
        if ($tax != $tax2){
            $price = $price / (1 + $tax2 / 100);
            $price = $price * (1+$tax/100);
        }
    return $price;
    }

    public static function getPriceCalcParamsTax($price, $tax_id, $products=[]){
        $jshopConfig = JSFactory::getConfig();
        $taxes = JSFactory::getAllTaxes();
        if ($tax_id==-1){
            $prodtaxes = Helper::getPriceTaxRatioForProducts($products);
        }
        if ($jshopConfig->display_price_admin==0 && $tax_id>0){
            $price = self::getFixBrutopriceToTax($price, $tax_id);
        }
        if ($jshopConfig->display_price_admin==0 && $tax_id==-1){
            $prices = [];
            $prodtaxesid = Helper::getPriceTaxRatioForProducts($products,'tax_id');
            foreach($prodtaxesid as $k=>$v){
                $prices[$k] = self::getFixBrutopriceToTax($price*$v, $k);
            }
            $price = array_sum($prices);
        }
        if ($tax_id>0){
            $tax = $taxes[$tax_id] ?? 0;
        }elseif ($tax_id==-1){
            $prices = [];
            foreach($prodtaxes as $k=>$v){
                $prices[] = array('tax'=>$k, 'price'=>$price*$v);
            }
        }else{
            $taxlist = array_values($taxes);
            $tax = $taxlist[0] ?? 0;
        }
        if ($jshopConfig->display_price_admin == 1 && $jshopConfig->display_price_front_current == 0){
            if ($tax_id==-1){
                $price = 0;
                foreach($prices as $v){
                    $price+= $v['price'] * (1 + $v['tax'] / 100);
                }
            }else{
                $price = $price * (1 + $tax / 100);
            }
        }
        if ($jshopConfig->display_price_admin == 0 && $jshopConfig->display_price_front_current == 1){
            if ($tax_id==-1){
                $price = 0;
                foreach($prices as $v){
                    $price+= $v['price'] / (1 + (float)$v['tax'] / 100);
                }
            }else{
                $price = $price / (1 + $tax / 100);
            }
        }
    return $price;
    }

    public static function getPriceCalcSite($price, $currency_id = 0, $tax_id = 0, $discount = 0) {
        if ($currency_id) {
            $price = self::getPriceFromCurrency($price, $currency_id);
        }
        if ($tax_id) {
            $price = self::getPriceCalcParamsTax($price, $tax_id);
        }
        if ($discount != 0) {
		    $price = self::getPriceDiscount($price, $discount);
        }
		return $price;
    }

    public static function changeDataUsePluginContent(&$data, $type){
        $app =Factory::getApplication();
        PluginHelper::importPlugin('content');
        $obj = new \stdClass();
        $params = $app->getParams('com_content');

        if ($type=="product"){
            $obj->product_id = $data->product_id;
        }
        if ($type=="category"){
            $obj->category_id = $data->category_id;
        }
        if ($type=="manufacturer"){
            $obj->manufacturer_id = $data->manufacturer_id;
        }
        if (!isset($data->name)) $data->name = '';
        $obj->text = $data->description;
        $obj->title = $data->name;
        $results = $app->triggerEvent('onContentPrepare', array('com_content.article', &$obj, &$params, 0));
        $data->description = $obj->text;
        return 1;
    }

    public static function productTaxInfo($tax, $display_price = null){
        if (!isset($display_price)) {
            $jshopConfig = JSFactory::getConfig();
            $display_price = $jshopConfig->display_price_front_current;
        }
        if ($display_price==0){
            return sprintf(Text::_('JSHOP_INC_PERCENT_TAX'), self::formattax($tax));
        }else{
            return sprintf(Text::_('JSHOP_PLUS_PERCENT_TAX'), self::formattax($tax));
        }
    }

    public static function displayTotalCartTaxName($display_price = null){
        if (!isset($display_price)) {
            $jshopConfig = JSFactory::getConfig();
            $display_price = $jshopConfig->display_price_front_current;
        }
        if ($display_price==0){
            return Text::_('JSHOP_INC_TAX');
        }else{
            return Text::_('JSHOP_PLUS_TAX');
        }
    }

    public static function getPriceTaxValue($price, $tax, $price_netto = 0){
        if ($price_netto==0){
            $tax_value = floatval($price) * floatval($tax) / (100 + floatval($tax));
        }else{
            $tax_value = floatval($price) * floatval($tax) / 100;
        }
    return $tax_value;
    }

    public static function getCorrectedPriceForQueryFilter($price) {
        $jshopConfig = JSFactory::getConfig();
        $taxes = JSFactory::getAllTaxes();
        $taxlist = array_values($taxes);
        $tax = $taxlist[0] ?? 0;

        if ($jshopConfig->display_price_admin == 1 && $jshopConfig->display_price_front_current == 0){
            $price = $price / (1 + $tax / 100);
        }
        if ($jshopConfig->display_price_admin == 0 && $jshopConfig->display_price_front_current == 1){
            $price = $price * (1 + $tax / 100);
        }
        if ($jshopConfig->currency_value != 0){
            $price = $price / $jshopConfig->currency_value;
        }
        return $price;
    }

    public static function updateAllprices( $ignore = [] ){
        $cart = JSFactory::getModel('cart', 'Site');
        $cart->load();
        $cart->updateCartProductPrice();

        $sh_pr_method_id = $cart->getShippingPrId();
        if ($sh_pr_method_id){
            $shipping_method_price = JSFactory::getTable('shippingMethodPrice');
            $shipping_method_price->load($sh_pr_method_id);
            $prices = $shipping_method_price->calculateSum($cart);
            $cart->setShippingsDatas($prices, $shipping_method_price);
        }
        $payment_method_id = $cart->getPaymentId();
        if ($payment_method_id){
            $paym_method = JSFactory::getTable('paymentmethod');
            $paym_method->load($payment_method_id);
            $paym_method->setCart($cart);
            $cart->setDisplayItem(1, 1);
            $price = $paym_method->getPrice();
            $cart->setPaymentDatas($price, $paym_method);
        }

        $cart = JSFactory::getModel('cart', 'Site');
        $cart->load('wishlist');
        $cart->updateCartProductPrice();
    }

    public static function setNextUpdatePrices(){
        $session =Factory::getSession();
        $session->set('js_update_all_price', 1);
    }

    public static function getMysqlVersion(){
        $session =Factory::getSession();
        $mysqlversion = $session->get("js_get_mysqlversion");
        if ($mysqlversion ==""){
            $db = Factory::getContainer()->get(DatabaseInterface::class);
            $query = "select version() as v";
            $db->setQuery($query);
            $mysqlversion = $db->loadResult();
            preg_match('/\d+\.\d+\.\d+/',$mysqlversion,$matches);
            $mysqlversion = $matches[0];
            $session->set("js_get_mysqlversion", $mysqlversion);
        }
        return $mysqlversion;
    }

    public static function filterAllowValue($data, $type){

        if ($type=="int+"){
            if (is_array($data)){
                foreach($data as $k=>$v){
                    $v = intval($v);
                    if ($v>0){
                        $data[$k] = $v;
                    }else{
                        unset($data[$k]);
                    }
                }
            }
        }

        if ($type=="array_int_k_v+"){
            if (is_array($data)){
                foreach($data as $k=>$v){
                    $k = intval($k);
                    if (is_array($v)){
                        foreach($v as $k2=>$v2){
                            $k2 = intval($k2);
                            $v2 = intval($v2);
                            if ($v2>0){
                                $data[$k][$k2] = $v2;
                            }else{
                                unset($data[$k][$k2]);
                            }
                        }
                    }
                }
            }
        }

        if ($type=='array_int_k_v_not_empty'){
            if (is_array($data)){
                foreach($data as $k=>$v){
                    $k = intval($k);
                    if (is_array($v)){
                        foreach($v as $k2=>$v2){
                            $k2 = intval($k2);
                            if ($v2!=''){
                                $data[$k][$k2] = $v2;
                            }else{
                                unset($data[$k][$k2]);
                            }
                        }
                    }
                }
            }
        }

        return $data;
    }

    public static function getListFromStr($stelist){
        if (isset($stelist) && preg_match('/\,/', $stelist)){
            return self::filterAllowValue(explode(',',$stelist), 'int+');
        }else{
            return null;
        }
    }

    /**
    * spec public static function additional query for product list
    */
    public static function getQueryListProductsExtraFields(){
        $query = "";
        $list = JSFactory::getAllProductExtraField();
        $jshopConfig = JSFactory::getConfig();
        $config_list = $jshopConfig->getProductListDisplayExtraFields();
        foreach($list as $v){
            if (in_array($v->id, $config_list)){
                $query .= ", prod_to_ef.`extra_field_".$v->id."` ";
            }
        }
    return $query;
    }

    public static function getLicenseKeyAddon($alias){
    static $keys;
        if (!isset($keys)) $keys = [];
        if (!isset($keys[$alias])){
            $addon = JSFactory::getTable('addon');
            $keys[$alias] = $addon->getKeyForAlias($alias);
        }
    return $keys[$alias];
    }

    public static function getQuerySortDirection($fieldnum, $ordernum){
        $dir = "ASC";
        if ($ordernum) {
            $dir = "DESC";
            if ($fieldnum==5 || $fieldnum==6) $dir = "ASC";
        } else {
            $dir = "ASC";
            if ($fieldnum==5 || $fieldnum==6) $dir = "DESC";
        }
    return $dir;
    }

    public static function getImgSortDirection($fieldnum, $ordernum){
        if ($ordernum) {
            $image = 'arrow_down.gif';
        } else {
            $image = 'arrow_up.gif';
        }
    return $image;
    }

    public static function printContent(){
        $print = Factory::getApplication()->input->getInt("print");
        $link = htmlspecialchars(strip_tags($_SERVER["REQUEST_URI"]), ENT_QUOTES);
        if (strpos($link,'?')===FALSE)
            $tmpl = "?tmpl=component&amp;print=1";
        else
            $tmpl = "&amp;tmpl=component&amp;print=1";

        $html = '<div class="jshop_button_print">';
        if ($print==1)
            $html .= '<a onclick="window.print();return false;" href="#" title="'.Text::_('JSHOP_PRINT').'"><img src="'.Uri::root().'components/com_jshopping/images/print.png" alt=""  /></a>';
        else
            $html .= '<a href="'.$link.$tmpl.'" title="'.Text::_('JSHOP_PRINT').'" onclick="window.open(this.href,\'win2\',\'status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=yes,width=640,height=480,directories=no,location=no\'); return false;" rel="nofollow"><img src="'.Uri::root().'components/com_jshopping/images/print.png" alt="Print"  /></a>';
        $html .= '</div>';
        print $html;
    }

    public static function getPageHeaderOfParams(&$params){
        $header = "";
        if ($params->get('show_page_heading') && $params->get('page_heading')){
            $header = $params->get('page_heading');
        }
    return $header;
    }
    
    public static function getMessageLevel($type){    
        $val = ['message'=>0, 'warning'=>E_WARNING, 'notice'=>E_NOTICE, 'error'=>E_ERROR];
        return (int)$val[$type];
    }

    public static function getMessageJson(){
        $errors = JSError::getErrors();        
        $rows = [];       
        foreach($errors as $k => $e){
            $message = str_replace("<br/>", "\n", $e['message']);
            $code = 0;
            if ($k == (count($errors) - 1)) {
                $code = JSError::getLastErrorCode();
            }
            $rows[] = array("level"=>self::getMessageLevel($e['type']), "code"=>$code, "message"=>$message);
        }
    return json_encode($rows);
    }

    public static function getOkMessageJson($cart){
        header("Content-type: application/json; charset=utf-8");
        $errors = JSError::getErrors();
        if (count($errors)){
            return Helper::getMessageJson();
        }else{
            return json_encode($cart);
        }
    }

    public static function getAccessGroups(){
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = "select id,title,rules from #__viewlevels order by ordering";
        $db->setQuery($query);
        $accessgroups = $db->loadObjectList();
    return $accessgroups;
    }

    public static function getDisplayPriceShop(){
        $jshopConfig = JSFactory::getConfig();
        $user = Factory::getUser();
        $display_price = 1;
        if ($jshopConfig->displayprice==1){
            $display_price = 0;
        }elseif($jshopConfig->displayprice==2 && !$user->id){
            $display_price = 0;
        }
    return $display_price;
    }

    public static function getDisplayPriceForProduct($price){
        $jshopConfig = JSFactory::getConfig();
        $user = Factory::getUser();
        $display_price = 1;
        if ($jshopConfig->displayprice==1){
            $display_price = 0;
        }elseif($jshopConfig->displayprice==2 && !$user->id){
            $display_price = 0;
        }
        if ($display_price && $price==0 && $jshopConfig->user_as_catalog){
            $display_price = 0;
        }
        if ($display_price && $price==0 && $jshopConfig->product_hide_price_null){
            $display_price = 0;
        }
    return $display_price;
    }

    public static function getDocumentType(){
    return Factory::getDocument()->getType();
    }

    public static function sprintAtributeInCart($atribute){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        $html = "";
        if (count($atribute)) $html .= '<div class="list_attribute">';
        foreach($atribute as $attr){
            Factory::getApplication()->triggerEvent('onBeforeSprintAtributeInCart', array(&$attr) );
            $html .= '<p class="jshop_cart_attribute"><span class="name">'.$attr->attr.'</span>: <span class="value">'.$attr->value.'</span></p>';
        }
        if (count($atribute)) $html .= '</div>';
        Factory::getApplication()->triggerEvent('onAfterSprintAtributeInCartHtml', array(&$atribute, &$html));
    return $html;
    }

    public static function sprintFreeAtributeInCart($freeatribute){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher = Factory::getApplication();
        $html = "";
        if (count($freeatribute)) $html .= '<div class="list_free_attribute">';
        foreach($freeatribute as $attr){
            Factory::getApplication()->triggerEvent('onBeforeSprintFreeAtributeInCart', array(&$attr) );
            $html .= '<p class="jshop_cart_attribute"><span class="name">'.$attr->attr.'</span>: <span class="value">'.$attr->value.'</span></p>';
        }
        if (count($freeatribute)) $html .= '</div>';
        Factory::getApplication()->triggerEvent('onAfterSprintFreeAtributeInCartHtml', array(&$freeatribute, &$html));
    return $html;
    }

    public static function sprintFreeExtraFiledsInCart($extra_fields){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        $html = "";
        if (count($extra_fields)) $html .= '<div class="list_extra_field">';
        foreach($extra_fields as $f){
            Factory::getApplication()->triggerEvent('onBeforeSprintExtraFieldsInCart', array(&$f) );
            $html .= '<p class="jshop_cart_extra_field"><span class="name">'.$f['name'].'</span>: <span class="value">'.$f['value'].'</span></p>';
        }
        if (count($extra_fields)) $html .= '</div>';
    return $html;
    }

    public static function sprintAtributeInOrder($atribute, $type="html"){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        Factory::getApplication()->triggerEvent('onBeforeSprintAtributeInOrder', array(&$atribute, $type));
        if ($type=="html"){
            $html = nl2br($atribute);
        }else{
            $html = $atribute;
        }
        Factory::getApplication()->triggerEvent('onAfterSprintAtributeInOrderHtml', array(&$atribute, &$html) );
    return $html;
    }

    public static function sprintFreeAtributeInOrder($freeatribute, $type="html"){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        Factory::getApplication()->triggerEvent('onBeforeSprintFreeAtributeInOrder', array(&$freeatribute, $type));
        if ($type=="html"){
            $html = nl2br($freeatribute);
        }else{
            $html = $freeatribute;
        }
        Factory::getApplication()->triggerEvent('onAfterSprintFreeAtributeInOrderHtml', array(&$freeatribute, &$html) );
    return $html;
    }

    public static function sprintExtraFiledsInOrder($extra_fields, $type="html"){
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        Factory::getApplication()->triggerEvent('onBeforeSprintExtraFieldsInOrder', array(&$extra_fields, $type));
        if ($type=="html"){
            $html = nl2br($extra_fields ?? '');
        }else{
            $html = $extra_fields;
        }
    return $html;
    }

    public static function sprintBasicPrice($prod){
        if (is_object($prod)) $prod = (array)$prod;
        PluginHelper::importPlugin('jshoppingproducts');
        $dispatcher =Factory::getApplication();
        Factory::getApplication()->triggerEvent('onBeforeSprintBasicPrice', array(&$prod));
        $html = '';
        if ($prod['basicprice']>0){
            $html = self::formatprice($prod['basicprice'])." / ".$prod['basicpriceunit'];
        }
    return $html;
    }

    public static function getDataProductQtyInStock($product){
        $qty = $product->product_quantity;
        if (method_exists($product, 'getQty')) {
            $qty = $product->getQty();
        }
        $qty = floatval($qty);
        $qty_in_stock = array("qty"=>$qty, "unlimited"=>$product->unlimited);
        if ($qty_in_stock['qty']<0) $qty_in_stock['qty'] = 0;
    return $qty_in_stock;
    }

    public static function sprintQtyInStock($qty_in_stock){
        if (!is_array($qty_in_stock)){
            return $qty_in_stock;
        }else{
            if ($qty_in_stock['unlimited']){
                return Text::_('JSHOP_UNLIMITED');
            }else{
                return $qty_in_stock['qty'];
            }
        }
    }

    public static function fixRealVendorId($id){
        if ($id==0){
            $mainvendor = JSFactory::getMainVendor();
            $id = $mainvendor->id;
        }
    return $id;
    }

    public static function xhtmlUrl($url, $filter=1){
        if ($filter){
            $url = self::jsFilterUrl($url);
        }
        $url = htmlspecialchars($url, ENT_QUOTES);
    return $url;
    }

    public static function jsFilterUrl($url, $extra = 0){
        $url = strip_tags($url ?? '');
        if ($extra){
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $trans = array("'"=>"&#039;", '"'=>"&quot;", '('=>'&#40;', ')'=>'&#41;', ';'=>'&#59;');
            $url = strtr($url, $trans);
        }
    return $url;
    }

    public static function getJsDate($date = 'now', $format = 'Y-m-d H:i:s', $local = true) {
        $jdate = new Date($date, 'UTC');
        $jdate->setTimezone(
            new \DateTimeZone(
                Factory::getConfig()->get('offset')
            )
        );
        return $jdate->format($format, $local);
    }

    public static function getJsTimestamp($date = 'now', $local = true) {
        return strtotime(self::getJsDate($date, 'Y-m-d H:i:s', $local));
    }

    public static function getCalculateDeliveryDay($day, $date=null){
        if (!$date){
            $date = self::getJsDate();
        }
        $time = intval(strtotime($date) + $day*86400);
    return date('Y-m-d H:i:s', $time);
    }

    public static function datenull($date){
        if (!isset($date)) {
            return true;
        } else {
            return substr($date,0,1) == false;
        }
    }
    
    public static function dateOrNull($date){
        return self::datenull($date) ? null : $date;
    }

    public static function prepareDateToSaveDb($date, $date_format = null){
        if (isset($date)){
            if ($date){
                $jshopConfig = JSFactory::getConfig();
                $date_format = $date_format ?? $jshopConfig->store_date_format;
                $date = self::getJsDateDB($date, $date_format);
            } else {
                $date = '0000-00-00';
            }
        }
        return $date;
    }

    public static function prepareDateBirthdayToSaveDb($date){
        return self::prepareDateToSaveDb($date, JSFactory::getConfig()->field_birthday_format);
    }

    public static function file_get_content_curl($url, $timeout = 5){
        if (function_exists('curl_init')){
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            $str = curl_exec($ch);
            if (PHP_VERSION_ID < 80000) curl_close($ch);
            return $str;
        }else{
            return null;
        }
    }

    public static function getJsDateDB($str, $format='%d.%m.%Y'){
        $f = str_replace(array("%d","%m","%Y"), array('dd','mm','yyyy'), $format);
        $pos = array(strpos($f, 'y'),strpos($f, 'm'),strpos($f, 'd'));
        $date = substr($str, $pos[0], 4).'-'.substr($str, $pos[1], 2).'-'.substr($str, $pos[2], 2);
    return $date;
    }
    public static function getDisplayDate($date, $format='%d.%m.%Y'){
        if (self::datenull($date)){
            return '';
        }
        $adate = array(substr($date, 0, 4), substr($date, 5, 2), substr($date, 8, 2));
        $str = str_replace(array("%Y","%m","%d"), $adate, $format);
    return $str;
    }
    public static function getPatchProductImage($name, $prefix = '', $patchtype = 0){
        $jshopConfig = JSFactory::getConfig();
        if ($name==''){
            return '';
        }
        if ($prefix!=''){
            $name = $prefix."_".$name;
        }
        if ($patchtype==1){
            $name = $jshopConfig->image_product_live_path."/".$name;
        }
        if ($patchtype==2){
            $name = $jshopConfig->image_product_path."/".$name;
        }
    return $name;
    }

    public static function getDBFieldNameFromConfig($name){
        $lang = JSFactory::getLang();
        $tmp = explode('.', $name);
        if (count($tmp)>1){
            $res = $tmp[0].'.';
            $field = $tmp[1];
        }else{
            $res = '';
            $field = $tmp[0];
        }
        $tmp2 = explode(':', $field);
        if (count($tmp2)>1 && $tmp2[0]=='ml'){
            $res .= '`'.$lang->get($tmp2[1]).'`';
        }else{
            $res .= '`'.$field.'`';
        }
    return $res;
    }

    public static function json_value_encode($val, $textfix = 0){
        if ($textfix){
            $val = str_replace(
                array("\\", "/", "\n", "\t", "\r", "\b", "\f"),
                array('\\\\', '\\/', '\\n', '\\t', '\\r', '\\b', '\\f'),
                $val);
        }
        $val = str_replace('"', '\"', $val);
        return $val;
    }

    public static function initLoadJoomshoppingLanguageFile(){
    static $load;
        if (!Factory::getApplication()->input->getInt('no_lang') && !$load){
            JSFactory::loadLanguageFile();
            $load = 1;
        }
    }

    public static function reloadPriceJoomshoppingNewCurrency($back = ''){
        header("Cache-Control: no-cache, must-revalidate");
        Helper::updateAllprices();
        if ($back!=''){
            Factory::getApplication()->redirect($back);
        }
    }

    public static function disableStrictMysql(){
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $db->setQuery("set @@sql_mode = ''");
        $db->execute();
    }

    public static function disableOnlyFullGroupByMysql(){
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $db->setQuery("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $db->execute();
    }

    public static function get_class_base($class_name) {
        $path = explode('\\', $class_name);
        return array_pop($path);
    }

    // link to the PDF of the order: direct link to the file, with order_pdf_download_check through the controller (access check)
    public static function getOrderPdfLink($order_id, $pdf_file, $admin = 0){
        $jshopConfig = JSFactory::getConfig();
        if ($pdf_file == ''){
            $link = '';
        }elseif ($jshopConfig->order_pdf_download_check){
            if ($admin){
                $link = 'index.php?option=com_jshopping&controller=orders&task=pdf&order_id='.(int)$order_id;
            }else{
                $link = self::SEFLink('index.php?option=com_jshopping&controller=user&task=orderpdf&order_id='.(int)$order_id, 1, 0, $jshopConfig->use_ssl);
            }
        }else{
            $link = $jshopConfig->pdf_orders_live_path."/".$pdf_file;
        }
        Factory::getApplication()->triggerEvent('onAfterGetOrderPdfLink', array(&$link, &$order_id, &$pdf_file, &$admin));
        return $link;
    }

    // sends the PDF file to the browser and closes the application, $delete - delete the file after sending
    public static function outputPdfFile($file, $name = '', $delete = 0){
        if ($name == ''){
            $name = basename($file);
        }
        while (ob_get_level()){
            ob_end_clean();
        }
        header("Cache-Control: no-cache, no-store, must-revalidate, private");
        header("Pragma: no-cache");
        header("Content-Type: application/pdf");
        header("Content-Length: ".filesize($file));
        header('Content-Disposition: inline; filename="'.str_replace(['"', "\r", "\n"], '', $name).'"');
        header("X-Content-Type-Options: nosniff");
        readfile($file);
        if ($delete){
            @unlink($file);
        }
        Factory::getApplication()->close();
    }
}