<?php
namespace app\widgets;

use app\components\PrintBarApi;
use app\components\StrHelper;
use Yii;
use yii\web\View;

class NavBar
{
    public static function widget($params)
    {
        $active_type_ident = Yii::$app->request->getQueryParam('type','futbolki');
        $active_collection_ident = Yii::$app->request->getQueryParam('collection');
        $active_sex_ident = 'products-'.Yii::$app->request->getQueryParam('sex');
        $active_sort = Yii::$app->request->getQueryParam('sort');
        $types_arr = [];

        $header_nav  = '<nav class="navbar navbar-default site-nav">';
        $header_nav .= '<div class="container">';
        if(!empty($params['brand'])){
            $header_nav .= '<div class="navbar-header"><a class="navbar-brand" href="'.$params['brand']['link'].'">'.$params['brand']['title'].'</a></div>';
        }
        if(!empty($params['menu'])){
            $header_nav .= '<div class="main-menu"><ul class="nav navbar-nav collapse navbar-collapse">';
            foreach ($params['menu'] as $menu){
                $link = trim($menu['link'],'/');
                if(!empty($menu['sub_menu'])){
                    $header_nav .= '<li class="dropdown '.(Yii::$app->controller->id == $link ? 'active' : '').'"><a href="'.$menu['link'].'">'.$menu['title'].' <i class="fa fa-angle-down"></i></a>';
                    $header_nav .= '<ul role="menu" class="sub-menu">';
                    if($menu['sub_menu']['api']){
                        $items = (new PrintBarApi())->request($menu['sub_menu']['api'])->get();
                        if($items){
                            foreach ($items as $item){
                                if(!empty($menu['sub_menu']['accept']) && in_array($item['ident'],$menu['sub_menu']['accept'])){
                                    $types_arr[] = $item;
                                    $header_nav .=  '<li class="'.($active_type_ident == $item['ident'] ? 'active' : '').'"><a href="/products/collection/'.$item['ident'].'">'.$item['caption'].'</a></li>';
                                }
                            }
                        }
                    }
                    $header_nav .= '</ul></li>';
                }else{
                    $header_nav_active = '';
                    if(Yii::$app->controller->id == $link || $active_sex_ident == $link){
                        $header_nav_active = 'active';
                    }elseif (StrHelper::str_pos_arr(Yii::$app->controller->id,['children','boy','girl']) && $link == 'products-children'){
                        $header_nav_active = 'active';
                    }
                    $header_nav .= '<li class="'.$header_nav_active.'"><a href="'.$menu['link'].'">'.$menu['title'].'</a></li>';
                }
            }
            $header_nav .= '</ul></div>';
        }
        if(!empty($params['cart'])){
            $header_nav .= '<div id="cart-block-widget" class="pull-right cart-block-wrap">'.$params['cart']['widget'].'</div>';
        }
        $header_nav .= '</div>';
        $header_nav .= '</nav>';
        $filter_nav = '';
        if(!empty($params['filter_nav'])){
            $filter_nav .= '<ul class="nav navbar-nav collapse navbar-collapse filter-nav pull-right">';
            // Фильтр по типам
            if(!empty($params['filter_nav']['menu']['types'])){
                if(!empty($types_arr)){
                    $title = $params['filter_nav']['menu']['types']['title'];
                    foreach ($types_arr as $type){
                        if($active_type_ident == $type['ident']){
                            $title = $type['caption'];
                        }
                    }
                    $filter_nav .= '<li class="dropdown"><a href="javascript://">'.$title.' <i class="fa fa-angle-down"></i></a>';
                    $filter_nav .= '<ul role="menu" class="sub-menu">';
                    foreach ($types_arr as $type){
                        $url = Yii::$app->controller->id.'/collection/'.$type['ident'].($active_collection_ident ? '/'.$active_collection_ident : '');
                        if($active_sort){
                            $url .= '?sort='.$active_sort;
                        }
                        $filter_nav .= '<li class="'.($active_type_ident == $type['ident'] ? 'active' : '').'"><a href="/'.$url.'">'.$type['caption'].'</a></li>';
                    }
                    $filter_nav .= '</ul>';
                    $filter_nav .= '</li>';
                }
            }

            // Фильтр по полу
            if(!empty($params['filter_nav']['menu']['sex'])){
                $sex_arr = [
                    'products-men' => 'Мужские',
                    'products-woman' => 'Женские',
                    'products-boy' =>  'Для Мальчиков',
                    'products-girl' =>  'Для Девочек',
                ];
                $title = in_array(Yii::$app->controller->id,array_keys($sex_arr)) ? $sex_arr[Yii::$app->controller->id] : 'Пол';
                $filter_nav .= '<li class="dropdown"><a href="javascript://">'.$title.' <i class="fa fa-angle-down"></i></a>';
                $filter_nav .= '<ul role="menu" class="sub-menu">';
                foreach ($sex_arr as $sex_controller => $sex){
                    $url = $sex_controller.'/collection/'.$active_type_ident.($active_collection_ident ? '/'.$active_collection_ident : '');
                    if($active_sort){
                        $url .= '?sort='.$active_sort;
                    }
                    $filter_nav .= '<li class="'.(Yii::$app->controller->id == $sex_controller ? 'active' : '').'"><a href="/'.$url.'">'.$sex.'</a></li>';
                }
                $filter_nav .= '</ul>';
                $filter_nav .= '</li>';
            }

            // Сортировка
            if(!empty($params['filter_nav']['menu']['sort'])){
                $sort = $active_sort ? $active_sort : 'hit';
                $sort_arr = [
                    'new' => 'По новизне',
                    'hit' => 'По популярности'
                ];
                $filter_nav .= '<li class="dropdown"><a href="javascript://">'.$sort_arr[$sort].' <i class="fa fa-angle-down"></i></a>';
                $filter_nav .= '<ul role="menu" class="sub-menu">';

                foreach ($sort_arr as $sort_key => $sort_val){
                    $filter_nav .= '<li class="'.($sort == $sort_key ? 'active' : '').'"><a href="/'.Yii::$app->request->pathInfo.'?sort='.$sort_key.'">'.$sort_val.'</a></li>';
                }
                $filter_nav .= '</ul>';
                $filter_nav .= '</li>';
            }

            $filter_nav .= '</ul>';
        }

        return [
            'header_nav' => $header_nav,
            'filter_nav' => $filter_nav
        ];
    }
}