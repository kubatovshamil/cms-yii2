<?php
/**
 * @var $this \yii\web\View
 * @var $products
 * @var $pages
 */
use yii\widgets\LinkPager;
use app\components\ManagePrice;
$manage_price = new ManagePrice();
$theme = Yii::$app->params['theme'];
?>
<?php echo $this->render('@app/views/'.$theme.'/layouts/_top_block');?>
<div class="subjectforreplace_container">
    <div class="subjectforreplace_wrapper">
        <?php echo $this->render('_catalog_about') ?>
        <?php echo $this->render('_catalog_filter'); ?>
        <div class="subjectforreplace_catalog subjectforreplace_tema_3x3">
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
        <?php echo LinkPager::widget([
            'pagination' => $pages,
            'prevPageCssClass' => 'subjectforreplace_prev',
            'nextPageCssClass' => 'subjectforreplace_next',
            'activePageCssClass' => 'subjectforreplace_active',
            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => ''],
            'options'=>['class'=>'subjectforreplace_pagination']
        ]);?>
    </div>
</div>
<?php echo $this->render('@app/views/'.$theme.'/layouts/_advantages'); ?>
<?php echo $this->render('@app/views/'.$theme.'/layouts/_about'); ?>
