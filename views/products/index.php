<?php
/**
 * @var $this \yii\web\View
 * @var $products
 * @var $pages
 */
use yii\widgets\LinkPager;
use app\components\ManagePrice;
$manage_price = new ManagePrice();
?>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <?php
                if(!empty($products)){
                    foreach ($products as $product){
                        $product = $manage_price->getProductPrice($product);
                        echo $this->render('_product_thumb',[
                            'product'=> $product
                        ]);
                    }
                }
            ?>
        </div>
    </div>
    <div class="col-md-12">
        <?php echo LinkPager::widget([
            'pagination' => $pages,
        ]);?>
    </div>
</div>
<? echo $this->render('@app/views/cart/_one_click_modal') ?>
