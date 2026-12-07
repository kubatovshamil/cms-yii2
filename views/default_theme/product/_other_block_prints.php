<?php
/**
 * @var $product
 * @var $print
 * @var $search_data
 */
use app\models\ProductSearch;
$searchData = new ProductSearch();
$recommend_products = $searchData->search([
    'ProductSearch' => $search_data
],10)->getModels();
if(!empty($recommend_products)){
    $theme = Yii::$app->params['theme'];
    ?>
    <div class="subjectforreplace_container">
        <div class="subjectforreplace_wrapper">
            <h2><?= $title ?></h2>
            <div class="subjectforreplace_car_5_items owl-carousel">
                <?php
                foreach ($recommend_products as $product){
                    $product = $manage_price->getProductPrice($product);
                    echo $this->render('@app/views/'.$theme.'/products/_product_thumb',[
                        'product'=> $product,
                        'cls' => 'subjectforreplace_wrap',
                        'no_discount' => true,
                        'custom' => true
                    ]);
                }
                ?>
            </div>
        </div>
    </div>
<?php } ?>