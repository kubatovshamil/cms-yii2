<?php


namespace app\widgets;

use app\models\Types;
use Yii;

class TypesMenu
{
    public $types = [];
    public $menu = '';

    public function __construct()
    {
        $this->types = Types::find()->where(['visible'=>1])->orderBy(['sort'=>SORT_ASC])->all();
    }

    public function init()
    {
        if(!empty($this->types)){
            $this->menu .= '<ul>';
            foreach ($this->types as $type){
                $this->menu .= '<li><a href="/products/collection/'.$type->ident.'/">'.$type->caption.'</a></li>';
            }
            $this->menu .= '</ul>';
        }
    }
}