<?php
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
?>
<style>
    .login-page{
        height: 70vh;
    }
</style>
<div class="login-box">
    <div class="login-logo">
        <a href="/cms/"><b>CMS</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Вход в CMS</p>
            <? $form = ActiveForm::begin() ?>
            <?= $form->field($model, 'username')->textInput(['maxlength' => true])->label() ?>
            <?= $form->field($model, 'password')->passwordInput() ?>
            <div class="row">
                <div class="col-8">
                    <div class="icheck-primary">
                        <?= $form->field($model, 'remember')->checkbox(['id'=>'remember'])->label() ?>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-4">
                    <button type="submit" class="btn btn-primary btn-block">Войти</button>
                </div>
                <!-- /.col -->
            </div>
            <? ActiveForm::end() ?>
        </div>
        <!-- /.login-card-body -->
    </div>
</div>