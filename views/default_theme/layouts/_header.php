<?php
/**
 * @var $theme
 * @var $types_menu app\widgets\TypesMenu
 */
use app\components\StrHelper;
use app\widgets\Cart;
use app\components\PrintBarApi;
$request_url = Yii::$app->request->url;
$cart_widget = new Cart();
$api = new PrintBarApi();
?>
<header class="subjectforreplace_header">
    <div class="subjectforreplace_container">
        <div class="subjectforreplace_wrapper">
            <a href="#" class="subjectforreplace_ntn_menu">
                <span></span>
                <span></span>
                <span></span>
            </a>
            <a href="/" class="subjectforreplace_logo" title="<?= $api->getConfig('site_name') ?>">
                <? if($api->getConfig('site_logo')){ ?>
                    <img src="/img/<?= $api->getConfig('site_logo') ?>" alt="">
                <? }else{?>
                    <?= $api->getConfig('site_name') ?>
                <? } ?>
            </a>
            <div class="subjectforreplace_nav">
                <ul>
                    <li class="subjectforreplace_sub" style="z-index:99;">
                        <a href="#">Каталог</a>
                        <span class="subjectforreplace_sub_wrap">
                            <?= $types_menu->menu ?>
                        </span>
                    </li>
                    <li class="<?= StrHelper::str_pos_arr($request_url,['/products-men/']) ? 'subjectforreplace_active' : '' ?>">
                        <a href="/products-men/">Мужские</a>
                    </li>
                    <li class="<?= StrHelper::str_pos_arr($request_url,['/products-woman/']) ? 'subjectforreplace_active' : '' ?>">
                        <a href="/products-woman/">Женские</a>
                    </li>
                    <li class="<?= StrHelper::str_pos_arr($request_url,['/products-children/','/products-boy/','/products-girl/']) ? 'subjectforreplace_active' : '' ?>">
                        <a href="/products-children/">Детские</a>
                    </li>
                </ul>
            </div>
            <a id="cart-block-widget" href="/cart/" class="subjectforreplace_basket subjectforreplace_icon-basket">Корзина <span class="subjectforreplace_inside" style="<?= $cart_widget->getNumberGoods() > 0 ? 'display:inline-block;' : 'display:none;' ?>"><?= $cart_widget->getNumberGoods() ?></span></a>
        </div>
    </div>
</header>