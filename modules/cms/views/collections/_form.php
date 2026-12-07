<?php
/**
 *  @var $model app\models\Collections;
 */
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use app\models\Collections;
?>
<?php
    if(!empty($message)){
?>
        <div id="create-modal-alert" class="alert-block">
            <div class="alert alert-success alert-dismissible"><?= $message ?></div>
        </div>
<?php
    }
?>
<?php $form = ActiveForm::begin(['id'=>($model->isNewRecord ? 'create' : 'update').'-collection-form']) ?>
    <?= $form->field($model,'caption')->input('text',['class'=>'form-control transliterate-input','data-to'=>'#ident_input']); ?>
    <?= $form->field($model,'ident')->input('text',['readonly'=>true,'id'=>'ident_input']); ?>
    <?= $form->field($model,'id_parent')->dropDownList(['0'=>'Выбрать из списка'] + Collections::getListCollections(),[
            'class' => 'form_control selectpicker',
            'data-width' => '100%',
            'data-live-search' => 'true'
        ]);
    ?>
    <? if(!$model->isNewRecord){ ?>
        <?= Html::hiddenInput('id_collection',$model->id_collection) ?>
    <? } ?>
    <div class="form-group">
        <?= Html::submitButton(($model->isNewRecord ? 'Создать' : 'Обновить').'  <i class="fa fa-spinner fa-pulse"></i>',['class'=>'btn btn-success float-right']) ?>
    </div>
<?php ActiveForm::end(); ?>
<script>
    $("#create-modal-alert").fadeOut(3000);
</script>
