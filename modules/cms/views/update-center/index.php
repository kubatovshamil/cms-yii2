<?php
/**
 * @var $this yii\web\View
 */
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\UpdateCenter;
use yii\data\ActiveDataProvider;
$this->title = 'Центр обновлений';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <?= Html::a('Обновления CMS', ['javascript:void(0)'], ['class' => 'btn btn-success float-right find-updates-btn']) ?>
    </div>
</div>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Список доступных обновлений</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div id="update-center-main-cart" class="card-body">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link active" role="tab" href="#update-center-updates-cart" aria-controls="update-center-updates-cart">Обновления</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" role="tab" href="#installed-updates-cart" aria-controls="installed-updates-cart">Установленные обновления</a>
            </li>
        </ul>
        <div class="tab-content" style="margin-top: 15px;">
            <div id="update-center-updates-cart" role="tabpanel" class="tab-pane fade active show"></div>
            <div id="installed-updates-cart" role="tabpanel" class="tab-pane fade">
                <?
                    $updates_query = UpdateCenter::find()->where(['install'=>1])->asArray()->all();
                    $dataProvider = new \yii\data\ArrayDataProvider([
                        'allModels' => $updates_query,
                        'pagination' => [
                            'pageSize' => 100,
                        ],
                    ]);
                ?>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'columns' => [
                        [
                            'label' => 'Обновление',
                            'value' => function($model){
                                return unserialize($model['params'])['title'];
                            }
                        ],
                        [
                            'label' => 'Описание',
                            'format' => 'raw',
                            'value' => function($model){
                                return unserialize($model['params'])['description'];
                            }
                        ],
                        [
                            'label' => 'Размер загрузки',
                            'format' => 'raw',
                            'value' => function($model){
                                return unserialize($model['params'])['arhive_size'] .' kb';
                            }
                        ],
                        [
                            'label' => 'Дата загрузки',
                            'format' => 'raw',
                            'value' => function($model){
                                return $model['created_at'];
                            }
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $(document).on('click','#update-center-main-cart .nav-link',function (e) {
            e.preventDefault();
            $('#update-center-main-cart .nav-link').removeClass('active');
            $(this).addClass('active');
            $('#update-center-main-cart .tab-content .tab-pane').removeClass('active show');
            $($(this).attr('href')).addClass('active show');
        });
        $(document).on('change','.select-on-check-all',function () {
            $('#selected_rows_count').text($('#main-updates-list tbody tr td:first-child input:checked').length);
        });
        $(document).on('click','.selected_rows_action',function () {
            var _this = $(this);
            var selected_rows = $('#main-updates-list tbody tr td:first-child input:checked');
            if(selected_rows.length){
                var selected_ids = [];
                selected_rows.each(function () {
                    selected_ids.push($(this).closest('tr').data('code'));
                });
                if(_this.data('alert')){
                    selected_ids = selected_ids.join(',');
                    if(confirm(_this.data('alert'))){
                        showLader();
                        $.post('/cms/update-center/install-updates/',{
                            action: _this.data('action'),
                            codes:  selected_ids
                        },function (data) {
                            if(data.success){
                                window.__Toast.fire({
                                    icon: 'success',
                                    title: data.message
                                });
                            }
                            removeLoader();
                        });
                    }
                }
            }else{
                alert('Нет отмеченных строк');
            }
        });
        $(document).on('click','.find-updates-btn',function (e) {
            e.preventDefault();
            showLader();
            initUpdateCenter(function (data) {
                if(data.count && parseInt(data.count) > 0){
                    $('.cms_update-center_actions').html('<span class="badge badge-danger right">'+data.count+'</span>');
                    $('#update-center-updates-cart').html(data.view);
                }else{
                    $('#update-center-updates-cart').html('<p>Нет доступных обновлений</p>');
                }
                removeLoader();
            });
        });
        $(document).on('click','.install-update',function (e) {
            e.preventDefault();
            if(confirm('Установить обновление.')){
                showLader();
                $.post('/cms/update-center/install-updates/',{
                    action: "install_selected_updates",
                    codes:  $(this).data('code')
                },function (data) {
                    if(data.success){
                        window.__Toast.fire({
                            icon: 'success',
                            title: data.message
                        });
                    }
                    removeLoader();
                });
            }
        });
    });
</script>