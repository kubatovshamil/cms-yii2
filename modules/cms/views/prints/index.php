<?php
/* @var $this yii\web\View
 * @var $searchData array
 * @var $api_collections array
 * @var $api_types array
 * @var $sex_list array
 * @var $pages
 */
use app\models\Collections;
use app\models\SexList;
use app\models\Types;
use yii\bootstrap4\ActiveForm;
use yii\widgets\LinkPager;
$api_collections = Collections::getPbCollections();
$my_collections = Collections::getMyCollections();
$api_types = Types::getPbTypes();
$sex_list = SexList::getList();
$this->title = 'Принты';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Принты PrintBar</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <? $form = ActiveForm::begin(['action'=>['index'],'id'=>'pb_search_form','method'=>'get']); ?>
            <div class="row mb-3">
                <div class="col-md-12">
                    <h3 class="card-title">Фильтр</h3>
                </div>
                <div class="col-md-12"><hr></div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <input type="text" name="art" class="form-control" value="<?=Yii::$app->request->get('art')?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <select class="form-control selectpicker" title="Выбрать коллекцию" data-live-search="true" name="id_collection">
                            <option value="">Выбрать коллекцию</option>
                            <? foreach ($api_collections as $collection){ ?>
                                <? if(!empty($collection['sub_collections'])){ ?>
                                    <optgroup label="<?=$collection['title']?>">
                                        <? foreach ($collection['sub_collections'] as $sub){ ?>
                                            <option value="<?=$sub['id']?>" <?= Yii::$app->request->get('id_collection') == $sub['id'] ? 'selected' :'' ?>><?=$sub['title']?></option>
                                        <? } ?>
                                    </optgroup>
                                <? }else{?>
                                    <? if(!empty($collection['id'])){ ?>
                                    <option value="<?=$collection['id']?>" <?= Yii::$app->request->get('id_collection') == $collection['id'] ? 'selected' :'' ?>><?=$collection['title']?></option>
                                    <? } ?>
                                <? } ?>
                            <? } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <select class="form-control selectpicker" title="Выбрать тип" data-live-search="true" name="id_type">
                            <option value="">Выбрать тип</option>
                            <? foreach ($api_types as $type){?>
                                <? if(!empty($type['id_type'])){?>
                                <option value="<?=$type['id_type']?>" <?= Yii::$app->request->get('id_type') == $type['id_type'] ? 'selected' :'' ?>><?=$type['caption']?></option>
                                <? } ?>
                            <? } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <select class="form-control selectpicker" title="Выбрать пол" data-live-search="true" name="id_sex">
                            <option value="">Выбрать пол</option>
                            <? foreach ($sex_list as $sex){?>
                                <option value="<?=$sex['id_sex']?>" <?= Yii::$app->request->get('id_sex') === $sex['id_sex'] ? 'selected' :'' ?>><?=$sex['caption']?></option>
                            <? } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="hidden" name="prints_length" value="<?= !empty($searchData['products_count']) ? $searchData['products_count'] : 0 ?>">
                    <input id="id_my_collection_inp" type="hidden" name="id_my_collection" value="<?=Yii::$app->request->get('id_my_collection')?>">
                    <input id="save_to_my_collection_inp" type="hidden" name="save_to_my_collection" value="<?=Yii::$app->request->get('save_to_my_collection')?>">
                    <div class="form-group">
                        <button class="btn btn-success pb-js-btn-action">Поиск</button>
                        <a class="btn btn-default" href="/cms/prints/index/">Очистить</a>
                    </div>
                </div>
            </div>
        <? ActiveForm::end(); ?>
        <div class="row">
            <div class="col-md-12">
                <?= $this->render('_api_products',['data'=>$searchData]) ?>
            </div>
            <div class="col-md-12 mt-2">
                <?= LinkPager::widget([
                    'pagination' => $pages,
                ]); ?>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $(document).on('change','#my_collections_list_select',function () {
            if($(this).val()){
                $('#save_to_my_collection_inp').val(1);
                $('#id_my_collection_inp').val($(this).val());
            }else{
                $('#save_to_my_collection_inp').val('');
                $('#id_my_collection_inp').val('');
            }
        });
        $(document).on('click','.checked_all',function () {
            $('.save_print_product').each(function () {
                if(!$(this).prop('checked')){
                    $(this).prop('checked',true);
                }
            });
        });
        $(document).on('click','.unchecked_all ',function () {
            $('.save_print_product').each(function () {
                if($(this).prop('checked')){
                    $(this).prop('checked',false);
                }
            });
        });
        $(document).on('click','.save_checked',function () {
            var _fd = new FormData();
            var _my_collections_list = $('#my_collections_list_select');
            showLader();
            _fd.append('action','save_checked_prints');
            $('.save_print_product').each(function () {
                if($(this).prop('checked')){
                    _fd.append('products[]',$(this).val());
                }
            });
            if(_my_collections_list.val()){
                _fd.append('my_collection_id',_my_collections_list.val());
                _fd.append('save_to_my_collection','1');
            }
            $.ajax({
                url: '/cms/prints/create/',
                data: _fd,
                cache: false,
                processData: false,
                contentType: false,
                type: 'POST',
                success: function (data) {
                    if(data.success){
                        window.__Toast.fire({
                            icon: 'success',
                            title: data.message
                        });
                    }
                    removeLoader()
                }
            });
        });
        $(document).on('click','.save_all_prints',function (e) {
            var _fd = $('#pb_search_form');
            e.preventDefault();
            showLader();
            $.ajax({
                url: '/cms/prints/save-all-prints/',
                data: _fd.serialize(),
                cache: false,
                processData: false,
                contentType: false,
                type: 'GET',
                success: function (data) {
                    if(data.success){
                        window.__Toast.fire({
                            icon: 'success',
                            title: data.message
                        });
                    }
                    removeLoader();
                }
            });
        });
    });
</script>
