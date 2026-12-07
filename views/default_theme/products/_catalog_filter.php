<?php
/**
 * @var $this
 * @var $types app\models\Types;
 */
use yii\helpers\ArrayHelper;
use app\widgets\TypesMenu;
$types_menu = new TypesMenu();
$active_type_ident = Yii::$app->request->getQueryParam('type','');
$active_collection_ident = Yii::$app->request->getQueryParam('collection','');
$active_sort = Yii::$app->request->getQueryParam('sort','');
$types_array_by_ident = $types_menu->types ? ArrayHelper::map($types_menu->types,'ident','caption') : [];
?>
<div class="subjectforreplace_catalog_filter">
    <div class="subjectforreplace_item">
        <ul class="subjectforreplace_navbar">
            <li>
                <a href="javascript://"><?= !empty($types_array_by_ident[$active_type_ident]) ? $types_array_by_ident[$active_type_ident] : 'Тип одежды' ?></a>
                <ul>
                    <?php if($types_menu->types){ ?>
                        <?php foreach ($types_menu->types as $type){?>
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
            <li>
                <?php
                    $sex_filter_arr = [
                        'products-men'   => 'Мужской',
                        'products-woman' => 'Женский',
                        'products-boy'   =>  'Мальчикам',
                        'products-girl'  =>  'Девочкам',
                    ];
                ?>
                <a href="javascript://"><?= in_array(Yii::$app->controller->id,array_keys($sex_filter_arr)) ? $sex_filter_arr[Yii::$app->controller->id] : 'Пол' ?></a>
                <ul>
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
        </ul>
    </div>
    <div class="subjectforreplace_item">
        <div class="subjectforreplace_catalog_tema">
            <a href="#" class="subjectforreplace_btn_3x3 subjectforreplace_active"></a>
            <a href="#" class="subjectforreplace_btn_2x2"></a>
        </div>
    </div>
    <div class="subjectforreplace_item">
        <ul class="subjectforreplace_navbar">
            <li>
                <?php
                    $sort_arr = [
                        'price' => 'По цене',
                        //'new' => 'По новизне',
                        'hit' => 'По популярности',
                    ];
                ?>
                <a href="javascript://"><?= $active_sort ? $sort_arr[$active_sort] : 'Сортировка'?></a>
                <ul>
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
        </ul>
    </div>
</div>
