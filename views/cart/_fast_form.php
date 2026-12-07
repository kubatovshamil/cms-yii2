<?php
/**
 * @var $this
 * @var $product
 * @var $print
 * @var $type
 * @var $sex
 * @var $id_size
 * @var $dop
 * @var $HD
 * @var $dop_color
 * @var $komplect_data
 * @var $komplect
 * @var $cup_min_image
 * @var $komplect_size
 */
use yii\widgets\ActiveForm;
use app\components\Cart;
$cart = new Cart();
$form = ActiveForm::begin(['action'=>'/cart/next/','method'=>'post',"id"=>"ordering-form"]) ?>
<div class="row">
    <div class="col-md-12">
        <div class="ordering-title">Оформление заказа</div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Мобильный телефон <span class="color-red">*</span></label>
            <input id="cart-form-phone" type="tel" name="phone" class="form-control tel-input" autocomplete="off" data-value="<?= $cart->getCartParam('phone') ?>">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Эл. почта</label>
            <input id="cart-form-email" type="email" name="email" class="form-control" autocomplete="off" value="<?= $cart->getCartParam('email') ?>">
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
    <div class="col-md-12">
        <input type="hidden" name="step" value="1">
        <input id="cart-form-country" type="hidden" name="country" data-value="<?= $cart->getCartParam('country') ?>" required>
        <button type="submit" class="btn btn-danger btn-lg pull-right js-btn-cartStep">Оформить заказ <i class="fa fa-arrow-right ml-7 mr-0" aria-hidden="true"></i></button>
    </div>
</div>
<? if($product){ ?>
    <?
    $sex_ident = !empty($sex) ? $sex : 'men';
    $title = $type->scaption.' '.$print->caption;
    $id_size = $id_size ? $id_size : 5;
    if($product->id_type == 26){
        $id_size = 0;
    }
    ?>
    <input type="hidden" name="product[dop]" value='<?= $dop?>'>
    <input type="hidden" name="product[HD]" value='<?= $HD?>'>
    <input type="hidden" name="product[dop_color]" value='<?=!empty($dop_color) ? json_encode($dop_color) : ''?>'>
    <input type="hidden" name="product[komplect_data]" value='<?= !empty($komplect_data) ? json_encode($komplect_data) : ''?>'>
    <input type="hidden" name="product[komplect]" value='<?=$komplect?>'>
    <input type="hidden" name="product[cup_min_image]" value='<?=!empty($cup_min_image) ? $cup_min_image : ''?>'>
    <input type="hidden" name="product[id_product]" value="<?=$product->id_product?>">
    <input type="hidden" name="product[id_product_pb]" value="<?=$product->id_product_pb?>">
    <input type="hidden" name="product[id_sex]" value="<?=$product->id_sex?>">
    <? if(!$komplect){ ?>
        <input type="hidden" name="product[id_size]" value="<?=$id_size?>">
    <? }else{?>
        <? if(!empty($komplect_size)){?>
            <?  $k_size = !is_array($komplect_size) ? json_decode($komplect_size,true) : $komplect_size; ?>
            <? foreach ($k_size as $k => $v){?>
                <input type="hidden" name="product[id_size][<?=$k?>]" value="<?=$v?>">
            <? } ?>
        <?} ?>
    <? } ?>
    <input type="hidden" name="product[sex_ident]" value="<?=$sex_ident?>">
    <input type="hidden" name="product[child]" value="<??>">
    <input type="hidden" name="product[price]" value="<?=$product->price?>">
    <input type="hidden" name="product[old_price]" value="<?=$product->old_price?>">
    <input type="hidden" name="product[count]" value="1">
    <input type="hidden" name="product[title]" value="<?=$title?>">
    <input type="hidden" name="product[art]" value="<?=$product->art?>">
    <input type="hidden" name="product[m_photo]" value="<?=$product->m_photo?>">
    <input type="hidden" name="product[id_type]" value="<?=$product->id_type?>">
<? } ?>
<? ActiveForm::end(); ?>