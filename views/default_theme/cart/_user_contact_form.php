<?php
/**
 * @var $this
 */
use yii\widgets\ActiveForm;
use app\components\Cart;
$cart = new Cart();
$form = ActiveForm::begin(['action'=>'/cart/save-user-contact/','method'=>'post',"id"=>"user-contact-form",'enableClientScript' => false]) ?>
    <div class="subjectforreplace_input_row">
        <div class="ordering-title">Контактные данные</div>
    </div>
    <div class="subjectforreplace_input_row mb-15">
        <label>Мобильный телефон <span class="color-red">*</span></label>
        <input id="cart-form-phone" type="text" name="phone" class="form-control tel-input" autocomplete="off" data-value="<?= $cart->getCartParam('phone') ?>">
    </div>
    <div class="subjectforreplace_input_row mb-15">
        <label>Эл. почта</label>
        <input id="cart-form-email" type="email" name="email" class="form-control" autocomplete="off" value="<?= $cart->getCartParam('email') ?>">
    </div>
    <div class="subjectforreplace_input_row mb-15">
        <div class="subjectforreplace_text">Имя</div>
        <input id="cart-form-name" type="text" name="name" class="form-control" autocomplete="off" value="<?= $cart->getCartParam('name') ?>">
    </div>
    <div class="subjectforreplace_input_row">
        <input id="cart-form-country" type="hidden" name="country" data-value="<?= $cart->getCartParam('country') ?>" required>
        <input type="submit" value="Сохранить">
    </div>
<? ActiveForm::end(); ?>