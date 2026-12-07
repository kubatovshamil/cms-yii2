<?php
/**
 * @var $this yii\web\View
 */
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
$this->title = 'Индексирование сайта';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title"> <code><?= Yii::getAlias('@app/web/robots.txt') ?></code></h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div id="" class="card-body">
        <?php $form = ActiveForm::begin(['method'=>'post','action'=>['index']]) ?>
        <div class="form-group">
            <label>robots.txt</label>
            <textarea name="file_content" id="edit-robots-text" class="form-control"><?= file_get_contents(Yii::getAlias('@app/web/robots.txt')) ?></textarea>
        </div>
        <div class="form-group">
            <input type="hidden" name="action" value="save_custom_robots">
            <button class="btn btn-primary">Сохранить</button>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
    <!-- /.card-body -->
</div>
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title"> <code><?= Yii::getAlias('@app/web/sitemap.xml') ?></code></h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div id="" class="card-body">
        <?php $form = ActiveForm::begin(['method'=>'post','action'=>['index']]) ?>
        <div class="form-group">
            <label>sitemap.xml</label>
            <textarea name="file_content" id="edit-sitemap-text" class="form-control"><?= file_get_contents(Yii::getAlias('@app/web/sitemap.xml')) ?></textarea>
        </div>
        <div class="form-group">
            <input type="hidden" name="action" value="save_custom_sitemap">
            <button class="btn btn-primary">Сохранить</button>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
    <!-- /.card-body -->
</div>
<?
$this->registerCssFile('/plugins/codemirror/lib/codemirror.css');
$this->registerCssFile('/plugins/codemirror/theme/darcula.css');
$this->registerJsFile('/plugins/codemirror/lib/codemirror.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var editor_robots = CodeMirror.fromTextArea(document.getElementById('edit-robots-text'), {
            lineNumbers: true
        });
        editor_robots.setOption("theme", 'darcula');
        var editor_sitemap = CodeMirror.fromTextArea(document.getElementById('edit-sitemap-text'), {
            lineNumbers: true
        });
        editor_sitemap.setOption("theme", 'darcula');
    });
</script>