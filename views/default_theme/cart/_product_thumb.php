<?php
/**
 * @var $delete boolean
 * @var $product_index integer
 * @var $types
 * @var $product
 * @var $sizes
 */
use \app\components\ThumbHelper;
use \app\components\PrintBarApi;
use \yii\helpers\ArrayHelper;

$api = new PrintBarApi();
$product_type = ThumbHelper::getType($types,$product['id_type']);
$product_sex = ThumbHelper::getSex($product['id_sex']);
$sizes_list = ArrayHelper::map($sizes,'id_size','caption');
$product_dop = !empty($product['dop']) ? json_decode($product['dop'],true) : false;
$product_hd =  !empty($product['HD']) ? json_decode($product['HD'],true) : false;
$dop_price = $product_dop ? (int) array_sum($product_dop) : 0;
$hd_price = $product_hd ? (int) array_sum($product_hd) : 0;
$premium_data = $api->request('getPremiumData')->get();
?>
<div id="product-index-<?=$product_index?>" class="product-thumb subjectforreplace_tovar_item">
    <div class="subjectforreplace_img">
        <?php
            $discount_percent = isset($product['discount']) && $product['discount'] > 0 ? $product['discount'] : ThumbHelper::getDiscountPercent($product['price'],$product['old_price']);
            if($discount_percent){
        ?>
            <div class="subjectforreplace_sale"><?=$discount_percent?>%</div>
        <?php } ?>
        <? if($product['id_type'] == 26){ ?>
            <? if($product['cup_min_image']){?>
                <img src="<?= $product['cup_min_image'] ?>" alt="<?= $product['title'] ?>">
            <? }else{ ?>
                <img src="<?= ThumbHelper::thumb(['image'=>$product['m_photo'],'size'=>'120x0'])?>" alt="<?= $product['title'] ?>">
            <? } ?>
        <? }else{?>
            <img src="<?= ThumbHelper::thumb(['image'=>$product['m_photo'],'size'=>'120x0'])?>" alt="<?= $product['title'] ?>">
        <? } ?>
    </div>
    <div class="subjectforreplace_product_info">
        <div class="subjectforreplace_title">
            <?= $product['title'] ?>
            <div class="price-block subjectforreplace_price">
                <? if($product['old_price']){?>
                    <span class="subjectforreplace_old old-price-data price price-old" data-old-price="<?=$product['old_price']?>">
                        <div class="number"><?= number_format(((int)$product['old_price'] + $hd_price + $dop_price),0,' ',' ') ?></div>
                    </span>
                <? } ?>
                <span class="price-data price" data-price="<?=$product['price']?>">
                    <div class="number"><?= number_format(((int)$product['price']  + $hd_price + $dop_price),0,' ',' ') ?></div>
                </span>
                <i class="subjectforreplace_icon-rub"></i>
            </div>
        </div>
        <div class="subjectforreplace_select_row">
            <? if(!empty($premium_data['HDPrice']) && !in_array($product['id_type'],$premium_data['HDPrice']['exclude'])){ ?>
                <div class="subjectforreplace_item sizes-block hd-block">
                    <div class="subjectforreplace_opc">Печать:</div>
                    <label class="subjectforreplace_select select-custom  <?= !$delete ? 'disabled' : ''?>">
                        <select class="form-control <?= $delete ? 'js-change-updateCartProduct' : 'disabled' ?>" <?= !$delete ? 'disabled' : ''?> name="HD" data-index="<?=$product_index?>">
                            <option value="0">SD</option>
                            <option value='<?=json_encode(['HD'=>$premium_data['HDPrice']['default']['hd']])?>' <?= $product_hd && array_key_first($product_hd) == 'HD' ? 'selected' : '' ?>>HD</option>
                            <option value='<?=json_encode(['UHD'=>$premium_data['HDPrice']['default']['uhd']])?>' <?= $product_hd && array_key_first($product_hd) == 'UHD' ? 'selected' : '' ?>>Ultra HD</option>
                        </select>
                    </label>
                </div>
            <? } ?>
            <? if(!empty($premium_data['PremiumPrice']) && !in_array($product['id_type'],$premium_data['PremiumPrice']['exclude'])){ ?>
                <?
                $dop_types = $premium_data['PremiumPrice']['default'];
                if(in_array($product['id_type'],array_keys($premium_data['PremiumPrice']['except']))){
                    $dop_types = $premium_data['PremiumPrice']['except'][$product['id_type']];
                }
                ?>
                <div class="subjectforreplace_item sizes-block dop-block">
                    <div class="subjectforreplace_opc">Ткань:</div>
                    <label class="subjectforreplace_select select-custom  <?= !$delete ? 'disabled' : ''?>">
                        <select class="form-control <?= $delete ? 'js-change-updateCartProduct' : 'disabled' ?>" <?= !$delete ? 'disabled' : ''?> name="dop" data-index="<?=$product_index?>">
                            <option value="0">Обычная</option>
                            <? foreach ($dop_types as $dop_type => $price){ ?>
                                <? if($dop_type == 'premium'){ ?>
                                    <option value='<?=json_encode([$dop_type=>$price])?>' <?= $product_dop && array_key_first($product_dop) == 'premium' ? 'selected' : '' ?>>Премиум</option>
                                <? } elseif ($dop_type == 'lux'){ ?>
                                    <option value='<?=json_encode([$dop_type=>$price])?>' <?= $product_dop && array_key_first($product_dop) == 'lux' ? 'selected' : '' ?>>Люкс</option>
                                <? } elseif ($dop_type == 'sport'){ ?>
                                    <option value='<?=json_encode([$dop_type=>$price])?>' <?= $product_dop && array_key_first($product_dop) == 'sport' ? 'selected' : '' ?>>Спорт</option>
                                <?}?>
                            <? } ?>
                        </select>
                    </label>
                </div>
            <? } ?>
            <? if(empty($product['komplect']) && !in_array($product['id_type'],[26])){ ?>
                <? if(!empty($product_type->{$product_sex['sizes']})){ ?>
                    <div class="subjectforreplace_item">
                        <div class="subjectforreplace_opc">Размер</div>
                        <label class="subjectforreplace_select select-custom  <?= !$delete ? 'disabled' : ''?>">
                            <select class="form-control <?= $delete ? 'js-change-updateCartProduct' : 'disabled' ?>" <?= !$delete ? 'disabled' : ''?> name="id_size" data-index="<?=$product_index?>">
                                <? $product_sex_sizes = explode(',',$product_type->{$product_sex['sizes']}); ?>
                                <? foreach ($product_sex_sizes as $size_id){?>
                                    <? $size = $sizes_list[$size_id]; ?>
                                    <option value="<?=$size_id?>" <?= $size_id == $product['id_size'] ? 'selected' : '' ?>><?= $size ?></option>
                                <? } ?>
                            </select>
                        </label>
                    </div>
                <? } ?>
            <? }else{ ?>
                <? if (!empty($product['komplect_data'])) {
                    $komplect_data = is_array($product['komplect_data']) ? $product['komplect_data'] : json_decode($product['komplect_data'],true);
                    if($komplect_data){
                        foreach ($komplect_data as $kd) {
                            $kd_type = \app\models\Types::findOne(['id_type' => $kd['id_type']]);
                            $kd_sizes = [];
                            $kd_sex = '';
                            if ($kd['id_sex'] == '1') {
                                $kd_sizes = explode(',', $kd_type->wom_sizes);
                            } elseif ($kd['id_sex'] == '2') {
                                $kd_sizes = explode(',', $kd_type->men_sizes);
                            }
                            if (!empty($kd_sizes)) { ?>
                                <div class="subjectforreplace_item">
                                    <div class="subjectforreplace_opc"><?= $kd_type->scaption; ?>:</div>
                                    <label class="subjectforreplace_select select-custom  <?= !$delete ? 'disabled' : ''?>">
                                        <select class="form-control <?= $delete ? 'js-change-updateCartProduct' : 'disabled' ?>" <?= !$delete ? 'disabled' : ''?> name="id_size" data-index="<?=$product_index?>">
                                            <? foreach ($kd_sizes as $size_id){?>
                                                <? $size = $sizes_list[$size_id]; ?>
                                                <? $p_size = !empty($product['id_size'][$kd_type->id_type]) ? $product['id_size'][$kd_type->id_type] : '5'   ?>
                                                <option value='<?= json_encode([$kd_type->id_type => $size_id])?>' <?= $size_id == $p_size ? 'selected' : '' ?>><?= $size ?></option>
                                            <? } ?>
                                        </select>
                                    </label>
                                </div>
                            <? } ?>
                        <? } ?>
                    <? } ?>
                <? } ?>
            <? } ?>
        </div>
        <? if($delete){ ?>
            <a href="#product-index-<?=$product_index?>" class="delete-cart-product js-btn-delCartProduct subjectforreplace_delete" data-index="<?=$product_index?>"></a>
        <? } ?>
    </div>
</div>