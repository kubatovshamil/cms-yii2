<?php
/**
 * @var $this yii\web\View
 * @var $model app\models\StaticPages
 * @var $form yii\widgets\ActiveForm
 */
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
?>
<div class="static-pages-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'url')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'h1')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'keywords')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
    <div id="meta-tags-container" class="form-group">
        <div class="row">
            <div class="col-md-12">
                <label>Мета теги</label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <input id="meta_name_inp" name="meta_name" class="form-control" placeholder="Название мета тега">
            </div>
            <div class="col-md-7">
                <input id="meta_content_inp" name="meta_content" class="form-control" placeholder="Контент мета тега">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-primary js-btn-add-page-meta">Добавить мета тег</button>
            </div>
        </div>
        <? if($model->meta){ ?>
            <? $meta_tags = unserialize($model->meta) ?>
            <? if(!empty($meta_tags) && is_array($meta_tags)){ ?>
                <? foreach ($meta_tags as $key => $tag){ ?>
                    <div class="row meta_row" style="margin-top: 15px;">
                        <div class="col-md-3">
                            <input name="StaticPages[meta][<?=$key?>][name]" value="<?=$tag['name']?>" class="form-control" placeholder="Название мета тега">
                        </div>
                        <div class="col-md-7">
                            <input name="StaticPages[meta][<?=$key?>][content]" value="<?=$tag['content']?>" class="form-control" placeholder="Контент мета тега">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger js-btn-delete-page-meta">Удалить мета тег</button>
                        </div>
                    </div>
                <? } ?>
            <? } ?>
        <? } ?>
    </div>
    <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'public')->checkbox() ?>
    <?// $form->field($model, 'created_at')->textInput() ?>
    <?// $form->field($model, 'updated_at')->textInput() ?>
    <?// $form->field($model, 'deleted_at')->textInput() ?>
    <?// $form->field($model, 'is_deleted')->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Сохранить'), ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
<?php
$this->registerCssFile("/plugins/summernote/summernote-bs4.min.css");
$this->registerJsFile("/plugins/summernote/summernote-bs4.min.js",[
    'depends' => [
        \yii\web\JqueryAsset::className()
    ]
]);
?>
<style>
    .form-control.error{border-color: red;}
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('textarea[name="StaticPages[content]"]').summernote();
        var meta_index = $('#meta-tags-container').find('.meta_row').length;
        $('.js-btn-add-page-meta').on('click',function (e) {
            e.preventDefault();
            var meta_name_inp = $('#meta_name_inp');
            var meta_content_inp = $('#meta_content_inp');
            meta_name_inp.removeClass('error');
            meta_content_inp.removeClass('error');
            if(meta_name_inp.val() && meta_content_inp.val()){
                var html = '<div class="row meta_row" style="margin-top: 15px;">\n' +
                    '   <div class="col-md-3">\n' +
                    '        <input name="StaticPages[meta]['+meta_index+'][name]" value="'+meta_name_inp.val()+'" class="form-control" placeholder="Название мета тега">\n' +
                    '   </div>\n' +
                    '   <div class="col-md-7">\n' +
                    '        <input name="StaticPages[meta]['+meta_index+'][content]" value="'+meta_content_inp.val()+'" class="form-control" placeholder="Контент мета тега">\n' +
                    '   </div>\n' +
                    '   <div class="col-md-2">\n' +
                    '       <button type="button" class="btn btn-danger js-btn-delete-page-meta">Удалить мета тег</button>\n' +
                    '   </div>\n' +
                    '</div>';
                $('#meta-tags-container').append(html);
                meta_name_inp.val('');
                meta_content_inp.val('');
                meta_index++;
            }else {
                if(!meta_name_inp.val()){
                    meta_name_inp.addClass('error');
                }
                if(!meta_content_inp.val()){
                    meta_content_inp.addClass('error');
                }
            }
        });
        $(document).on('click','.js-btn-delete-page-meta',function (e) {
            e.preventDefault();
            if(confirm('Удалить.')){
                $(this).closest('.row').remove();
            }
        });
    });
</script>
