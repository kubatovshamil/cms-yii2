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
$default_size = '5';//M
$print_type = ThumbHelper::getType($types,$product->id_type);
$print_sex = ThumbHelper::getSex($sex ? $sex : $product->id_sex);
$collection_link = ThumbHelper::getCollectionBreadcrumbs($collection,$print_type,$product->id_sex);
$this->title = $product->title ?  $product->title : $print_type['scaption'].' '.$print->caption;
$this->params['breadcrumbs'][] = ThumbHelper::getSexBreadcrumbs($print_type,$sex);
$this->params['breadcrumbs'][] = $collection_link;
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
?>
    <div class="row">
        <div class="col-md-7">
            <div class="row">
                <!-- Мини картинки продукта размер 80x86   -->
                <div class="col-md-2">
                    <div id="min-images-block" class="row">
                        <?php if($product->id_type != 26){ ?>
                            <div class="col-md-12 mb-15">
                                <div class="min-image active jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                                    <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'80x0'])?>">
                                </div>
                            </div>
                            <?php if(!empty($product->b_photo)){ ?>
                                <?php foreach (ThumbHelper::bPhoto($product->b_photo,$product->id_sex) as $photo){ ?>
                                    <div class="col-md-12 mb-15">
                                        <div class="min-image jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'580x0'])?>">
                                            <img src="<?= ThumbHelper::thumb(['image'=>$photo,'size'=>'80x0'])?>">
                                        </div>
                                    </div>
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
                                        <div class="col-md-12 mb-15">
                                            <div class="min-image <?= $i == 0 ? 'active' : '' ?> jsClickImageView" data-image="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'580x0'])?>">
                                                <img src="<?= ThumbHelper::thumb(['image'=>$image,'size'=>'80x0'])?>">
                                            </div>
                                        </div>
                                        <?php $i++; ?>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
                <!--/ Мини картинки продукта размер 80x86  -->
                <!-- Главная картинки продукта размер 580x623 -->
                <div class="col-md-10">
                    <div id="print-image" class="image-viewer">
                        <?php if($main_image_color){ ?>
                            <img src="<?= $main_image_color?>">
                        <?php } else { ?>
                            <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'580x0'])?>">
                        <?php } ?>
                    </div>
                </div>
                <!--/ Главная картинки продукта размер 580x623 -->
            </div>
            <div class="row">
                <div class="col-md-2"></div>
                <!-- Принт на других изделиях -->
                <div class="col-md-10">
                    <h3 class="product-other-title">Смотрите принт "<?= $print->caption ?>" на других изделиях:</h3>
                    <?php
                        $other_sex = \app\models\PrintProducts::find()->where([
                            'id_print' => $product->id_print,
                            'id_sex'  => [1,2],
                            'id_type' => $product->id_type
                        ])->all();
                        $other_sex_arr = [];
                        if($other_sex){
                            foreach ($other_sex as $other){
                                $other_sex_arr[$other->id_sex] = $other;
                            }
                        }
                    ?>
                    <?php if($other_sex){ ?>
                        <?php $sex = !$sex ? 'men' : $sex; ?>
                        <ul class="gender-tab">
                            <?php if(isset($other_sex_arr[2])){ ?>
                                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[2]->id_type) ?>
                                <li class="tab <?= $sex && $sex === 'men' ? 'active' : '' ?>">
                                    <a href="/product/men/<?= $other_sex_arr[2]->url ? $other_sex_arr[2]->url : $other_sex_arr[2]->ident ?>/">Мужчинам</a>
                                </li>
                            <?php } ?>
                            <?php if(isset($other_sex_arr[1])){ ?>
                                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[1]->id_type) ?>
                                <li class="tab <?= $sex && $sex === 'woman' ? 'active' : '' ?>">
                                    <a href="/product/woman/<?= $other_sex_arr[1]->url ? $other_sex_arr[1]->url : $other_sex_arr[1]->ident ?>/">Женщинам</a>
                                </li>
                            <?php } ?>
                            <?php if(isset($other_sex_arr[2]) && $print->is18plus == 0){ ?>
                                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[2]->id_type) ?>
                                <?php if($o_s->children_sizes){ ?>
                                    <li class="tab <?= $sex && $sex === 'boy' ? 'active' : '' ?>">
                                        <a href="/product/boy/<?= $other_sex_arr[2]->url ? $other_sex_arr[2]->url : $other_sex_arr[2]->ident ?>/">Мальчикам</a>
                                    </li>
                                <?php } ?>
                            <?php } ?>
                            <?php if(isset($other_sex_arr[1]) && $print->is18plus == 0){ ?>
                                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[1]->id_type) ?>
                                <?php if($o_s->children_sizes){ ?>
                                    <li class="tab <?= $sex && $sex === 'girl' ? 'active' : '' ?>">
                                        <a href="/product/girl/<?= $other_sex_arr[1]->url ? $other_sex_arr[1]->url : $other_sex_arr[1]->ident ?>/">Девочкам</a>
                                    </li>
                                <?php } ?>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                    <?php
                        $sex_str_arr = [
                            'boy' => 2,
                            'men' => 2,
                            'girl' => 1,
                            'woman' => 1
                        ];
                        $other_types = \app\models\PrintProducts::find()->where([
                            'id_print' => $print->id_print,
                            'id_sex' => $sex && in_array($sex,array_keys($sex_str_arr)) ? $sex_str_arr[$sex] : $product->id_sex
                        ])->groupBy(['id_type'])->all();
                    ?>
                    <?php if($other_types){ ?>
                        <ul class="gender-tab">
                            <?php foreach ($other_types as $other_type){ ?>
                                <li class="tab <?= $other_type->id_type == $product->id_type ? 'active' : '' ?>">
                                    <?php
                                        $url = '/product';
                                        if($sex && in_array($sex,array_keys($sex_str_arr))){
                                            $url .= '/'.$sex;
                                        }
                                        $url .=  $other_type->url ? '/'.$other_type->url : '/'.$other_type->ident;
                                        $url = rtrim($url,'/').'/';
                                    ?>
                                    <a href="<?= $url ?>"><?= ThumbHelper::getType($types,$other_type->id_type)['caption'] ?></a>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </div>
                <!--/ Принт на других изделиях -->
            </div>
        </div>
        <div class="col-md-5">
            <div class="row">
                <div class="col-md-12 mb-15">
                    <span class="p-article pull-right">Артикул: <?= $product->art ?></span>
                </div>
                <!-- Блок размеры, печать, название, цена, кнопки заказа -->
                <div class="col-md-12 mb-15">
                    <?php $form = ActiveForm::begin(['action'=>'/cart/add/','method'=>'post']) ?>
                    <div class="p-product-info">
                        <h1 class="p-product-info-name" itemprop="name">
                            <?= $product->h1 ? $product->h1 : $this->title ?>
                        </h1>
                        <div class="product-price-block price-block">
                            <?php if($product->old_price){?>
                                <span class="old-price-data price price-old" data-old-price="<?=$product->old_price?>">
                                    <div class="number"><?= number_format($product->old_price,0,' ',' ') ?></div> ₽
                                </span>
                            <?php } ?>
                            <span class="price-data price" data-price="<?=$product->price?>">
                                <div class="number"><?= number_format($product->price,0,' ',' ') ?></div> ₽
                            </span>
                        </div>
                        <div class="premium-block">
                            <div class="row">
                                <?php if(!empty($premium_data['PremiumPrice']) && !in_array($product->id_type,$premium_data['PremiumPrice']['exclude'])){ ?>
                                    <?php
                                        $dop_types = $premium_data['PremiumPrice']['default'];
                                        if(in_array($product->id_type,array_keys($premium_data['PremiumPrice']['except']))){
                                            $dop_types = $premium_data['PremiumPrice']['except'][$product->id_type];
                                        }
                                    ?>
                                    <div class="col-md-12 mb-10">
                                        <ul>
                                            <li>
                                                <label class="premium_dop active">
                                                    <span>Обычная ткань</span>
                                                    <span>0 ₽</span>
                                                    <input class="premium_dop_inp" type="radio" name="product[dop]" value="0" data-premium-price="0" checked>
                                                </label>
                                            </li>
                                            <?php foreach ($dop_types as $dop_type => $price){ ?>
                                                <?php if($dop_type == 'premium'){ ?>
                                                <li>
                                                    <label class="premium_dop">
                                                        <span>Премиум ткань</span>
                                                        <span>+<?=$price?> ₽</span>
                                                        <input class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                                                    </label>
                                                </li>
                                                <?php } elseif ($dop_type == 'lux'){ ?>
                                                <li>
                                                    <label class="premium_dop">
                                                        <span>Люкс ткань</span>
                                                        <span>+<?=$price?> ₽</span>
                                                        <input class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                                                    </label>
                                                </li>
                                                <?php } elseif ($dop_type == 'sport'){ ?>
                                                <li>
                                                    <label class="premium_dop">
                                                        <span>Спорт ткань</span>
                                                        <span>+<?=$price?> ₽</span>
                                                        <input class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                                                    </label>
                                                </li>
                                                <?php } ?>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                <?php } ?>
                                <?php if(!empty($premium_data['HDPrice']) && !in_array($product->id_type,$premium_data['HDPrice']['exclude'])){ ?>
                                    <div class="col-md-12 mb-10">
                                        <ul>
                                            <li>
                                                <label class="product_hd active">
                                                    <span>SD печать
                                                        <span class="q_block q_block_left">?
                                                            <div class="q_block_content">
                                                                <ul>
                                                                    <li>Печать с высоким разрешением до 720 dpi в 4 прохода</li>
                                                                    <li>Изображение получается ярким и контрастным с насыщенными цветами.</li>
                                                                </ul>
                                                            </div>
                                                        </span>
                                                    </span>
                                                    <span>0 ₽</span>
                                                    <input class="product_hd_inp" type="radio" name="product[HD]" value="0" data-hd-price="0" checked>
                                                </label>
                                            </li>
                                            <li>
                                                <label class="product_hd">
                                                    <span>HD печать
                                                        <span class="q_block q_block_middle">?
                                                            <div class="q_block_content">
                                                                <ul>
                                                                    <li>Печать с высоким разрешением до 1080 dpi в 8 проходов</li>
                                                                    <li>Изображение очень яркое, отличается повышенной контрастностью. Качество печати сравнимо с фотопечатью и позволяет различать полутона на ткани.</li>
                                                                </ul>
                                                            </div>
                                                        </span>
                                                    </span>
                                                    <span>+<?= $premium_data['HDPrice']['default']['hd'] ?> ₽</span>
                                                    <input class="product_hd_inp" type="radio" name="product[HD]" value='<?=json_encode(['HD'=>$premium_data['HDPrice']['default']['hd']])?>' data-hd-price="<?= $premium_data['HDPrice']['default']['hd'] ?>">
                                                </label>
                                            </li>
                                            <li>
                                                <label class="product_hd">
                                                    <span>Ultra HD печать
                                                        <span class="q_block q_block_right">?
                                                            <div class="q_block_content">
                                                               <ul>
                                                                   <li>Печать с самым высоким разрешением до 1440 dpi в 12 проходов.</li>
                                                                   <li>Максимальная яркость и контрастность изображения.</li>
                                                              </ul>
                                                            </div>
                                                        </span>
                                                    </span>
                                                    <span>+<?= $premium_data['HDPrice']['default']['uhd'] ?> ₽</span>
                                                    <input class="product_hd_inp" type="radio" name="product[HD]" value='<?=json_encode(['UHD'=>$premium_data['HDPrice']['default']['uhd']])?>' data-hd-price="<?= $premium_data['HDPrice']['default']['uhd'] ?>">
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="sizes-block">
                            <?php
                                $product_sizes = '';
                                if(!empty($print_sex['sizes'])){
                                    if($print_type->{$print_sex['sizes']}){
                                        $product_sizes = explode(',',$print_type->{$print_sex['sizes']});
                                    }
                                }
                            ?>
                            <div class="row">
                                <?php if(!in_array($product->id_type,[51,33,26])) { ?>
                                    <div class="col-md-12 mb-10">
                                        <?php if($product_sizes){ ?>
                                            <span class="sizes-block-title">Размеры</span>
                                            <span class="sizes-block-grid pull-right" data-toggle="modal" data-target="#sizes-grid-modal" data-sex="<?=$sex?>">Размерная сетка</span>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-12">
                                        <ul id="product-sizes-list" class="sizes-list">
                                            <?php if($product_sizes){ ?>
                                                <?php foreach ($product_sizes as $size){?>
                                                    <?php if(isset($sizes_arr[$size])){  ?>
                                                        <?php $size = (array) $sizes_arr[$size] ?>
                                                        <li class="size-item mb-15 pull-left jsClickSizeItem <?=$size['id_size'] == $default_size ? 'active' : ''?>">
                                                            <label for="size-<?=$size['id_size']?>">
                                                                <span class="size-caption" <?= !empty($size['rus_caption']) ?:'style="line-height: 46px;"' ?>><?= $size['caption'] ?></span>
                                                                <span><?= !empty($size['rus_caption']) ? $size['rus_caption'] : '' ?></span>
                                                                <input id="size-<?=$size['id_size']?>" name="product[id_size]" type="radio" class="product-size" data-caption="<?=$size['caption']?>" value="<?=$size['id_size']?>" <?=$size['id_size'] == $default_size ? 'checked' : ''?> style="display: none">
                                                            </label>
                                                        </li>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } else { ?>
                                                <input class="product-size" type="radio" name="product[id_size]" style="display: none;" value="0" checked>
                                                <li>
                                                    <!-- блок если нет рамеров -->
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                <?php } else if ($product->id_type == 26){ ?>
                                    <input class="product-size" type="radio" name="product[id_size]" style="display: none;" value="0" checked>
                                    <div class="col-md-12 mb-10">
                                        <span class="text-center color_name_text">Выберите цвет:
                                            <div id="color_name_block" class="color_name_block">
                                                <?php if($is_colors_arr){ ?>
                                                    <?= $colors_block_arr[0]['color_type'] == 6 ? 'Внутренний '.$colors_block_arr[0]['color_name'] : $colors_block_arr[0]['color_name'] ?>
                                                <?php } ?>
                                            </div>
                                        </span>
                                    </div>
                                    <div class="col-md-12">
                                        <ul id="product-color-list" class="colot-list">
                                            <?php if($is_colors_arr){?>
                                                <?php foreach ($colors_block_arr as $key => $value){ ?>
                                                    <li class="color-item color-item-<?=$value['color_type'] == 6 ? 'inside' : 'outside'?> <?= $key == 0 ? 'active' : '' ?>">
                                                        <label class="color-item-label" style="color:<?= $value['color'] ?>">
                                                            <input class="dop_color_inp" type="radio" data-type="<?=$value['color_type']?>" data-color="<?=$value['color_name']?>" data-name="<?= $value['color_type'] == 6 ? 'Внутренний '.$value['color_name'] : $value['color_name'] ?>" name="product[dop_color]" value='<?= json_encode([
                                                                'name'=>($value['color_type'] == 6 ? 'Внутренний '.$value['color_name'] : $value['color_name']),
                                                                'type'=>'2',
                                                                'cost'=>'0',
                                                                'color'=>$value['color_name'],
                                                                'color_type'=>$value['color_type']]) ?>'
                                                            >
                                                            <span class="color-icon"></span>
                                                            <span class="active-color"></span>
                                                        </label>
                                                    </li>
                                                <?php } ?>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                <?php } else { ?>
                                    <?php
                                        $komplect_data = $api->request('getKomplectData',['id_product'=>$product->id_product_pb])->get();
                                        if(!empty($komplect_data)){
                                            foreach ($komplect_data as $list_i => $kd){
                                                $kd_type = \app\models\Types::findOne(['id_type'=>$kd['id_type']]);
                                                $kd_sizes = [];
                                                $kd_sex ='';
                                                if($kd['id_sex'] == '1'){
                                                    $kd_sex = 'wom';
                                                    $kd_sizes = explode(',',$kd_type->wom_sizes);
                                                }elseif ($kd['id_sex'] == '2'){
                                                    $kd_sex = 'men';
                                                    $kd_sizes = explode(',',$kd_type->men_sizes);
                                                }
                                                if(!empty($kd_sizes)){ ?>
                                                    <div class="col-md-12 mb-10">
                                                        <span class="sizes-block-title"><?= $kd_type->scaption; ?></span>
                                                        <span class="sizes-block-grid pull-right" data-toggle="modal" data-target="#sizes-grid-modal-<?=$kd['id_type']?>" data-sex="">Размерная сетка</span>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <ul id="product-sizes-list-<?=$list_i?>" class="sizes-list">
                                                            <?php foreach ($kd_sizes as $size){ ?>
                                                                <?php if(isset($sizes_arr[$size])){  ?>
                                                                    <?php $size = (array) $sizes_arr[$size] ?>
                                                                    <li class="size-item mb-15 pull-left jsClickSizeItem <?= $size['id_size'] == $default_size ? 'active' : '' ?>">
                                                                        <label for="size-<?=$kd['id_type'].'-'.$size['id_size']?>">
                                                                            <span class="size-caption" <?= !empty($size['rus_caption']) ?:'style="line-height: 46px;"' ?>><?= $size['caption'] ?></span>
                                                                            <span><?= !empty($size['rus_caption']) ? $size['rus_caption'] : '' ?></span>
                                                                            <input data-komplect="1" data-type="<?=$kd['id_type']?>" data-size="<?=$size['id_size']?>" id="size-<?=$kd['id_type'].'-'.$size['id_size']?>" name="product[id_size][<?=$kd['id_type']?>]" type="radio" class="product-size" data-caption="<?=$size['caption']?>" value="<?=$size['id_size']?>" <?= $size['id_size'] == $default_size ? 'checked' : '' ?> style="display: none">
                                                                        </label>
                                                                    </li>
                                                                <?php } ?>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="modal fade" id="sizes-grid-modal-<?=$kd['id_type']?>" role="dialog">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <div class="modal-body size-modal-body">
                                                                    <?php
                                                                        $src = ($kd_sex ? $kd_sex.'_' : '').$kd_type->part_art.'.jpg';
                                                                        $size_grid_image = '<img src="https://printbar.ru/images/themes/' . $src . '">';
                                                                    ?>
                                                                    <?= $size_grid_image ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php } ?>
                                       <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="card-block">
                            <input type="hidden" name="product[id_product]" value="<?=$product->id_product?>">
                            <input type="hidden" name="product[id_product_pb]" value="<?=$product->id_product_pb?>">
                            <input type="hidden" name="product[id_sex]" value="<?=$product->id_sex?>">
                            <input type="hidden" name="product[sex_ident]" value="<?=$sex?>">
                            <input type="hidden" name="product[child]" value="">
                            <input type="hidden" name="product[price]" value="<?=$product->price?>">
                            <input type="hidden" name="product[old_price]" value="<?=$product->old_price?>">
                            <input type="hidden" name="product[count]" value="1">
                            <input type="hidden" name="product[title]" value="<?=$print_type['scaption'].' '.$print->caption?>">
                            <input type="hidden" name="product[art]" value="<?=$product->art?>">
                            <input type="hidden" name="product[m_photo]" value="<?=$product->m_photo?>">
                            <input type="hidden" name="product[id_type]" value="<?=$product->id_type?>">
                            <input type="hidden" name="product[komplect_data]" value='<?= $komplect_data ? json_encode($komplect_data) : '' ?>'>
                            <input type="hidden" name="product[komplect]" value='<?= $komplect_data ? 1 : 0 ?>'>
                            <input type="hidden" name="product[cup_min_image]" value="<?= $product->id_type == 26 && $main_min_image_color ? $main_min_image_color : '' ?>">
                            <?php
                                $komplect_size = false;
                                if($komplect_data){
                                    $komplect_size = [];
                                    foreach ($komplect_data as $k_data){
                                        $komplect_size[$k_data['id_type']] = $default_size;
                                    }
                                }
                            ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-block btn-danger js-btn-oneClick"
                                            data-id="<?=$product->id_product?>"
                                            data-type="<?=$product->id_type?>"
                                            data-sex="<?=$product->id_sex?>"
                                            data-size=""
                                            data-dop="0"
                                            data-hd="0"
                                            data-dop_color="0"
                                            data-komplect='<?= $komplect_data ? 1 : 0 ?>'
                                            data-komplect_data='<?= $komplect_data ? json_encode($komplect_data) : '' ?>'
                                            data-cup_min_image="<?= $product->id_type == 26 && $main_min_image_color ? $main_min_image_color : '' ?>"
                                            data-komplect_size= '<?= $komplect_size ? json_encode($komplect_size) : '' ?>'
                                    >
                                        <i class="fa fa-hand-o-up" aria-hidden="true"></i> Заказать в 1 клик
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-block btn-danger js-btn-addCart" data-type="<?=$product->id_type?>">
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i> В корзину
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end() ?>
                </div>
                <!--/ Блок размеры, печать, название, цена, кнопки заказа -->
                <!-- Блок характеристики продукта -->
                <div class="col-md-12 mb-15">
                    <ul class="gender-tab product-description-tab">
                        <li class="tab active"><a data-toggle="tab" href="#prod-info">Информация</a></li>
                        <li class="tab"><a data-toggle="tab" href="#seller-guarantees">Гарантии продавца</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="prod-info" class="tab-pane fade in active">
                            <?php if($product->id_type == 26){?>
                            <table class="table">
                                <tr>
                                    <td width="150px">Тип изделия</td>
                                    <td>
                                        <a class="info_modal_show" data-content="
                                            <b>Кружка 3D</b><br>
                                            Классическая керамическая кружка с принтом, для повседневного использования - это стильный, красивый и оригинальный подарок для себя и друзей на любой праздник или даже без повода!<br>
                                            Белая внутри, с цветным ободком по краю и цветной ручкой на выбор.<br>
                                            Благодаря большому количеству цветовых решений, вы сможете гармонично подобрать цветовое оформление, соответствующее Вашему принту и вкусу в целом, создав гармоничную композицию, которая будет радовать вас своей оригинальностью.<br>
                                            Наши кружки отлично выдерживают высокие температуры различных напитков.
                                        " href="javascript://">Кружка 3D</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="150px">Объём</td>
                                    <td>300 мл</td>
                                </tr>
                                <tr>
                                    <td width="150px">Высота кружки</td>
                                    <td>95 мм</td>
                                </tr>
                                <tr>
                                    <td width="150px">Внешний диаметр</td>
                                    <td>83 мм</td>
                                </tr>
                                <tr>
                                    <td width="150px">Правила ухода</td>
                                    <td>
                                        <a class="info_modal_show" data-content="
                                            <b>Правила ухода</b><br>
                                            Изображение наносится сублимационным методом. Рисунок на кружке сохранится надолго при соблюдении правил эксплуатации:<br>
                                            1) Не допускается чистка абразивными материалами (металлические щетки и т.п.)<br>
                                            2) Мойте кружку вручную, избегайте использования посудомоечных машин
                                        " href="javascript://">Подробнее</a>
                                    </td>
                                </tr>
                            </table>
                            <?php }else if(in_array($product->id_type,[51,33])){ ?>
                                <table class="table">
                                    <tr>
                                        <td width="150px">Качество</td>
                                        <td>Экологичная HD печать</td>
                                    </tr>
                                    <tr>
                                        <td width="150px">Принт</td>
                                        <td>Выдерживает неограниченное количество стирок</td>
                                    </tr>
                                    <tr>
                                        <td width="150px">Производство </td>
                                        <td>48 часов</td>
                                    </tr>
                                </table>
                            <?php } else { ?>
                                <?php
                                    $characteristics = Characteristics::find()
                                        ->select([
                                            CharacteristicsType::tableName().'.title',
                                            CharacteristicsType::tableName().'.ident',
                                            CharacteristicsType::tableName().'.description',
                                            CharacteristicsType::tableName().'.is_array',
                                        ])
                                        ->leftJoin(CharacteristicsType::tableName(),Characteristics::tableName().'.id_characteristics_type='.CharacteristicsType::tableName().'.id')
                                        ->where(['id_type'=>$product->id_type,'active'=>1])
                                        ->orderBy([CharacteristicsType::tableName().'.sort'=>SORT_ASC])
                                        ->asArray()
                                        ->all();
                                ?>
                                <table class="table">
                                    <?php if($characteristics){ ?>
                                        <?php foreach ($characteristics as $characteristic){ ?>
                                            <?php if(!empty($characteristic['description'])){ ?>
                                                <?php if($characteristic['description'] && !$characteristic['is_array']){ ?>
                                                    <tr>
                                                        <td width="150px"><?= $characteristic['title'] ?></td>
                                                        <td><?= $characteristic['description'] ?></td>
                                                    </tr>
                                                <?php } else { ?>
                                                    <?php $params_arr = unserialize($characteristic['description']); ?>
                                                    <?php foreach ($params_arr as $key => $value){?>
                                                        <tr>
                                                            <td width="150px"><?= $value['name'] ?></td>
                                                            <td><?= $value['text'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td width="150px">Качество</td>
                                            <td>Экологичная HD печать</td>
                                        </tr>
                                        <tr>
                                            <td width="150px">Принт</td>
                                            <td>Выдерживает неограниченное количество стирок</td>
                                        </tr>
                                        <tr>
                                            <td width="150px">Производство </td>
                                            <td>48 часов</td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            <?php } ?>
                        </div>
                        <div id="seller-guarantees" class="tab-pane fade">
                            <table class="table">
                                <tr><td>Принт не выцветает даже после 300 стирок</td></tr>
                                <tr><td>Легкий обмен и возврат в течение 7 дней</td></tr>
                                <tr><td>Полный возврат, если вы не получили товар</td></tr>
                                <tr><td>Быстрая доставка по РФ и СНГ</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <!--/ Блок характеристики продукта -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <?= $product->content; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Блок - Рекомендуем -->
    <div class="row">
        <div class="col-md-12">
            <div class="recommend_header border-bottom flex-block"><div class="h4">Рекомендуем</div><a href="<?=$collection_link['url']?>" class="link">Смотреть все</a></div>
            <div class="recommend_body">
                <?php
                    $searchData = new ProductSearch();
                    $recommend_products = $searchData->search([
                        'ProductSearch' => [
                            'id_type' => $product->id_type,
                            'visible' => 1,
                            'id_my_collection' => $collection->id_collection,
                            'id_sex' => $product->id_sex,
                            'exclude' => $product->id_print,
                        ]
                    ],8)->getModels();
                    if(!empty($recommend_products)){
                        echo '<div class="recommend_thumb_carousel owl-carousel">';
                        foreach ($recommend_products as $product){
                            $product = $manage_price->getProductPrice($product);
                            echo $this->render('@app/views/products/_product_thumb',[
                                'product'=> $product
                            ]);
                        }
                        echo '</div>';
                        $this->registerCssFile('/libs/OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css');
                        $this->registerJsFile('/libs/OwlCarousel2-2.3.4/dist/owl.carousel.min.js',[
                            'depends' => [
                                \yii\web\JqueryAsset::class
                            ]
                        ]);
                        $this->registerJs("
                            $('.recommend_thumb_carousel').owlCarousel({
                                margin:15,
                                loop:true,
                                autoWidth:true,
                                items:4,
                                nav:true
                            });
                        ");
                    }
                ?>
            </div>
        </div>
    </div>
    <!-- Блок - Рекомендуем -->
    <!-- Modals -->
<?php echo $this->render('_cart_modal') ?>
<?php echo $this->render('@app/views/cart/_one_click_modal') ?>
<?php
$size_grid_image = '';
if($product_sizes){
    $image = '';
    if ($product->id_type) {
        $sex_size_grid = '';
        if (in_array($product->id_type,[66,68])) {
            $sex_size_grid = 'men';
        }elseif($sex == 'men') {
            $sex_size_grid = 'men';
        }elseif ($sex == 'woman') {
            $sex_size_grid = 'wom';
        }elseif ($sex == 'girl'){
            $sex_size_grid = 'child';
        }elseif($sex == 'boy'){
            $sex_size_grid = 'child';
        }elseif ($sex == 2){
            $sex_size_grid = 'men';
        }elseif ($sex == 1){
            $sex_size_grid = 'wom';
        }
        if ($sex_size_grid) {
            if (!in_array($product->id_type,[51,33])) {
                $src = $sex_size_grid . '_' .$print_type->part_art.'.jpg';
                $size_grid_image .= '<img src="https://printbar.ru/images/themes/' . $src . '">';
            }
        }
    }
    ?>
    <?php if($size_grid_image){ ?>
        <div class="modal fade" id="sizes-grid-modal" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <?= $size_grid_image ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <!--/ Modals -->
<?php } ?>
<?php if($is_group_images_data && $is_images_data){?>
    <script>
        window.__group_images_data = <?= json_encode($group_images_data); ?>;
        window.__images_data = <?= json_encode($images_data) ?>;
    </script>
<?php } ?>
<div class="modal fade" id="info-modal" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-center">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
