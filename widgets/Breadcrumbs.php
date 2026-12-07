<?php


namespace app\widgets;


class Breadcrumbs extends \yii\widgets\Breadcrumbs
{
    public $homeLink = ['url'=>'/cms/','label'=>'Главная'];
    public $tag = 'ol';
    public $activeItemTemplate = "<li class=\"breadcrumb-item active\">{link}</li>\n";
    public $itemTemplate = "<li class=\"breadcrumb-item active\">{link}</li>\n";
    public $options = ['class' => 'breadcrumb float-sm-right'];
}