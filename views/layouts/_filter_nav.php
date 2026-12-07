<?php
/**
 * @var $this
 * @var $types app\models\Types;
 */
use yii\helpers\ArrayHelper;
$active_type_ident = Yii::$app->request->getQueryParam('type','');
$active_collection_ident = Yii::$app->request->getQueryParam('collection','');
$active_sort = Yii::$app->request->getQueryParam('sort','');
$types_array_by_ident = $types ? ArrayHelper::map($types,'ident','caption') : [];
?>
<ul class="nav navbar-nav collapse navbar-collapse filter-nav pull-right">
    <!-- Выбор типа продукта -->
    <li class="dropdown">
        <a href="javascript://"><?= isset($types_array_by_ident[$active_type_ident]) ? $types_array_by_ident[$active_type_ident] : 'Тип продукта' ?> <i class="fa fa-angle-down"></i></a>
        <ul role="menu" class="sub-menu types-menu">
            <?php if($types){ ?>
                <?php foreach ($types as $type){?>
                    <?php
                        $controller =  Yii::$app->controller->id == 'site' ? 'products' : Yii::$app->controller->id;
                        $url = '/'.$controller.'/collection/'.$type->ident.($active_collection_ident ? '/'.$active_collection_ident : '');
                        $url = rtrim($url,'/').'/';
                        if($active_sort){
                            $url .= '?sort='.$active_sort;
                        }
                    ?>
                    <li class="<?= $type->ident == $active_type_ident ? 'active' : '' ?>">
                        <a href="<?=$url?>"><?=$type->caption?></a>
                    </li>
                <?php } ?>
            <?php } ?>
        </ul>
    </li>
    <!--/ Выбор типа продукта -->
    <!-- Выбор пола -->
    <li class="dropdown">
        <?php
            $sex_filter_arr = [
                'products-men'   => 'Мужские',
                'products-woman' => 'Женские',
                'products-boy'   =>  'Для Мальчиков',
                'products-girl'  =>  'Для Девочек',
            ];
            $title = in_array(Yii::$app->controller->id,array_keys($sex_filter_arr)) ? $sex_filter_arr[Yii::$app->controller->id] : 'Пол';
        ?>
        <a href="javascript://"><?= $title ?> <i class="fa fa-angle-down"></i></a>
        <ul role="menu" class="sub-menu">
            <?php foreach ($sex_filter_arr as $sex_controller => $sex_filter){ ?>
                <?php
                    if($active_type_ident){
                        $url = '/'.$sex_controller.'/collection/'.$active_type_ident;
                    }else{
                        $url = '/'.$sex_controller;
                    }
                    $url .= ($active_collection_ident ? '/'.$active_collection_ident : '');
                    $url = rtrim($url,'/').'/';
                    if($active_sort){
                        $url .= '?sort='.$active_sort;
                    }
                ?>
                <li class="<?=Yii::$app->controller->id == $sex_controller ? 'active' : ''?>"><a href="<?=$url?>"><?=$sex_filter?></a></li>
            <? } ?>
        </ul>
    </li>
    <!--/ Выбор пола -->
    <!-- Сортировка  -->
    <li class="dropdown">
        <?php
            $sort_arr = [
                'new' => 'По новизне',
                'hit' => 'По популярности'
            ];
        ?>
        <a href="javascript://"><?= $active_sort ? $sort_arr[$active_sort] : 'Сортировка'?> <i class="fa fa-angle-down"></i></a>
        <ul role="menu" class="sub-menu" data-path="<?=Yii::$app->request->pathInfo?>">
            <?php foreach ($sort_arr as $sort_key => $sort_val){ ?>
                <li class="<?=$active_sort == $sort_key ? 'active' : ''?>">
                    <?php
                        $slash = Yii::$app->request->pathInfo ? '/' : '';
                    ?>
                    <a href="<?=$slash.trim(Yii::$app->request->pathInfo,'/')?>/?sort=<?=$sort_key?>"><?= $sort_val ?></a>
                </li>
            <? } ?>
        </ul>
    </li>
    <!--/ Сортировка  -->
</ul>