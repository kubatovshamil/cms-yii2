<?php

/**
 * @var $sizes app\models\Sizes;
 * @var $types app\models\Types;
 */

use app\models\Types;
use \yii\helpers\ArrayHelper;
$this->title = 'Размеры и Типы';
$this->params['breadcrumbs'][] = $this->title;
$sizes_list = $sizes ? ArrayHelper::map($sizes,'id_size','caption') : [];
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Настройка Размеров и Типов</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <form id="print-bar-types-and-sizes-form">
            <div class="row">
                <div class="col-md-3">
                    <label>Действие</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <select id="pb-action-select" class="form-control select2" style="width: 100%;"
                                data-placeholder="Выбрать действие" data-search="false"
                                data-minimum-results-for-search="Infinity" name="action">
                            <option value=""></option>
                            <option value="install_sizes_and_types">Загрузить Размеры и Типы</option>
                            <option value="install_characteristics">Загрузить характеристики товаров</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <button type="submit" class="btn btn-success pb-js-btn-action" value="Загрузить">Загрузить
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Типы</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
            </button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <!-- NO --  table-bordered     -->
        <table class="table table-hover text-nowrap">
            <thead>
            <tr>
                <th width="40px;"></th>
                <!--<th width="50px;">#ID</th>-->
                <th>Тип</th>
                <th>Размеры муж.</th>
                <th>Размеры жен.</th>
                <th>Размеры дет.</th>
                <th>Детский</th>
                <th>Вес</th>
                <th width="50px">Видимость</th>
            </tr>
            </thead>
            <tbody id="main-types-list">
            <? if ($types) { ?>
                <? foreach ($types as $type) { ?>
                    <tr id="type_id_<?= $type['id_type'] ?>">
                        <td class="pl-3 pr-3">
                            <span class="handle">
                                <i class="fas fa-ellipsis-v"></i>
                                <i class="fas fa-ellipsis-v"></i>
                            </span>
                        </td>
                        <!--<td>-->
                            <? // $type->id_type ?>
                        <!--</td>-->
                        <td><?= $type->caption ?></td>
                        <td>
                            <? if($type->men_sizes){ ?>
                                <? $m_sizes = explode(',',$type->men_sizes); ?>
                                <? foreach ($m_sizes as $m_size){ ?>
                                    <? if(isset($sizes_list[$m_size])){ ?>
                                    <span class="badge bg-primary"><?=$sizes_list[$m_size]?></span>
                                    <? } ?>
                                <? } ?>
                            <? } ?>
                        </td>
                        <td>
                            <? if($type->wom_sizes){ ?>
                                <? $w_sizes = explode(',',$type->wom_sizes); ?>
                                <? foreach ($w_sizes as $w_size){ ?>
                                    <? if(isset($sizes_list[$w_size])){ ?>
                                        <span class="badge badge-info"><?=$sizes_list[$w_size]?></span>
                                    <? } ?>
                                <? } ?>
                            <? } ?>
                        </td>
                        <td>
                            <? if($type->children_sizes){ ?>
                                <? $c_sizes = explode(',',$type->children_sizes); ?>
                                <? foreach ($c_sizes as $c_size){ ?>
                                    <? if(isset($sizes_list[$c_size])){ ?>
                                        <span class="badge bg-warning"><?=$sizes_list[$c_size]?></span>
                                    <? } ?>
                                <? } ?>
                            <? } ?>
                        </td>
                        <td><?= $type->child ? '<span class="badge bg-success">Да</span>' : '<span class="badge bg-danger">Нет</span>' ?></td>
                        <td><?= $type->weight ?></td>
                        <td>
                            <div class="icheck-primary d-inline" title="Видимость Типа">
                                <input class="js-visibility-action"
                                       type="checkbox"
                                       name="type"
                                       value="<?= $type->id_type ?>"
                                       id="check_type_<?= $type->id_type ?>"
                                    <?= $type->visible ? 'checked' : '' ?>
                                >
                                <label for="check_type_<?= $type->id_type ?>"></label>
                            </div>
                        </td>
                    </tr>
                <? } ?>
            <? } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Размеры</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
            </button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <!-- NO --  table-bordered    -->
        <table class="table table-hover text-nowrap">
            <thead>
            <tr>
                <!-- <th width="50px;">#ID</th>-->
                <th>Размер</th>
                <th>Размер муж. (RU)</th>
                <th>Размер жен. (RU)</th>
                <th>Детский</th>
                <th width="50px;">Видимость</th>
            </tr>
            </thead>
            <tbody>
            <? if ($sizes) { ?>
                <? foreach ($sizes as $size) { ?>
                    <tr>
                        <td><?= $size->caption ?></td>
                        <td><?= $size->rus_caption_men ?></td>
                        <td><?= $size->rus_caption_wom ?></td>
                        <td><?= $size->children ? '<span class="badge bg-success">Да</span>' : '<span class="badge bg-danger">Нет</span>' ?></td>
                        <td>
                            <div class="icheck-primary d-inline" title="Видимость Размера">
                                <input class="js-visibility-action"
                                       type="checkbox"
                                       name="size"
                                       value="<?= $size->id_size ?>"
                                       id="check_size_<?= $size->id_size ?>"
                                    <?= $size->visible ? 'checked' : '' ?>
                                >
                                <label for="check_size_<?= $size->id_size ?>"></label>
                            </div>
                        </td>
                    </tr>
                <? } ?>
            <? } ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var __token = $('meta[name=csrf-token]').attr('content');
        $('#print-bar-types-and-sizes-form').on('submit', function (e) {
            e.preventDefault();
            var _this = $(this);
            if ($('#pb-action-select').val()) {
                $.post('/cms/types-and-sizes/action/', _this.serialize(), function (data) {
                    if (data.success) {
                        window.location.reload();
                    }
                });
            }
        });
        $('.js-visibility-action').on('change', function () {
            var _this = $(this);
            var visible = 0;
            if (_this.prop('checked')) {
                visible = 1;
            }
            $.post('/cms/types-and-sizes/action/', {
                'action': 'visible',
                'id': _this.val(),
                'list_name': _this.attr('name'),
                'visible': visible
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
            $('#main-types-list').sortable({
                placeholder: 'sort-highlight',
                handle: '.handle',
                forcePlaceholderSize: true,
                zIndex: 999999,
                update: function () {
                    var sort_list = $(this).sortable('serialize', {key: 'items[]', attribute: 'id'});
                    console.log(sort_list)
                    $.ajax({
                        'url': '/cms/types-and-sizes/action/',
                        'type': 'post',
                        'data': '_csrf=' + __token + '&action=sort_types' + '&' + sort_list,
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
