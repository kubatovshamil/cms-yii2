<?php


namespace app\components;


class Helper
{
    static function thumb($params)
    {
        if (isset($params['image']) && isset($params['size'])) {
            if (strpos($params['image'], '/') !== false) {
                $params['image'] = explode('/', $params['image']);
                $params['image'] = end($params['image']);
            }
            $salt = 'barmyprint.ruuu';
            $path = pathinfo($params['image']);
            if (!isset($path['extension'])) return '';
            $salt = substr(md5($params['image'].$params['size'].$salt), 2, 3);
            $thumb = $path['filename'].substr($path['extension'], 0 , 1).$salt.'_'.$params['size'].'.jpg';
            $pre_dir = substr($thumb,0,2);
            $src = '//printbar.ru/upload/thumb/images/'.$pre_dir.'/'.$thumb;
            return $src;
        }
    }

    static function phone_format($phone)
    {
        $phone = trim($phone);
        $res = preg_replace(
            [
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{3})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?(\d{3})[-|\s]?(\d{3})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{2})[-|\s]?(\d{2})[-|\s]?(\d{2})/',
                '/[\+]?([7|8])[-|\s]?\([-|\s]?(\d{4})[-|\s]?\)[-|\s]?(\d{3})[-|\s]?(\d{3})/',
                '/[\+]?([7|8])[-|\s]?(\d{4})[-|\s]?(\d{3})[-|\s]?(\d{3})/',
            ],
            [
                '+7 ($2) $3-$4-$5',
                '+7 ($2) $3-$4-$5',
                '+7 ($2) $3-$4-$5',
                '+7 ($2) $3-$4-$5',
                '+7 ($2) $3-$4',
                '+7 ($2) $3-$4',
            ],
            $phone
        );
        return $res;
    }

    static function getDirectoryTree($outerDir){
        $dirs = array_diff(scandir( $outerDir ),[".",".."]);
        $dir_array = [];
        foreach($dirs as $d ){
            if(is_dir($outerDir."/".$d) ){
                $dir_array[$d] = self::getDirectoryTree( $outerDir."/".$d);
            }else{
                $dir_array[ $d ] = $outerDir."/".$d;
            }
        }
        return $dir_array;
    }

    static function replaceFileData($file,$from,$to)
    {
        if(file_exists($file)){
            $f_data = file_get_contents($file);
            $f_data = str_replace($from,$to,$f_data);
            file_put_contents($file,$f_data);
        }
    }
}