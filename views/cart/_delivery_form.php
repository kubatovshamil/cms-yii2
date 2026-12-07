<?php
use yii\widgets\ActiveForm;
use app\widgets\Cart;
$cart = new Cart();
?>
<div class="ordering-title">Оформление заказа</div>
<? $form = ActiveForm::begin(['action'=>'/cart/ordering/','method'=>'post',"id"=>"ordering-form"]) ?>
    <fieldset class="form-fieldset">
        <legend>Доставка и оплата</legend>
        <div class="row">
            <div class="col-md-12">
                <div id="city-form-group" class="form-group">
                    <label>Город <span class="color-red">*</span></label>
                    <input id="cart-form-city" type="text" name="city" class="form-control city-input" value="<?=$cart->getCartParam('city') ? $cart->getCartParam('city') : ''?>" autocomplete="off" data-required>
                    <input id="cart-fast-city" type="hidden" name="fast_city" value="<?=$cart->getCartParam('city')?>">
                </div>
            </div>
        </div>
        <div id="form-delivery-block"></div>
        <div id="delivery-address-row" class="row hidden">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Адрес <span class="color-red">*</span></label>
                    <input id="cart-form-address" type="text" name="address" class="form-control" autocomplete="off">
                    <input id="cart-fast-address" type="hidden" name="fast_address">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <label>Комментарий к заказу</label>
                <textarea class="form-control" name="comment"></textarea>
            </div>
        </div>
        <div class="row mt-30">
            <div class="col-md-6">
                <div id="cart-form-amount"><?= $cart->getCartAmount(true) ?></div>
                <div id="cart-form-delivery-cost">Доставка:  <span>0</span> <div class="currency">руб.</div></div>
                <div id="cart-form-itog">Итого к оплате: <span></span> <div class="currency">руб.</div></div>
            </div>
            <div class="col-md-6">
                <input type="hidden" name="step" value="1">
                <input id="cart-form-country" type="hidden" name="country" value="<?=$cart->getCartParam('country')?>" data-required>
                <input id="cart-form-address-detail" type="hidden" name="address_detail">
                <input id="cart-form-delivery" type="hidden" name="delivery" data-required>
                <input id="cart-form-delivery_prime" type="hidden" name="delivery_prime">
                <input id="cart-form-payment" type="hidden" name="payment" data-required>
                <input id="cart-form-delivery_cost" type="hidden" name="delivery_cost" data-required>
                <input id="cart-form-id-delivery-price" type="hidden" name="id_delivery_price">
                <textarea id="cart-form-adressamoviv" name="adressamoviv" style="display: none;"></textarea>
                <button type="submit" class="btn btn-danger btn-cart-delivery-step-submit btn-lg pull-right js-btn-cartStep">Заказать</button>
            </div>
        </div>
    </fieldset>
<? ActiveForm::end() ?>
<?
$this->registerCssFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/css/intlTelInput.css");
$this->registerCssFile("https://cdn.jsdelivr.net/npm/suggestions-jquery@20.3.0/dist/css/suggestions.min.css");
$this->registerJsFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/js/intlTelInput.js",['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile("https://cdn.jsdelivr.net/npm/suggestions-jquery@20.3.0/dist/js/jquery.suggestions.min.js",['depends' => [yii\web\JqueryAsset::class]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/delivery.js",['depends' => [yii\web\JqueryAsset::class]]);
?>
