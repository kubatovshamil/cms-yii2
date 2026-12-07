<?php
/**
 * @var $this  
 * @var $searchModel app\models\ProductSearch
 * @var $searchData  yii\data\ActiveDataProvider
 */
use app\models\Collections;
use app\models\Types;
use app\models\SexList;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\grid\GridView;
use app\components\ManagePrice;
$this->title = 'Продукты';
$this->params['breadcrumbs'][] = $this->title;
$collections_list = Collections::find()->select(['id_collection', 'caption', 'id_parent'])->where(['is_deleted' => 0])->orderBy(['id_parent' => SORT_ASC])->asArray()->all();
$list = [];
if ($collections_list) {
    foreach ($collections_list as $collection) {
        if ($collection['id_parent'] == 0) {
            $list[$collection['id_collection']] = $collection['caption'];
            $list[$collection['caption']] = [];
            foreach ($collections_list as $sub) {
                if ($sub['id_parent'] == $collection['id_collection']) {
                    $list[$collection['caption']][$sub['id_collection']] = $sub['caption'];
                }
            }
        }
    }
}
$types_list = Types::find()->select(['id_type', 'caption'])->orderBy(['sort' => SORT_ASC])->asArray()->all();
$types_list = $types_list ? ArrayHelper::map($types_list, 'id_type', 'caption') : [];
$sex_list = ArrayHelper::map(SexList::getList(), 'id_sex', 'caption');
$collections_arr = $collections_list ? ArrayHelper::map($collections_list, 'id_collection', 'caption') : [];
$manage_price = new ManagePrice();
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Фильтр</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <!-- <h3 class="card-title">Фильтр</h3>-->
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <? $form = ActiveForm::begin(['method' => 'get','action'=>['index']]) ?>
                <div class="row">
                    <div class="col-md-2">
                        <?= $form->field($searchModel, 'art'); ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($searchModel, 'id_my_collection')->dropDownList(['' => 'Выберите со списка'] + $list, [
                            'class' => 'form-control selectpicker',
                            'data-live-search' => 'true'
                        ]); ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($searchModel, 'id_type')->dropDownList(['' => 'Выберите со списка'] + $types_list, [
                            'class' => 'form-control selectpicker',
                            'data-live-search' => 'true'
                        ]); ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($searchModel, 'id_sex')->dropDownList(['' => 'Выберите со списка'] + $sex_list, [
                            'class' => 'form-control selectpicker',
                            'data-live-search' => 'true'
                        ]); ?>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <button type="submit" class="btn btn-success" style="margin-top: 32px;">Показать</button>
                            <a href="/cms/products/index/" class="btn btn-default" style="margin-top:32px; margin-left:5px;">Очистить</a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <label>Показывать на странице</label>
                        <select name="per-page" class="form-control selectpicker">
                            <option value="50" <?=Yii::$app->request->get('per-page',50) == 50 ? 'selected' : ''?>>50</option>
                            <option value="75" <?=Yii::$app->request->get('per-page',50) == 75 ? 'selected' : ''?>>75</option>
                            <option value="100" <?=Yii::$app->request->get('per-page',50) == 100 ? 'selected' : ''?>>100</option>
                            <option value="all" <?=Yii::$app->request->get('per-page',50) == 'all' ? 'selected' : ''?>>Все</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <div style="display: inline-block;margin-top: 31px;">
                            <?= $form->field($searchModel, 'visible')->checkbox()->label('Видимость') ?>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div style="display: inline-block;margin-top: 31px;">
                            <?= $form->field($searchModel, 'is_main_page')->checkbox()->label('На главной') ?>
                        </div>
                    </div>
                </div>
                <? ActiveForm::end() ?>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>

<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Список Продуктов</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
            </button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-md-12">
                <span style="margin-right: 50px;">Отмечено: <span id="selected_rows_count">0</span></span>
                <button class="btn btn-default selected_rows_action" data-action="delete_selected_rows" data-alert="Удалить отмеченные">Удалить</button>
                <button class="btn btn-default selected_rows_action" data-action="unvisible_selected_rows" data-alert="Скрыть отмеченные">Скрыть</button>
                <button class="btn btn-default selected_rows_action" data-action="visible_selected_rows" data-alert="Скрыть отмеченные">Показать</button>
                <button class="btn btn-default selected_rows_action" data-action="main_selected_rows" data-alert="На главную">На главную</button>
                <button class="btn btn-default selected_rows_action" data-action="remove_main_selected_rows" data-alert="На главную">Снять с главной</button>
            </div>
        </div>
        <?=
        GridView::widget([
            'dataProvider' => $searchData,
            'id' => 'main-products-list',
            'rowOptions' => function($model){
                return [
                    'id' => 'product_item_'.$model->id_product
                ];
            },
            'columns' => [
                ['class' => 'yii\grid\CheckboxColumn'],
                [
                    'label' => '',
                    'headerOptions' => ['style' => 'width:45px;'],
                    'format' => 'raw',
                    'value' => function ($model){
                        return '<span class="handle">
                                    <i class="fas fa-ellipsis-v"></i>
                                    <i class="fas fa-ellipsis-v"></i>
                                </span>';
                    }
                ],
                [
                    'attribute' => 'm_photo',
                    'label' => 'Картинка',
                    'filter' => false,
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width:150px;'],
                    'value' => function ($model) {
                        return '<a href="'.($model->url ? '/'.$model->url.'/': '/product/'.$model->ident.'/').'" target="_blank"><img src="' . \app\components\Helper::thumb(['image' => $model->m_photo, 'size' => '80x0']) . '"></a>';
                    }
                ],
                [
                    'attribute' => 'caption',
                    'label' => 'Название',
                    'filter' => false,
                ],
                [
                    'attribute' => 'art',
                    'label' => 'Артикул',
                    'filter' => false,
                ],
                [
                    'attribute' => 'id_collection',
                    'label' => 'Коллекция',
                    'filter' => false,
                    'value' => function ($model) use ($collections_arr) {
                        if (isset($collections_arr[$model->id_my_collection])) {
                            return $collections_arr[$model->id_my_collection];
                        }
                    }
                ],
                [
                    'attribute' => 'id_type',
                    'label' => 'Тип',
                    'filter' => false,
                    'value' => function ($model) use ($types_list) {
                        if (isset($types_list[$model->id_type])) {
                            return $types_list[$model->id_type];
                        }
                    }
                ],
                [
                    'attribute' => 'id_sex',
                    'label' => 'Пол',
                    'filter' => false,
                    'value' => function ($model) use ($sex_list) {
                        if (isset($sex_list[$model->id_sex])) {
                            return $sex_list[$model->id_sex];
                        }
                    }
                ],
                [
                    'attribute' => 'price',
                    'label' => 'Цена',
                    'filter' => false,
                    'format' => 'raw',
                    'value' => function ($model) use ($manage_price){
                        $model = $manage_price->getProductPrice($model);
                        return ($model->old_price ? '<p><del>' . $model->old_price . 'р.</del></p>' : '') . '<p>' . $model->price . 'р.</p>';
                    }
                ],
                [
                    'attribute' => 'visible',
                    'label' => 'Видимость',
                    'filter' => false,
                    'format' => 'raw',
                    'value' => function ($model) {
                        $html = '<div class="icheck-primary d-inline ml-2" title="Видимость принта">
                                    <input class="js-check-action" type="checkbox" data-action="visible" name="product" value="' . $model->id_product . '" id="check_' . $model->id_product . '" ' . ($model->visible ? 'checked' : '') . '>
                                    <label for="check_' . $model->id_product . '"></label>
                                 </div>';
                        return $html;
                    }
                ],
                [
                    'attribute' => 'is_main_page',
                    'label' => 'На главную',
                    'filter' => false,
                    'format' => 'raw',
                    'value' => function ($model) {
                        $html = '<div class="icheck-primary d-inline ml-2" title="На главную">
                                    <input class="js-check-action" type="checkbox" data-action="main_page" name="product" value="' . $model->id_product . '" id="check_main_page_' . $model->id_product . '" ' . ($model->is_main_page ? 'checked' : '') . '>
                                    <label for="check_main_page_' . $model->id_product . '"></label>
                                 </div>';
                        return $html;
                    }
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{seo} {delete}',
                    'buttons' => [
                        'delete' => function($url, $model, $key){
                            return '<a href="'.$url.'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post" class="btn btn-danger btn-xs">удалить</a>';
                        },
                        'seo' => function($url, $model, $key){
                            return '<a href="'.$url.'" title="СЕО" aria-label="Удалить" data-pjax="0" class="btn btn-info btn-xs" type="button" data-toggle="modal" data-target="#product_seo_modal" data-product="'.$model->id_product.'">СЕО</a>';
                        }
                    ]
                ]
            ]
        ]);
        ?>
    </div>
    <!-- /.card-body -->
</div>
<div class="modal" id="product_seo_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">СЕО</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <form id="product_seo_modal_form"></form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-success js-save-seo-btn">Сохранить</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<? 
    $this->registerCssFile("/plugins/summernote/summernote-bs4.min.css");
    $this->registerJsFile("/plugins/summernote/summernote-bs4.min.js",[
        'depends' => [
            \yii\web\JqueryAsset::className()
        ]
    ]);
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var __token = $('meta[name=csrf-token]').attr('content');

        $('#product_seo_modal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id_product = button.data('product');
            var modal = $(this);
            var form = $('#product_seo_modal_form');
            $.post('/cms/products/get-seo-form/',{id_product:id_product},function(data){
                if(data.success){
                    form.html(data.form);
                    form.find('#seo_form_content_product').summernote();
                }
            });
        });

        $('#product_seo_modal').on('hidden.bs.modal', function (event) {
            $('#product_seo_modal_form').html('');
        });

        $('.js-save-seo-btn').on('click',function(event){
            event.preventDefault();
            var form = $('#product_seo_modal_form'); 
            $.post('/cms/products/add-seo/',form.serialize(),function(data){
                if (data.success) {
                    form.html(data.form);
                    form.find('#seo_form_content_product').summernote();
                    window.__Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                }else{
                    window.__Toast.fire({
                        icon: 'error',
                        title: data.message
                    });
                }
            });
        });

        $('.select-on-check-all').on('change',function () {
             $('#selected_rows_count').text($('#main-products-list tbody tr td:first-child input:checked').length);
        });

        $('.selected_rows_action').on('click',function () {
            var _this = $(this);
            var selected_rows = $('#main-products-list tbody tr td:first-child input:checked');
            if(selected_rows.length){
                var selected_ids = [];
                selected_rows.each(function () {
                    selected_ids.push($(this).val());
                });
                if(_this.data('alert')){
                    selected_ids = selected_ids.join(',');
                    if(confirm(_this.data('alert') + '\n' + selected_ids)){
                        $.post('/cms/products/selected-rows/',{
                            action: _this.data('action'),
                            ids:  selected_ids
                        },function (data) {
                            window.location.reload();
                        });
                    }
                }
            }else{
                alert('Нет отмеченных строк');
            }
        });

        $('.js-check-action').on('change', function () {
            var _this = $(this);
            var val = 0;
            if (_this.prop('checked')) {
                val = 1;
            }
            $.post('/cms/products/action/', {
                id_product: _this.val(),
                action: _this.data('action'),
                value: val
            }, function (data) {
                if (data.success) {
                    window.__Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                }
            });
        });

        sortCollections();
        function sortCollections() {
            $('#main-products-list table tbody').sortable({
                placeholder: 'sort-highlight',
                handle: '.handle',
                forcePlaceholderSize: true,
                zIndex: 999999,
                update: function () {
                    var sort_list = $(this).sortable('serialize', {key: 'items[]', attribute: 'id'});
                    $.ajax({
                        'url': '/cms/products/sort-products/',
                        'type': 'post',
                        'data': '_csrf=' + __token + '&action=sort_products' + '&' + sort_list,
                        'success': function (data) {
                            if (data.success) {
                                window.__Toast.fire({
                                    icon: 'success',
                                    title: data.message
                                });
                            }
                        }
                    });
                }
            }).disableSelection();
        }
    });
</script>