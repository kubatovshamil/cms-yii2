<?php
use yii\widgets\ActiveForm;
use app\widgets\Cart;
use app\components\Cart as CartHold;
$cart = new CartHold();
?>
<div class="ordering-title">Оформление заказа</div>
<? $form = ActiveForm::begin(['action'=>'/cart/next/','method'=>'post',"id"=>"ordering-form"]) ?>
    <fieldset class="form-fieldset">
        <legend>Контактная информация</legend>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Мобильный телефон <span class="color-red">*</span></label>
                    <input id="cart-form-phone" type="tel" name="phone" class="form-control tel-input" autocomplete="off" data-value="<?= $cart->getCartParam('phone') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Эл. почта</label>
                    <input id="cart-form-email" type="email" name="email" class="form-control" autocomplete="off" value="<?= $cart->getCartParam('email') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Ваше имя</label>
                    <input id="cart-form-name" type="text" name="name" class="form-control" autocomplete="off" value="<?= $cart->getCartParam('name') ?>">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="fbasket_agree">
                    <input type="checkbox" name="spam" checked="checked">
                    Заполняя форму вы соглашаетесь с обработкой персональных данных согласно
                    <a class="js-text-show" data-url="https://printbar.ru/documents/polzovatelskoe-soglashenie/" href="//printbar.ru/documents/polzovatelskoe-soglashenie/" target="_blank" href="#">пользовательского соглашения</a>
                </div>
            </div>
        </div>
        <div class="row mt-30">
            <div class="col-md-6">
                <div id="cart-form-amount" class="contact-form-amount"><?= (new Cart())->getCartAmount(true) ?></div>
            </div>
            <div class="col-md-6">
                <input type="hidden" name="step" value="1">
                <input id="cart-form-country" type="hidden" name="country" data-value="<?= $cart->getCartParam('country') ?>" required>
                <button type="submit" class="btn btn-danger btn-lg pull-right js-btn-cartStep">Далее <i class="fa fa-arrow-right ml-7 mr-0" aria-hidden="true"></i></button>
            </div>
        </div>
    </fieldset>
<? ActiveForm::end() ?>
<?
$this->registerCssFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/css/intlTelInput.css");
$this->registerJsFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/js/intlTelInput.js",['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/libs/jquery.maskedinput/js/jquery.maskedinput.min.js",['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/contact.js",['depends' => [yii\web\JqueryAsset::class]]);
?>
