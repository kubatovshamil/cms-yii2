<?php
/**
 * @var $delete boolean
 * @var $cart_products array
 */
?>
<?php if(!empty($cart_products['products'])){ ?>
    <div class="row">
        <? if(!Yii::$app->request->isAjax){ ?>
            <div id="cart-form-content" class="col-md-8">
                <?= $this->render($form); ?>
            </div>
        <? } ?>
        <div class="<?=!Yii::$app->request->isAjax ? 'col-md-4' : 'col-md-12'?>">
            <? if(Yii::$app->request->isAjax){?>
                <div id="cart-modal-info-block"></div>
                <div id="cart-modal-btn">
                    <button class="btn btn-default continue-btn" data-dismiss="modal">Продолжить покупки</button>
                    <a href="/cart/" class="btn btn-danger checkout-btn"><i class="fa fa-shopping-basket"></i> Оформить заказ</a>
                </div>
            <? }else{ ?>
                <div id="cart-amount" class="cart-amount-block">
                    <span>Ваш заказ</span> <span><div><?= number_format($cart_products['amount'],0,' ',' ') ?></div> руб.</span>
                </div>
            <? } ?>
            <ul class="cart-list">
                <? foreach ($cart_products['products'] as $product_index => $product){ ?>
                    <? echo $this->render('_product_thumb',[
                        'product'=>$product,
                        'product_index' => $product_index,
                        'types' => $types,
                        'sizes' => $sizes,
                        'delete' => $delete
                    ]); ?>
                <? } ?>
            </ul>
        </div>
    </div>
<? }else{ ?>
    <div class="row">
        <div class="col-md-12"><h3>Ваша корзина пуста.</h3></div>
    </div>
<? } ?>