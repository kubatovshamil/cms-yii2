<?php
use yii\widgets\ActiveForm;
use app\widgets\Cart;
$cart = new Cart();
$theme = Yii::$app->params['theme'];
?>
<div class="subjectforreplace_container subjectforreplace_card_page">
    <div class="subjectforreplace_wrapper">
        <h1>Оформление заказа</h1>
        <div class="subjectforreplace_row">
            <div class="bmw-col-6">
                <div class="subjectforreplace_text_cart">
                    <?= $cart->getCartInfoBlock() ?>
                </div>
                <div id="user-contact-block" class="subjectforreplace_text_cart">
                    <?= $this->render('_user_contact_block'); ?>
                </div>
            </div>
            <div class="bmw-col-6 subjectforreplace_mobil_margin">
                <div class="subjectforreplace_contact_forma">
                    <h2>Доставка</h2>
                    <?php $form = ActiveForm::begin(['action'=>'/cart/ordering/','method'=>'post',"id"=>"delivery-form",'enableClientScript' => false]) ?>
                        <div class="subjectforreplace_input_row">
                            <div class="subjectforreplace_text">Город <span>*</span></div>
                            <input id="cart-form-city" type="text" name="city" class="form-control city-input" value="<?= $cart->getCartParam('city','г Москва') ?>" autocomplete="off" data-required>
                            <input id="cart-fast-city-hidden" type="hidden" name="fast_city" value="<?=$cart->getCartParam('city','Москва, г Москва')?>">
                        </div>
                        <!-- delivery-block-content -->
                        <div id="delivery-block-content"></div>
                        <!--/ delivery-block-content   -->
                        <div class="subjectforreplace_input_row">
                            <div class="subjectforreplace_text">Комментарий</div>
                            <textarea></textarea>
                        </div>
                        <div class="subjectforreplace_result_row">
                            <div class="subjectforreplace_item subjectforreplace_item_1">
                                <div id="form-order-products-sum" data-sum="<?= $cart->getAmount(false); ?>">Сумма заказа <span><?= $cart->getAmount(); ?> <i class="subjectforreplace_icon-rub"></i></span></div>
                                <div class="subjectforreplace_color">Скидка <span><?= $cart->getDiscount(); ?> <i class="subjectforreplace_icon-rub"></i></span></div>
                                <div id="cart-form-delivery-cost">Доставка <span>0</span><i class="subjectforreplace_icon-rub"></i></div>
                            </div>
                            <div id="cart-form-itog" class="subjectforreplace_item subjectforreplace_item_2">
                                Итого к оплате
                                <span><?= $cart->getAmount(); ?> <i class="subjectforreplace_icon-rub"></i></span>
                            </div>
                            <input type="submit" value="Оформить заказ">
                        </div>
                        <input type="hidden" name="step" value="1">
                        <input id="cart-form-country" type="hidden" name="country" value="<?=$cart->getCartParam('country','ru')?>" data-required>
                        <input id="cart-form-address-detail" type="hidden" name="address_detail" value='<?= json_encode([
                            "city" => $cart->getCartParam('city','Москва'),
                            "region" => $cart->getCartParam('region','Москва'),
                            "street" => "",
                            "house" => "",
                            "stroenie" => "",
                            "flat" => "",
                            "index" => ""
                        ]);?>'>
                        <input id="cart-form-delivery" type="hidden" name="delivery" data-required>
                        <input id="cart-form-delivery_prime" type="hidden" name="delivery_prime">
                        <input id="cart-form-payment" type="hidden" name="payment" data-required>
                        <input id="cart-form-delivery_cost" type="hidden" name="delivery_cost" data-required>
                        <input id="cart-form-id-delivery-price" type="hidden" name="id_delivery_price">
                        <textarea id="cart-form-adressamoviv" name="adressamoviv" style="display: none;"></textarea>
                    <? ActiveForm::end() ?>
                </div>
                <div class="subjectforreplace_payment_img">
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm1.png" alt=""></div>
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm2.png" alt=""></div>
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm3.png" alt=""></div>
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm4.png" alt=""></div>
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm5.png" alt=""></div>
                    <div class="subjectforreplace_item"><img src="/<?= $theme ?>/images/dest/pm6.png" alt=""></div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=1ef82639-e825-4916-9156-f1d517fd3b53&load=package.standard" type="text/javascript"></script>
<?
    $this->registerCssFile("https://cdn.jsdelivr.net/npm/suggestions-jquery@20.3.0/dist/css/suggestions.min.css");
    $this->registerJsFile("https://cdn.jsdelivr.net/npm/suggestions-jquery@20.3.0/dist/js/jquery.suggestions.min.js");
    $this->registerJsFile(Yii::$app->request->BaseUrl."/".$theme."/js/delivery.js");
?>