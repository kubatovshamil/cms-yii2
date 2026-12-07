<?php


namespace app\components;


class StrHelper
{
    public static function str_pos_arr($str,array $needle){
        foreach ($needle as $val){
            if(strpos($str,$val) !== false){
                return true;
            }
        }
        return false;
    }

    public static function rusToLat($str){
        $str = trim($str);
        $rus = ['А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я', ' '];
        $lat = ['a', 'b', 'v', 'g', 'd', 'e', 'e', 'gh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh', 'sch', 'y', 'y', 'y', 'e', 'yu', 'ya', 'a', 'b', 'v', 'g', 'd', 'e', 'e', 'gh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh', 'sch', 'y', 'y', 'y', 'e', 'yu', 'ya', '-'];
        if (preg_match('/[А-Яа-яЁё]/u', $str)) {
            $strNew = str_replace('.', '', str_replace($rus, $lat, $str));
            $strNew = str_replace(' ', '-', $strNew);
            return mb_strtolower($strNew, 'UTF-8');
        } else {
            $strNew = str_replace(' ', '-', $str);
            return mb_strtolower($strNew, 'UTF-8');
        }
    }

    public static function iconvArrValues($arr,$from,$to){
        if(!empty($arr)){
            foreach ($arr as $k => $v){
                $arr[$k] = iconv($from,$to,$v);
            }
        }
        return $arr;
    }
}