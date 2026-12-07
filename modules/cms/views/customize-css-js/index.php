<?php
/**
 * @var $this yii\web\View
 */
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
$this->title = 'CSS и JS';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title"> <code><?= Yii::getAlias('@app/web/css/custom.css') ?></code></h3>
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
                <label>custom.css</label>
                <textarea name="file_content" id="edit-css-text" class="form-control"><?= file_get_contents(Yii::getAlias('@app/web/css/custom.css')) ?></textarea>
            </div>
            <div class="form-group">
                <input type="hidden" name="action" value="save_custom_css">
                <button class="btn btn-primary">Сохранить</button>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
    <!-- /.card-body -->
</div>
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title"> <code><?= Yii::getAlias('@app/web/js/custom.js') ?></code></h3>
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
                <label>custom.js</label>
                <textarea name="file_content" id="edit-js-text" class="form-control"><?= file_get_contents(Yii::getAlias('@app/web/js/custom.js')) ?></textarea>
            </div>
            <div class="form-group">
                <input type="hidden" name="action" value="save_custom_js">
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
        var editor_css = CodeMirror.fromTextArea(document.getElementById('edit-css-text'), {
            lineNumbers: true,
            mode: 'css'
        });
        editor_css.setOption("theme", 'darcula');
        var editor_js = CodeMirror.fromTextArea(document.getElementById('edit-js-text'), {
            lineNumbers: true,
            mode: 'javascript'
        });
        editor_js.setOption("theme", 'darcula');
    });
</script>
