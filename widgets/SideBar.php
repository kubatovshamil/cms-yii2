<?php


namespace app\widgets;

use app\components\PrintBarApi;
use app\components\StrHelper;
use app\models\Collections;
use app\models\Types;
use Yii;

class SideBar extends \yii\bootstrap\Widget
{

    public $collections;

    public $params = [];

    public function init()
    {
        parent::init();
        $controller = Yii::$app->controller->id;
        $controllers = [
            'products-men' => '2',
            'products-woman' => '1',
            'products-boy' => '2',
            'products-girl' => '1',
        ];
        $type = Yii::$app->request->getQueryParam('type',false);
        if($type){
            $type = Types::getByIdent($type,false);
        }
        $children = false;
        if(StrHelper::str_pos_arr($controller,['children','boy','girl'])){
            $children = true;
        }
        $this->params['children'] = $children;
        $this->params['controller'] = $controller;
        $this->params['type'] = $type ? $type->id_type : false; 
        $this->params['sex']  = !empty($controllers[$controller]) ? $controllers[$controller] : false; 
        $this->collections = Collections::getCollectionsPrintCounts($this->params);
    }

    public function run()
    {
        $html  = '<div class="sidebar left-sidebar">';
        $html .= '<div class="panel-group category-products" id="accordion">';
        $html .= '<div class="sidebar-nav">';
        if($this->collections){
            foreach ($this->collections as $collection){
                $html .= $this->makeListItem($collection);
            }
        }
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }

    public function makeListItem($item){
        $active_collection_ident = Yii::$app->request->getQueryParam('collection');
        $active_type_ident = Yii::$app->request->getQueryParam('type');
        $active_sort = Yii::$app->request->getQueryParam('sort');
        $html = '';
        $sub_collections = !empty($item['sub_collections']) ? $item['sub_collections'] : '';
        $controller = Yii::$app->controller->id != 'site' ? Yii::$app->controller->id : 'products';
        $sub_collections_count = 0;
        if($sub_collections){
            $collapse = $active_collection_ident == $item['ident'] ? true : '';
            $sub_collections_html = '';
            foreach ($sub_collections as $collection){
                $active = $active_collection_ident == $collection['ident'] ? 'active' : '';
                if($active){
                    $collapse = true;
                }
                $url = '/'.$controller.'/';
                if($active_type_ident){
                    $url .= 'collection/'.$active_type_ident.'/';
                }
                $url .= $collection['ident'].'/';
                if($active_sort){
                    $url .= '?sort='.$active_sort;
                }
                if($collection['prints'] == 0){
                    $url = '#';
                }
                $sub_collections_html .= '<li data-prints="'.$collection['prints'].'"><a class="'.($collection['prints'] > 0 ? '' : 'no_active').' '.$active.'" href="'.$url.'">'.$collection['title'].'</a></li>';
                
                $sub_collections_count += $collection['prints'];
            }
            $url = '/'.$controller.'/';
            //if($active_type_ident){
            //   $url .= 'collection/'.$active_type_ident.'/';
            //}
            $url .= $item['ident'].'/';
            if($active_sort){
                $url .= '?sort='.$active_sort;
            }
            if($sub_collections_count == 0){
                $url = '#';
            }
            $html .= '<div class="panel panel-default" data-prints="'.$sub_collections_count.'">';
            $html .= '<div class="panel-heading">';
            $html .= '<h4 class="panel-title">';
            $html .= '<a data-toggle="collapse" data-parent="#accordion" href="#cat-id-'.$item['id'].'" class="'.($sub_collections_count > 0 ?:'no_active').'">';
            $html .= '<span class="badge pull-right"><i class="fa fa-angle-down"></i></span>';
            $html .=  $item['title'];
            $html .= '</a>';
            $html .= '</h4>';
            $html .= '</div>';
            $html .= '<div id="cat-id-'.$item['id'].'" class="panel-collapse collapse '.($collapse ? 'in' : '').'">';
            $html .= '<div class="panel-body">';
            $html .= '<ul>';
            $html .= '<li data-prints="'.$sub_collections_count.'"><a class="'.($sub_collections_count > 0 ? '' : 'no_active').' '.($item['ident'] == $active_collection_ident ? 'active' : '').'" href="'.$url.'">Все принты</a></li>';
            $html .= $sub_collections_html;
            $html .= '</ul>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
        }else{
            $url = '/'.$controller.'/';
            if($active_type_ident){
                $url .= 'collection/'.$active_type_ident.'/';
            }
            $url .= $item['ident'].'/';
            if($active_sort){
                $url .= '?sort='.$active_sort;
            }
            if($item['prints'] == 0){
                $url = '#';
            }
            $html .= '<div class="panel panel-default" data-prints="'.$item['prints'].'"><div class="panel-heading"><h4 class="panel-title"><a class="'.($item['prints'] > 0 ? '' : 'no_active').' '.($item['ident'] == $active_collection_ident ? 'active' : '').'" href="'.$url.'">'.$item['title'].'</a></h4></div></div>';
        }
        return $html;
    }
}