<?php
/**
 * @var $this \yii\web\View
 * @var $types \app\models\Types
 */
use app\components\StrHelper;
use app\widgets\Cart;
use app\components\PrintBarApi;
$api = new PrintBarApi();
$request_url = Yii::$app->request->url;
$active_type_ident = Yii::$app->request->getQueryParam('type','');
?>
<nav class="navbar navbar-default site-nav navbar-fixed-top">
    <div class="container">
        <!-- Название сайта -->
        <div class="navbar-header">
            <a class="navbar-brand" href="/"><?= $api->getConfig('site_name') ?></a>
        </div>
        <!-- Название сайта -->
        <!-- Навигация по сайту -->
        <ul class="nav navbar-nav">
            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="#">Каталог <span class="caret"></span></a>
                <ul class="dropdown-menu types-menu">
                    <?php if($types){ ?>
                        <?php foreach ($types as $type){ ?>
                            <li class="<?= $type->ident == $active_type_ident ? 'active' : '' ?>">
                                <a href="/products/collection/<?=$type->ident?>/"><?= $type->caption ?></a>
                            </li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </li>
            <li class="<?= StrHelper::str_pos_arr($request_url,['/products-men/']) ? 'active' : '' ?>">
                <a href="/products-men/">Мужские</a>
            </li>
            <li class="<?= StrHelper::str_pos_arr($request_url,['/products-woman/']) ? 'active' : '' ?>">
                <a href="/products-woman/">Женские</a>
            </li>
            <li class="<?= StrHelper::str_pos_arr($request_url,['/products-children/','/products-boy/','/products-girl/']) ? 'active' : '' ?>">
                <a href="/products-children/">Детские</a>
            </li>
        </ul>
        <!--/ Навигация по сайту -->
        <!-- Корзина -->
        <div id="cart-block-widget" class="pull-right cart-block-wrap"><?= (new Cart())->init() ?></div>
        <!--/ Корзина -->
    </div>
</nav>
