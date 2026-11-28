<?php
/**
* @version      5.11.0 27.11.2026
* @author       MAXXmarketing GmbH
* @package      Jshopping
* @copyright    Copyright (C) 2010 webdesigner-profi.de. All rights reserved.
* @license      GNU/GPL
*/
namespace Joomla\Component\Jshopping\Site\Helper;
defined('_JEXEC') or die();

class File {

    // deletes an image and its original copy full_<name>
    public static function deleteImageWithFull($dir, $name) {
        $name = Helper::getSafeFileName($name);
        if ($name === '') {
            return;
        }
        @unlink($dir."/".$name);
        @unlink($dir."/full_".$name);
    }

    // renames the original copy full_<name> after the image was renamed
    public static function renameFull($dir, $old_file_name, $new_file_name) {
        $old_file_name = Helper::getSafeFileName($old_file_name);
        $new_file_name = Helper::getSafeFileName($new_file_name);
        if ($old_file_name === '' || $new_file_name === '' || $old_file_name === $new_file_name) {
            return false;
        }
        if (!is_file($dir."/full_".$old_file_name)) {
            return false;
        }
        return rename($dir."/full_".$old_file_name, $dir."/full_".$new_file_name);
    }

    public static function rename($dir, $old_file_name, $name_new, $autoname = 1) {
        $old_file_name = Helper::getSafeFileName($old_file_name);
        $name_new = Helper::getSafeFileName($name_new);
        if ($old_file_name === '' || $name_new === '') {
            return null;
        }
        $pathinfo = pathinfo($old_file_name);
        $i = 0;
        if ($autoname) {
            do {
                $nr = $i > 0 ? $i : '';
                $new_file_name = self::renameFileFilter($name_new) . $nr . '.' . $pathinfo['extension'];
                $i++;
            } while (is_file($dir."/".$new_file_name));
        } else {
            $new_file_name = $name_new;
        }
        if (rename($dir."/".$old_file_name, $dir."/".$new_file_name)) {
            return $new_file_name;
        } else {
            return null;
        }
    }

    public static function renameFileFilter($name){
        $name = strtr($name, array('ü'=>'u','ä'=>'a','ö'=>'o','Ü'=>'U','Ä'=>'A','Ö'=>'O','ß'=>'ss','а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'j','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'shch','ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya','ъ'=>'','ь'=>'','і'=>'i','є'=>'e','ї'=>'y'));
        $name = preg_replace("/[^a-zA-Z0-9\.\-]/", "_", $name);
    return $name;
    }
}