<?php

namespace app\models;

class SexList
{
    private static $sex = [
        ['id_sex' => '0', 'caption' => 'Унисекс'],
        ['id_sex' => '1', 'caption' => 'Для нее'],
        ['id_sex' => '2', 'caption' => 'Для него']
    ];

    const MALE_ID = 2;
    const FEMALE_ID = 1;
    const UNISEX_ID = 0;

    /**
     * @return array
     */
    public static function getList()
    {
        return self::$sex;
    }

    public static function shortName($id_sex)
    {
        $sex = ['0' => '', '1' => 'жен.', '2' => 'муж.'];
        if(isset($sex[$id_sex])){
            return $sex[$id_sex];
        }
        return '';
    }

    /**
     * @param $id_sex
     * @return string
     */
    public static function getName($id_sex)
    {
        foreach (self::getList() as $sex) {
            if ($sex['id_sex'] == $id_sex) {
                return $sex['caption'];
            }
        }

        return '';
    }
}