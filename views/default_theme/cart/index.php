<?php
/**
 * @var $delete boolean
 * @var $cart_products array
 */
use yii\widgets\ActiveForm;
use app\widgets\Cart;
use app\components\Cart as CartHold;
$cart_widget = new Cart();
$cart_hold = new CartHold();
?>
<?php if(!Yii::$app->request->isAjax){ ?>
<div class="subjectforreplace_container subjectforreplace_card_page">
    <div class="subjectforreplace_wrapper">
        <h1>Оформление заказа</h1>
        <div class="subjectforreplace_row">
            <div class="bmw-col-6">
                <?php if(!empty($cart_products['products'])){ ?>
                    <?php foreach ($cart_products['products'] as $product_index => $product){ ?>
                        <?php echo $this->render('_product_thumb.php',[
                            'product'=>$product,
                            'product_index' => $product_index,
                            'types' => $types,
                            'sizes' => $sizes,
                            'delete' => $delete
                        ]); ?>
                    <?php } ?>
                <?php } ?>
                <!--<div class="subjectforreplace_promo"><input type="text" placeholder="Промокод"><input type="submit" value="Применить"></div>-->
            </div>
            <div class="bmw-col-6">
                <div id="cart-page-info-block" class="subjectforreplace_text_cart">
                    <?= $cart_widget->getCartInfoBlock(); ?>
                </div>
                <div class="subjectforreplace_contact_forma">
                    <?php $form = ActiveForm::begin(['action'=>'/cart/next/','method'=>'post',"id"=>"ordering-form"]) ?>
                        <div class="subjectforreplace_input_row">
                            <div class="subjectforreplace_text">телефон <span>*</span></div>
                            <input id="cart-form-phone" type="text" name="phone" class="form-control tel-input" autocomplete="off" data-value="<?= $cart_hold->getCartParam('phone') ?>">
                        </div>
                        <div class="subjectforreplace_input_row">
                            <div class="subjectforreplace_text">Email</div>
                            <input id="cart-form-email" type="email" name="email" class="form-control" autocomplete="off" value="<?= $cart_hold->getCartParam('email') ?>">
                        </div>
                        <div class="subjectforreplace_input_row">
                            <div class="subjectforreplace_text">Имя</div>
                            <input id="cart-form-name" type="text" name="name" class="form-control" autocomplete="off" value="<?= $cart_hold->getCartParam('name') ?>">
                        </div>
                        <div class="subjectforreplace_checkbox">
                            <input id="check1" type="checkbox" name="check" value="check1" checked>
                            <label for="check1">
                                Заполняя форму вы соглашаетесь с обработкой персональных данных согласно
                                <a class="js-text-show" data-url="/documents/polzovatelskoe-soglashenie/" href="/documents/polzovatelskoe-soglashenie/" target="_blank">пользовательского соглашения</a>
                            </label>
                        </div>
                        <input type="hidden" name="step" value="1">
                        <input id="cart-form-country" type="hidden" name="country" data-value="<?= $cart_hold->getCartParam('country') ?>" required>
                        <input type="submit" value="Далее">
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    $this->registerCssFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/css/intlTelInput.css");
    $this->registerJsFile(Yii::$app->request->BaseUrl."/libs/intl-tel-input/js/intlTelInput.js",['depends' => [yii\web\JqueryAsset::class]]);
    $this->registerJsFile(Yii::$app->request->BaseUrl."/libs/jquery.maskedinput/js/jquery.maskedinput.min.js",['depends' => [yii\web\JqueryAsset::class]]);
    $this->registerJsFile(Yii::$app->request->BaseUrl."/js/contact.js",['depends' => [yii\web\JqueryAsset::class]]);
?>
<?php } else { ?>
    <div id="cart_ajax_modal_content">
        <div class="subjectforreplace_row pad-15">
            <div class="bmw-col-12 pad-15">
                <div id="cart-page-info-block" class="subjectforreplace_text_cart">
                    <?= $cart_widget->getCartInfoBlock() ?>
                </div>
            </div>
        </div>
        <div class="subjectforreplace_row pad-15 pt-0">
            <div class="bmw-col-12">
                <div class="flex_between">
                    <a class="subjectforreplace_btn_2 btn btn-default continue-btn" data-dismiss="modal">Продолжить покупки</a>
                    <a href="/cart/" class="subjectforreplace_btn_1 btn btn-danger checkout-btn">Оформить заказ</a>
                </div>
            </div>
        </div>
        <div class="subjectforreplace_row subjectforreplace_card_page">
            <div class="bmw-col-12">
                <?php if(!empty($cart_products['products'])){ ?>
                    <?php foreach ($cart_products['products'] as $product_index => $product){ ?>
                        <?php echo $this->render('_product_thumb.php',[
                            'product'=>$product,
                            'product_index' => $product_index,
                            'types' => $types,
                            'sizes' => $sizes,
                            'delete' => $delete
                        ]); ?>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>