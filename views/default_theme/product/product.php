<?php
/**
 * @var $product app\models\PrintProducts
 * @var $print app\models\Prints;
 * @var $collection app\models\Collections;
 * @var $types app\models\Types
 * @var $sizes app\models\Sizes
 * @var $sex
 */
use app\components\ThumbHelper;
use app\components\PrintBarApi;
use app\components\ManagePrice;
use app\models\ProductSearch;
use yii\widgets\ActiveForm;
use app\models\Characteristics;
use app\models\CharacteristicsType;
use yii\helpers\ArrayHelper;
use yii\widgets\Breadcrumbs;
global $komplect_data;
$default_size = '5';//M
$print_type = ThumbHelper::getType($types,$product->id_type);
$print_sex = ThumbHelper::getSex($sex ? $sex : $product->id_sex);
$collection_link = ThumbHelper::getCollectionBreadcrumbs($collection,$print_type,$product->id_sex);
$this->title = $product->title ?  $product->title : $print_type['scaption'].' '.$print->caption;
$this->params['breadcrumbs'][] = ThumbHelper::getSexBreadcrumbs($print_type,$sex);
//$this->params['breadcrumbs'][] = $collection_link;
$this->params['breadcrumbs'][] = $product->h1 ? $product->h1 : $this->title;
$api = new PrintBarApi();
$premium_data = $api->request('getPremiumData')->get();
$komplect_data = false;
$sizes_arr = [];
if($sizes){
    foreach ($sizes as $s){
        $sizes_arr[$s['id_size']] = $s;
    }
}
if($product->keywords){
    $this->registerMetaTag(['name'=>'keywords','content'=>$product->keywords],'keywords');
}
if($product->description){
    $this->registerMetaTag(['name'=>'description','content'=>$product->description],'description');
}
$images_data = [];
$group_images_data = [];
$colors_block_arr = [];
$first_color_data = false;
$is_colors_arr = false;
$is_images_data = false;
$is_group_images_data = false;
$main_image_color = false;
$main_min_image_color = false;
if($product->id_type == 26){
    $images_data = $api->request('getProductImagesData',['id_product'=>$product->id_product_pb])->get();
    if(!empty($images_data)){
        ArrayHelper::multisort($images_data,'sort',SORT_DESC);
        $group_images_data = ArrayHelper::map($images_data,'id_photo','photo','color_name');
        foreach ($images_data as $key => $img_data){
            $images_data[$key]['link_big_photo'] = ThumbHelper::thumb(['image'=>$img_data['photo'],'size'=>'580x0']);
            $images_data[$key]['link_min_photo'] = ThumbHelper::thumb(['image'=>$img_data['photo'],'size'=>'80x0']);
        }
    }
    if (!empty($product->colors_ar)) {
        $colors_arr = explode('|||', $product->colors_ar);
        if (is_array($colors_arr)) {
            foreach ($colors_arr as $color_data) {
                $color_data = explode(';', $color_data);
                $colors_block_arr[] = [
                    'color' => $color_data[1],
                    'color_name' => $color_data[0],
                    'color_type' => $color_data[2]
                ];
            }
        }
    }
    $is_colors_arr = count($colors_block_arr) ? true : false;
    $is_images_data = count($images_data) ? true : false;
    $is_group_images_data = count($group_images_data) ? true : false;
    $first_color_data = $is_colors_arr ? $colors_block_arr[0] : false;
}
$manage_price = new ManagePrice();
$product = $manage_price->getProductPrice($product);
$theme = Yii::$app->params['theme'];
?>
<div class="subjectforreplace_container">
    <div class="subjectforreplace_wrapper subjectforreplace_product_wrapper">
        <div class="subjectforreplace_row">
            <div class="bmw-col-6 subjectforreplace_left_box">
                <div class="subjectforreplace_row_top">
                    <div class="subjectforreplace_nav_box">
                        <a href="<?= Yii::$app->request->getReferrer() ? Yii::$app->request->getReferrer() : '/'; ?>" class="subjectforreplace_back subjectforreplace_icon-back"></a>
                        <ul class="subjectforreplace_product_img_nav">
                            <?php if($product->id_type != 26){ ?>
                                    <li class="subjectforreplace_active min-image active jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                                        <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'80x0'])?>">
                                    </li>
                                <?php if(!empty($product->b_photo)){ ?>
                                    <?php foreach (ThumbHelper::bPhoto($product->b_photo,$product->id_sex) as $photo){ ?>
                                        <li class="min-image jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'580x0'])?>">
                                            <img src="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'80x0'])?>">
                                        </li>
                                    <?php } ?>
                                <?php } ?>
                            <?php } else { ?>
                                <?php if($is_group_images_data && !empty($group_images_data[$first_color_data['color_name']])) { ?>
                                    <?php $i = 0; ?>
                                    <?php foreach ($group_images_data[$first_color_data['color_name']] as $key => $image){?>
                                        <?php $col_data = ThumbHelper::getImageData($key,$images_data); ?>
                                        <?php if($col_data['type'] == $first_color_data['color_type']){?>
                                            <?php
                                                if($i == 0) {
                                                    $main_image_color = ThumbHelper::thumb(['image'=>$image,'size'=>'580x0']); $main_min_image_color = ThumbHelper::thumb(['image'=>$image,'size'=>'80x0']);
                                                }
                                            ?>
                                            <li class="min-image <?= $i == 0 ? 'subjectforreplace_active active' : '' ?> jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'580x0'])?>">
                                                <img src="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'80x0'])?>">
                                            </li>
                                            <?php $i++; ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="subjectforreplace_product_img product_main_image_block">
                        <?php if($product->discount > 0){ ?>
                            <div class="subjectforreplace_sale"><?= $product->discount ?>%</div>
                        <?php } ?>
                        <?php if($main_image_color){ ?>
                            <img src="<?= $main_image_color?>">
                        <?php } else { ?>
                            <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                        <?php } ?>
                    </div>
                </div>
                <?php echo $this->render('_other_print_product',[
                    'product' => $product,
                    'sex' => $sex,
                    'print' => $print,
                    'theme' => $theme,
                    'types' => $types,
                    'manage_price' => $manage_price
                ]); ?>
            </div>
            <div class="bmw-col-6 subjectforreplace_right_box">
                <?= Breadcrumbs::widget([
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                    'options'=> ['class'=>'subjectforreplace_breadcrumb']
                ]); ?>
                <a href="#" class="subjectforreplace_mobil_back subjectforreplace_mobil_block"></a>
                <h1><?= $product->h1 ? $product->h1 : $this->title ?></h1>
                <div class="subjectforreplace_article"><?= $product->art ?></div>
                <div class="subjectforreplace_mobil_product_img subjectforreplace_mobil_block">
                    <div class="subjectforreplace_nav_box">
                        <ul class="subjectforreplace_product_img_nav">
                            <?php if($product->id_type != 26){ ?>
                                <li class="subjectforreplace_active min-image active jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                                    <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'80x0'])?>">
                                </li>
                                <?php if(!empty($product->b_photo)){ ?>
                                    <?php foreach (ThumbHelper::bPhoto($product->b_photo,$product->id_sex) as $photo){ ?>
                                        <li class="min-image jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'580x0'])?>">
                                            <img src="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'80x0'])?>">
                                        </li>
                                    <?php } ?>
                                <?php } ?>
                            <?php } else { ?>
                                <?php if($is_group_images_data && !empty($group_images_data[$first_color_data['color_name']])) { ?>
                                    <?php $i = 0; ?>
                                    <?php foreach ($group_images_data[$first_color_data['color_name']] as $key => $image){?>
                                        <?php $col_data = ThumbHelper::getImageData($key,$images_data); ?>
                                        <?php if($col_data['type'] == $first_color_data['color_type']){?>
                                            <?php
                                            if($i == 0) {
                                                $main_image_color = ThumbHelper::thumb(['image'=>$image,'size'=>'580x0']); $main_min_image_color = ThumbHelper::thumb(['image'=>$image,'size'=>'80x0']);
                                            }
                                            ?>
                                            <li class="min-image <?= $i == 0 ? 'subjectforreplace_active active' : '' ?> jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'580x0'])?>">
                                                <img src="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'80x0'])?>">
                                            </li>
                                            <?php $i++; ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        </ul>
                    </div>
                    <div class="subjectforreplace_product_img product_main_image_block">
                        <?php if($product->discount > 0){ ?>
                            <div class="subjectforreplace_sale"><?= $product->discount ?>%</div>
                        <?php } ?>
                        <?php if($main_image_color){ ?>
                            <img src="<?= $main_image_color?>">
                        <?php } else { ?>
                            <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                        <?php } ?>
                    </div>
                </div>
                <div class="subjectforreplace_options">
                    <form>
                        <?php echo $this->render('_prem_dop_cloth',[
                            'premium_data' => $premium_data,
                            'product' => $product,
                        ]);?>
                        <?php echo $this->render('_prem_dop_hd',[
                            'premium_data' => $premium_data,
                            'product' => $product,
                        ]);?>
                        <?php echo $this->render('_sizes_block',[
                            'product' => $product,
                            'print_sex' => $print_sex,
                            'print_type' => $print_type,
                            'sizes_arr' => $sizes_arr,
                            'default_size' => $default_size,
                        ]);?>
                        <?php echo $this->render('_price_purchase_block',[
                            'product' => $product,
                            'print_sex' => $print_sex,
                            'print_type' => $print_type,
                            'sizes_arr' => $sizes_arr,
                            'default_size' => $default_size,
                            'sex' => $sex,
                            'komplect_data' => $komplect_data,
                            'main_min_image_color' => $main_min_image_color,
                            'print' => $print
                        ]);?>
                    </form>
                </div>
                <?= $this->render('_characteristics_block',[
                   'product' => $product,
                ]); ?>
            </div>
        </div>
        <div class="subjectforreplace_bottom_row">
            <div class="subjectforreplace_item">
                <div class="subjectforreplace_icon subjectforreplace_icon_1 subjectforreplace_icon-load"></div>
                Полный возврат, если вы не получили товар
            </div>
            <div class="subjectforreplace_item">
                <div class="subjectforreplace_icon subjectforreplace_icon_2 subjectforreplace_icon-box"></div>
                Быстрая доставка по РФ и СНГ
            </div>
            <div class="subjectforreplace_item">
                <div class="subjectforreplace_icon subjectforreplace_icon_3 subjectforreplace_icon-washing"></div>
                Принт не выцветает даже после 300 стирок
            </div>
            <div class="subjectforreplace_item">
                <div class="subjectforreplace_icon subjectforreplace_icon_3 subjectforreplace_icon-checked"></div>
                Легкий обмен и возврат в течение 7 дней
            </div>
        </div>
    </div>
</div>
<!-- Другие принты на этом товаре -->
<?php echo $this->render('_other_block_prints',[
    'product' => $product,
    'print' => $print,
    'manage_price' => $manage_price,
    'search_data' => [
        'id_type' => $product->id_type,
        'visible' => 1,
        'id_sex' => $product->id_sex,
        'exclude' => $product->id_print,
    ],
    'title' => 'Другие принты на этом товаре',
]); ?>
<!-- Другие товары с этим принтом -->
<?php echo $this->render('_other_block_prints',[
    'product' => $product,
    'print' => $print,
    'manage_price' => $manage_price,
    'search_data' => [
        'visible' => 1,
        'id_sex' => [0,1,2],
        'id_print' => $product->id_print,
        'group_by' => 'id_type'
    ],
    'title' => 'Другие товары с этим принтом',
]); ?>
<!-- Рекомендуем -->
<?php echo $this->render('_other_block_prints',[
    'product' => $product,
    'print' => $print,
    'manage_price' => $manage_price,
    'search_data' => [
        'visible' => 1,
        'id_sex' => $product->id_sex,
        'exclude' => $product->id_print,
        'is_main_page' => 1
    ],
    'title' => 'Рекомендуем',
]); ?>
<?php echo $this->render('@app/views/'.$theme.'/layouts/_advantages'); ?>
<?php echo $this->render('@app/views/'.$theme.'/layouts/_about'); ?>