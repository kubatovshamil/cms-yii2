<?php
/**
 *  @var $this yii\web\View
 */
use yii\bootstrap4\ActiveForm;
use app\components\PrintBarApi;
$api = new PrintBarApi();
$this->title = 'Главная';
?>
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Настройки API</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <?php $form = ActiveForm::begin(['action'=>['index'],'method'=>'post','options'=>['enctype' => 'multipart/form-data']]) ?>
                    <div class="form-group">
                        <label>SHOP ID</label>
                        <input class="form-control" name="shop_id" value="<?= $api->getConfig('shop_id') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>API KEY</label>
                        <input class="form-control" name="api_key" value="<?= $api->getConfig('api_key') ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="action" value="api_params">
                        <button class="btn btn-success">Сохранить настройки</button>
                    </div>
                <?php ActiveForm::end() ?>
            </div>
        </div>
    </div>
    <!-- .card-body -->
</div>
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Настройки Сайта</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <?php $form = ActiveForm::begin(['action'=>['index'],'method'=>'post','options'=>['enctype' => 'multipart/form-data']]) ?>
                <div class="form-group">
                    <label>Шаблон сайта</label>
                    <?php $theme = $api->getConfig('theme','default_theme'); ?>
                    <select class="form-control selectpicker" name="theme" title="Выбрать шаблон" data-live-search="true">
                        <option value="default_theme" <?=  $theme == 'default_theme' ? 'selected' : '' ?>>Шаблон по умолчанию</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>CSS префикс</label>
                    <input class="form-control" name="css_prefix" value="<?= $api->getConfig('css_prefix','def_tmp') ?>" required>
                </div>
                <div class="form-group">
                    <label>Название сайта</label>
                    <input class="form-control" name="site_name" value="<?= $api->getConfig('site_name') ?>" required>
                </div>
                <div class="form-group">
                    <label>Логотип</label>
                    <br>
                    <input class="" type="file" name="site_logo" accept="image/*">
                </div>
                <div class="form-group">
                    <?php if($api->getConfig('site_logo')){ ?>
                        <div class="site_logo_wrap">
                            <img src="/img/<?= $api->getConfig('site_logo'); ?>">
                            <a class="delete_site_logo btn btn-danger btn-xs" href="javascript://">удалить</a>
                        </div>
                    <?php } ?>
                </div>
                <div class="form-group">
                    <label>О нас</label>
                    <textarea id="site_about_textarea" class="form-control" name="site_about"><?= $api->getConfig('site_about'); ?></textarea>
                </div>
                <div class="form-group">
                    <input type="hidden" name="action" value="site_params">
                    <button class="btn btn-success">Сохранить настройки</button>
                </div>
                <?php ActiveForm::end() ?>
            </div>
        </div>
    </div>
    <!-- .card-body -->
</div>
<?php
$this->registerCssFile("/plugins/summernote/summernote-bs4.min.css");
$this->registerJsFile("/plugins/summernote/summernote-bs4.min.js",[
    'depends' => [
        \yii\web\JqueryAsset::className()
    ]
]);
?>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded',function() {
        $('#site_about_textarea').summernote();
        $('.delete_site_logo').on('click',function (e) {
            e.preventDefault();
            if(confirm('Удалить елемент.')){
                $.post('/cms/default/index/',{
                    action: 'delete_site_icon'
                },function (data) {
                    if(data.success){
                        window.location.reload();
                    }else{
                        alert('Ошибка. Попробуйте действие снова.');
                    }
                });
            }
        });
    });
</script>
