<?php
use app\widgets\Cart;
use app\components\Helper;
$cart = new Cart();
?>
<div class="subjectforreplace_text_cart_row">
    <h2>Ваши данные</h2>
</div>
<div class="subjectforreplace_text_cart_row">
    <p>Телефон <span><?= $cart->getCartParam('phone') ? Helper::phone_format($cart->getCartParam('phone')) : '' ?></span></p>
</div>
<div class="subjectforreplace_text_cart_row">
    <p>Email <span><?= $cart->getCartParam('email') ?></span></p>
</div>
<div class="subjectforreplace_text_cart_row">
    <p>Имя <span><?= $cart->getCartParam('name') ?></span></p>
</div>
<a id="change-user-info" href="#" class="subjectforreplace_btn_2">Изменить</a>