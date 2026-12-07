<?php
/**
 * @var $product,
 * @var $print_sex
 * @var $print_type
 * @var $sizes_arr
 * @var $default_size
 * @var $sex
 * @var $komplect_data
 * @var $main_min_image_color
 * @var $print
 */
?>
<div class="subjectforreplace_row subjectforreplace_row_price">
    <div class="subjectforreplace_price product-price-block price-block">
        <?php if($product->old_price){?>
            <div class="subjectforreplace_old old-price-data price price-old" data-old-price="<?=$product->old_price?>">
                <div class="number"><?= number_format($product->old_price,0,' ',' ') ?></div>
            </div>
        <?php } ?>
        <span class="price-data price" data-price="<?=$product->price?>">
            <div class="number"><?= number_format($product->price,0,' ',' ') ?></div>
        </span>
        <i class="subjectforreplace_icon-rub"></i>
    </div>
    <div class="subjectforreplace_btn_row">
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
        <input type="hidden" name="product[discount]" value="<?=$product->discount?>">
        <input type="hidden" name="<?=Yii::$app->request->csrfParam; ?>" value="<?=Yii::$app->request->getCsrfToken(); ?>"/>
        <?php
            $komplect_size = false;
            if($komplect_data){
                $komplect_size = [];
                foreach ($komplect_data as $k_data){
                    $komplect_size[$k_data['id_type']] = $default_size;
                }
            }
        ?>
        <a href="#" class="subjectforreplace_btn_1 js-btn-oneClick"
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
        >Заказать в 1 клик</a>
        <button class="subjectforreplace_btn_2 js-btn-addCart" type="button" data-type="<?=$product->id_type?>">В корзину</button>
    </div>
</div>