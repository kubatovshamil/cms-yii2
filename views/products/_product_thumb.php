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
<div class="col-md-3 mb-15">
    <div class="thumbnail">
        <a href="<?=ThumbHelper::productUrl($product)?>">
            <img src="<?= ThumbHelper::thumb(['image'=>$product->m_photo,'size'=>'220x0'])?>">
            <div class="price-block">
                <?php if($product->old_price){ ?>
                    <span class="price price-old"><?= number_format($product->old_price,0,' ',' ') ?> ₽</span>
                <? } ?>
                <span class="price"><?= number_format($product->price,0,' ',' ') ?> ₽</span>
            </div>
            <div class="title-block">
                <div class="p-title"><?= $product->caption ?></div>
            </div>
        </a>
        <div class="card-block">
            <button type="button" class="btn btn-danger btn-block js-btn-oneClick"
                    data-id="<?=$product->id_product?>"
                    data-type="<?=$product->id_type?>"
                    data-sex="<?=$product->id_sex?>"
                    data-size=""
                    data-dop="0"
                    data-hd="0"
                    data-dop_color='<?= $dop_colors ? json_encode([
                        'name'=>($dop_colors['type'] == 6 ? 'Внутренний '.$dop_colors['color_name'] : $dop_colors['color_name']),
                        'type'=>'2',
                        'cost'=>'0',
                        'color'=>$dop_colors['color_name'],
                        'color_type'=>$dop_colors['type']
                    ]) : ''?>'
                    data-komplect="<?= $komplect_data ? 1 : 0 ?>"
                    data-komplect_data='<?= $komplect_data ? json_encode($komplect_data) : '' ?>'
            >
                <i class="fa fa-hand-o-up" aria-hidden="true"></i> Заказать в 1 клик
            </button>
        </div>
    </div>
</div>