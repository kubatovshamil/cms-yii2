<?php
/**
 * @var $this yii\web\View
 * @var $collections
 */
use app\models\Collections;
$this->title = 'Коллекции';
$this->params['breadcrumbs'][] = $this->title;
$all_collections = Collections::getListCollectionsAll();
function get_btn_template($item){
    if(!$item->is_pb){
        if($item->id_parent == 0){
            ?>
                <a href="#"
                   class="btn btn-xs btn-success"
                   data-id="<?=$item->id_collection?>"
                   data-action="edit"
                   title="добавить коллекцию"
                   data-toggle="modal"
                   data-target="#new-collection-modal"
                   onclick="window.__parent_collection_id='<?=$item->id_collection?>'"
                >
                    добавить субколлекцию
                </a>
            <?
        }
    ?>
        <a href="#"
           class="btn btn-xs btn-info"
           data-id="<?=$item->id_collection?>"
           data-action="edit"
           title="редактировать коллекцию"
           data-toggle="modal"
           data-target="#update-collection-modal"
           onclick="window.__update_collection_id='<?=$item->id_collection?>'; window.__update_collection_parent='<?=$item->id_parent?>';"
        >
            редактировать
        </a>
    <? } ?>
    <? if($item->is_pb) {?>
        <? if($item->id_parent > 0){?>
            <a class="btn btn-primary btn-xs" href="/cms/prints/index/?id_collection=<?=$item->id_pb?>" title="продукты принтбар">
                загрузить принты
            </a>
        <? } ?>
    <?} else { ?>
        <a class="btn btn-primary btn-xs" href="/cms/prints/index/?id_my_collection=<?=$item->id_collection?>&save_to_my_collection=1" title="продукты принтбар">
            загрузить принты
        </a>
    <? } ?>
    <a href="#"
       class="btn btn-xs btn-info"
       data-toggle="modal"
       data-target="#collection_seo_modal"
       data-collection="<?=$item->id_collection?>">
        сео
    </a>
    <a href="#"
       class="btn btn-xs btn-danger js-action-collection"
       data-id="<?=$item->id_collection?>"
       data-action="delete"
       title="удалить коллекцию <?= $item->is_pb ? 'принтибар' : ''?>"
    >
        удалить
    </a>
<?
}
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Настройки Коллекций PrintBar</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <form id="print-bar-collections-form">
            <div class="row">
                <div class="col-md-3">
                    <label>Действие</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <select id="pb-action-select" class="form-control select2" style="width: 100%;" data-placeholder="Выбрать действие" data-search="false" data-minimum-results-for-search="Infinity" name="action">
                            <option value=""></option>
                            <option value="install">Загрузить Все Коллекции принтбар</option>
                            <option value="partial">Загрузить частично</option>
                            <option value="update">Обновить</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group" data-action="install">
                        <button class="btn btn-success pb-js-btn-action" value="Загрузить">Загрузить</button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p>
                        При загрузке коллекций продукты с коллекциями не загружаются.<br>
                        Для загрузки продуктов воспользуйтесь <a href="/cms/prints/">разделом - Загрузка принтов</a>.<br>
                        Или после загрузки коллекций воспользуйтесь кнопкой - <b>загрузить принты</b> в таблице.
                    </p>
                </div>
            </div>
        </form>
    </div>
    <!-- /.card-body -->
</div>

<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Коллекции</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-8">
                <form method="get" action="/cms/collections/index/">
                    <ul class="nav nav-pills">
                        <li class="nav-item mr-1">
                            <button class="btn btn-<?= Yii::$app->request->get('show','all') == 'all' ? 'primary' : 'default' ?>" name="show" value="all">Все</button>
                        </li>
                        <li class="nav-item mr-1">
                            <button class="btn btn-<?= Yii::$app->request->get('show','all') == 'printbar' ? 'primary' : 'default' ?>" name="show" value="printbar">PrintBar</button>
                        </li>
                        <li class="nav-item mr-1">
                            <button class="btn btn-<?= Yii::$app->request->get('show','all') == 'my' ? 'primary' : 'default' ?>" name="show" value="my">Мои</button>
                        </li>
                        <li class="nav-item mr-1">
                            <button class="btn btn-<?= Yii::$app->request->get('show','all') == 'visible' ? 'primary' : 'default' ?>" name="show" value="visible">Активные</button>
                        </li>
                    </ul>
                </form>
            </div>
            <div class="col-md-4">
                <button class="btn btn-success float-right" data-toggle="modal" data-target="#new-collection-modal">Созадть свою коллекцию</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="collections-table table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 2%"></th>
                                <th style="width: 15%">Название</th>
                                <th style="width: 15%">Показывать в каталоге</th>
                                <th style="width: 40%">Действие</th>
                            </tr>
                        </thead>
                        <? if(!empty($collections)){?>
                            <? foreach ($collections as $collection){ ?>
                                <tbody id="item_<?=$collection->id_collection?>" class="sortable">
                                    <tr style="background-color: #f8f9fa;">
                                       <td>
                                           <span class="handle"><i class="fas fa-ellipsis-v"></i><i class="fas fa-ellipsis-v"></i></span>
                                       </td>
                                       <td><?= $collection->caption ?></td>
                                       <td>
                                           <div class="icheck-primary d-inline ml-2" title="Видимость колекции">
                                               <input class="js-visibility-collection-action"type="checkbox"name="collection[]"value="<?= $collection->id_collection ?>" id="check_<?= $collection->id_collection ?>" <?= $collection->visible ? 'checked': ''?>>
                                               <label for="check_<?= $collection->id_collection ?>"></label>
                                           </div>
                                       </td>
                                       <td>
                                           <? get_btn_template($collection); ?>
                                       </td>
                                    </tr>
                                    <? if($collection->ids_sub){?>
                                        <? $sub_cols = explode(',',$collection->ids_sub)?>
                                        <? if($sub_cols && is_array($sub_cols)){ ?>
                                            <? foreach ($sub_cols as $sub){ ?>
                                            <? $sub = isset($all_collections[$sub]) ? (object) $all_collections[$sub] : false;?>
                                                <? if($sub && is_object($sub)){?>
                                                    <tr id="item_<?=$sub->id_collection?>" class="meal">
                                                        <td>
                                                            <span class="handle"><i class="fas fa-ellipsis-v"></i><i class="fas fa-ellipsis-v"></i></span>
                                                        </td>
                                                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&mdash;&nbsp;<?= $sub->caption ?></td>
                                                        <td>
                                                            <div class="icheck-primary d-inline ml-2" title="Видимость колекции">
                                                                <input class="js-visibility-collection-action" type="checkbox" name="collection[]" value="<?= $sub->id_collection ?>" id="check_<?= $sub->id_collection ?>" <?= $sub->visible ? 'checked': ''?>>
                                                                <label for="check_<?= $sub->id_collection ?>"></label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <? get_btn_template($sub); ?>
                                                        </td>
                                                    </tr>
                                                <? } ?>
                                            <? } ?>
                                        <? } ?>
                                    <? } ?>
                                </tbody>
                            <? } ?>
                        <? } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="product-collection-modal">
    <!-- .modal-dialog -->
    <div class="modal-dialog modal-lg">
        <!-- .modal-content -->
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Загрузить принты</span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!--<iframe src="/cms/collections/products/" style="display: block; width: 100%; border: none; height: 600px;"></iframe>-->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- #new-collection-modal .modal-->
<div class="modal fade" id="new-collection-modal">
    <!-- .modal-dialog -->
    <div class="modal-dialog">
        <!-- .modal-content -->
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Создать коллекцию</span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-block"></div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- #update-collection-modal .modal-->
<div class="modal fade" id="update-collection-modal">
    <!-- .modal-dialog -->
    <div class="modal-dialog">
        <!-- .modal-content -->
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Редактировать коллекцию</span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-block"></div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!--/ #update-collection-modal .modal-->
<!-- #partial-collections-modal .modal -->
<div class="modal fade" id="partial-collections-modal">
    <!-- .modal-dialog -->
    <div class="modal-dialog">
        <!-- .modal-content -->
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Выбор коллекций из списка <small class="text-muted mr-3">&copy;PrintBar</small></span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="partial-collections-form">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <!--
                            <div class="input-group">
                                <input class="form-control" type="text" placeholder="Поиск">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                            </div>
                            -->
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="partial-collections-list todo-list border-top" style="max-height: 400px;"></ul>
                        </div>
                    </div>
                    <input type="hidden" name="_action" value="partial">
                </form>
            </div>
            <div class="modal-footer justify-content-right">
                <button id="save-partial-collections-btn" type="button" class="btn btn-primary">Загрузить частично</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="modal" id="collection_seo_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">СЕО</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <form id="collection_seo_modal_form"></form>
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
        window.__opened_tab_action = 'all_collections';
        var __token = $('meta[name=csrf-token]').attr('content');
        // $('#product-collection-modal').on('show.bs.modal', function (event) {
        //     var button = $(event.relatedTarget);
        //     var src = button.attr('href');
        //     var modal = $(this);
        //     modal.find('iframe').attr({src:src});
        // });
        $('#collection_seo_modal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id_collection = button.data('collection');
            var form = $('#collection_seo_modal_form');
            $.post('/cms/collections/get-seo-form/',{id_collection:id_collection},function(data){
                if(data.success){
                    form.html(data.form);
                    form.find('#seo_form_content_collection').summernote();
                }
            });
        });
        $('#collection_seo_modal').on('hidden.bs.modal', function (event) {
            $('#collection_seo_modal_form').html('');
        });
        $('.js-save-seo-btn').on('click',function(event){
            event.preventDefault();
            var form = $('#collection_seo_modal_form');
            $.post('/cms/collections/add-seo/',form.serialize(),function(data){
                if (data.success) {
                    form.html(data.form);
                    form.find('#seo_form_content_collection').summernote();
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
        $('#pb-action-select').on('change',function () {
            var _str_o = {
                'install':'Загрузить',
                'partial':'Загрузить частично',
                'update':'Обновить'
            };
            if($(this).val()){
                $('.pb-js-btn-action').text(_str_o[$(this).val()]);
                if($(this).val() == 'partial'){
                    var partial_modal = $('#partial-collections-modal');
                    showLader();
                    $.post('/cms/collections/printbar/',{
                        _csrf: __token,
                        _action: 'get_printbar_collections',
                    },function (data) {
                        if(data.success){
                            partial_modal.find('.partial-collections-list').html(data.data);
                            partial_modal.modal('show');
                        }
                    });
                    partial_modal.on('shown.bs.modal', function(){
                        removeLoader();
                    });
                }
            }else{
                $('.pb-js-btn-action').text('Загрузить');
            }
        });
        $('#print-bar-collections-form').on('submit',function (e) {
            e.preventDefault();
            var _action = $(this)[0].elements['action'].value;
            var _valid = false;
            if(_action){
                switch (_action) {
                    case 'install':
                        if(confirm('Коллекции PrintBar будут обновлены!')){
                            _valid = true;
                        }
                        break;
                    case 'partial':
                    case 'update':
                        _valid = true;
                        break;
                }
                if(_valid){
                    showLader();
                    $.post('/cms/collections/printbar/',{
                        _csrf: __token,
                        _action: _action,
                    },function (data) {
                        removeLoader();
                        window.__Toast.fire({
                            icon: 'success',
                            title: 'Список коллекций обновлен.'
                        });
                        location.reload();
                    });
                }
            }
            return false;
        });
        $('#save-partial-collections-btn').on('click',function (e) {
            e.preventDefault();
            $('#partial-collections-form').submit();
        });
        $('#partial-collections-form').on('submit',function (e) {
            e.preventDefault();
            showLader();
            $.post('/cms/collections/printbar/',$(this).serialize(),function (data) {
                if(data.success){
                    removeLoader();
                    getCollectionsList();
                    window.__Toast.fire({
                        icon: 'success',
                        title: 'Список коллекций обновлен.'
                    });
                }
            });
        });
        $('.collections-tab').on('click',function (e) {
            e.preventDefault();
            var _this = $(this);
            var _action = _this.data('action');
            if(_action){
                window.__opened_tab_action = _action;
                showLader();
                getCollectionsList();
            }
        });
        $(document).on('change','.js-visibility-collection-action',function () {
            var _prent = $(this).closest('li');
            var _sub_collections = _prent.find('ul.sub-collections-list li');
            var visible =  $(this).prop('checked') ? 1 : 0;
            if(_sub_collections.length){
                _sub_collections.find('.js-visibility-collection-action').each(function () {
                    $(this).prop('checked',visible)
                });
            }
            $.post('/cms/collections/collection-actions/',{
                _csrf: __token,
                _action: 'visibility',
                id_collection: $(this).val(),
                visible: visible
            },function (data) {
                if(data.success){
                    window.__Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                }
            });
        });
        $(document).on('show.bs.modal','#new-collection-modal',function () {
            var _this = $(this);
            $.post('/cms/collections/get-collection-form/',{},function (data) {
                if(data.success){
                    _this.find('.form-block').html(data.form);
                    if(window.__parent_collection_id){
                        _this.find('.selectpicker').val(window.__parent_collection_id);
                    }
                    _this.find('.selectpicker').selectpicker();
                }
            });
        });
        $(document).on('hide.bs.modal','#new-collection-modal',function () {
            window.__parent_collection_id = 0;
        });
        $(document).on('show.bs.modal','#update-collection-modal',function () {
            var _this = $(this);
            $.post('/cms/collections/get-collection-form/',{
                id_collection: window.__update_collection_id
            },function (data) {
                if(data.success){
                    _this.find('.form-block').html(data.form);
                    _this.find('.selectpicker').selectpicker();
                }
                window.__update_collection_id = 0;
            });
        });
        $(document).on('beforeSubmit','#create-collection-form',function(){
            var _this = $(this);
            var fd = _this.serialize();
            _this.addClass('load-form');
            $.post('/cms/collections/create/',fd,function(data){
                if(data.success){
                    window.__Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                    location.reload();
                }
            });
            return false;
        });
        $(document).on('beforeSubmit','#update-collection-form',function(){
            var _this = $(this);
            var fd = _this.serialize();
            _this.addClass('load-form');
            $.post('/cms/collections/update/',fd,function(data){
                if(data.success){
                    window.__Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                    location.reload();
                }
            });
            return false;
        });
        $(document).on('click','.js-action-collection',function (e) {
            e.preventDefault();
            var _this = $(this);
            var _action = _this.data('action');
            var _id_collection = _this.data('id');
            var icon = 'success';
            if(_action){
                if(_action == 'delete'){
                    if(!confirm('Удалить коллекцию')){
                        return;
                    }
                }
                $.post('/cms/collections/collection-actions/',{
                    _csrf: __token,
                    _action: _action,
                    id_collection: _id_collection
                },function (data) {
                    if(data.success){
                        if(_action == 'delete'){
                            icon = 'error';
                        }
                        window.__Toast.fire({
                            icon: icon,
                            title: data.message
                        });
                        location.reload();
                    }
                });
            }
        });
        $('.collections-table').sortable({
            placeholder         : 'sort-highlight',
            forcePlaceholderSize: true,
            zIndex              : 999999,
            cancel: 'thead',
            update: function () {
                var sort_list = $(this).sortable('serialize',{key: 'items[]', attribute: 'id'});
                $.ajax({
                    'url': '/cms/collections/sortable/',
                    'type': 'post',
                    'data': '_csrf='+__token+'&'+sort_list,
                    'success': function(data) {
                        if(data.success){
                            window.__Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                        }
                    }
                });
            }
        }).disableSelection();
        $('.sortable').sortable({
            connectWith: '.sortable',
            items: 'tr.meal',
            placeholder: 'sort-highlight',
            forcePlaceholderSize: true,
            zIndex: 999999,
            update: function () {
                var sort_list = $(this).sortable('serialize',{key: 'items[]', attribute: 'id'});
                $.ajax({
                    'url': '/cms/collections/sortable/',
                    'type': 'post',
                    'data': '_csrf='+__token+'&'+sort_list,
                    'success': function(data) {
                        if(data.success){
                            window.__Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                        }
                    }
                });
            }
        }).disableSelection();
        function getCollectionsList() {
            $.post('/cms/collections/collection-actions/',{
                _csrf: __token,
                _action: window.__opened_tab_action,
            },function (data) {
                if(data.success){
                    $('#main-collections-list').html(data.message);
                    removeLoader();
                    initTooltips();
                    sortCollections();
                    if(window.__parent_collection_id){
                        getSubCollectionList(window.__parent_collection_id);
                    }
                }
            });
        }
        function getSubCollectionList(id_parent,cb=false) {
            $.post('/cms/collections/collection-actions/',{
                _csrf: __token,
                _action: 'get_sub_collections',
                id_collection: id_parent
            },function (data) {
                if(data.success){
                    if(typeof cb == "function"){
                        (cb)(data);
                    }
                    sortCollections('.sub-collections-list');
                }
            });
        }
    });
</script>
