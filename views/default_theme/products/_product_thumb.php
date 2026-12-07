<?php
/**
 * @var $product stdClass
 */
use app\components\ThumbHelper;
use app\components\PrintBarApi;
$komplect_data = false;
$dop_colors = false;
$api = new PrintBarApi();
if(in_array($product->id_type,[51,33])){
    // Комплект или Спортивный костюм
    $komplect_data = $api->request('getKomplectData',['id_product'=>$product->id_product_pb])->get();
}elseif (in_array($product->id_type,[26])){
    // Кружки
    $images_data = $api->request('getProductImagesData',['id_product'=>$product->id_product_pb])->get();
    if(!empty($images_data)){
        foreach ($images_data as $i_data){
            if($i_data['main_photo'] == 1){
                $dop_colors = $i_data;
                break;
            }
        }
    }
}
?>
<div class="subjectforreplace_item">
    <? if(empty($no_discount)){ ?>
        <?php if($product->discount > 0){?>
            <div class="subjectforreplace_sale"><?=$product->discount?>%</div>
        <?php } ?>
    <?php } ?>
    <div class="<?= empty($cls) ? 'subjectforreplace_box' : $cls ?>">
        <a href="<?=ThumbHelper::productUrl($product)?>" class="subjectforreplace_img">
            <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'330x0'])?>" alt="">
        </a>
        <div class="price">
            <? if(empty($no_discount)){ ?>
                <?php if($product->old_price){ ?>
                    <span><?= number_format($product->old_price,0,' ',' ') ?> <i class="subjectforreplace_icon-rub"></i></span>
                <? } ?>
            <? } ?>
            <?= number_format($product->price,0,' ',' ') ?> <i class="subjectforreplace_icon-rub"></i>
        </div>
        <a href="<?=ThumbHelper::productUrl($product)?>" class="title"><?= $product->caption ?></a>
        <?php if(empty($custom)){?>
            <div class="subjectforreplace_btn_row">
                <?= $this->render('_product_btns',[
                    'product' => $product,
                    'dop_colors' => $dop_colors,
                    'komplect_data' => $komplect_data,
                ]); ?>
            </div>
        <?php } ?>
    </div>
    <?php if(!empty($custom)){?>
        <div class="subjectforreplace_btn_row">
            <?= $this->render('_product_btns',[
                'product' => $product,
                'dop_colors' => $dop_colors,
                'komplect_data' => $komplect_data,
            ]); ?>
        </div>
    <?php } ?>
</div>