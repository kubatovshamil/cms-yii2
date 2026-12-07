<?php
$api = new \app\components\PrintBarApi();
$product_sizes = '';
if(!empty($print_sex['sizes'])){
    if($print_type->{$print_sex['sizes']}){
        $product_sizes = explode(',',$print_type->{$print_sex['sizes']});
    }
}
?>
<?php if(!in_array($product->id_type,[51,33,26])) { ?>
    <?php if($product_sizes){ ?>
        <div class="subjectforreplace_row subjectforreplace_size_row">
            <div class="subjectforreplace_left_item">
                Размер
            </div>
            <div class="subjectforreplace_mobil_block subjectforreplace_mobil_select_item">
                <label class="subjectforreplace_select">
                    <select class="product_size_select">
                        <?php foreach ($product_sizes as $size){ ?>
                            <?php $size = (array) $sizes_arr[$size] ?>
                            <option value="size-<?=$size['id_size']?>" <?=$size['id_size'] == $default_size ? 'selected' : ''?>><?=$size['caption']?></option>
                        <?php } ?>
                    </select>
                </label>
            </div>
            <?php foreach ($product_sizes as $size){?>
                <?php if(isset($sizes_arr[$size])){  ?>
                    <?php $size = (array) $sizes_arr[$size] ?>
                    <div class="subjectforreplace_item">
                        <input
                                id="size-<?=$size['id_size']?>"
                                name="product[id_size]" type="radio"
                                class="product-size"
                                data-caption="<?=$size['caption']?>"
                                value="<?=$size['id_size']?>"
                                <?=$size['id_size'] == $default_size ? 'checked' : ''?>
                        >
                        <label for="size-<?=$size['id_size']?>">
                            <?= $size['caption'] ?>
                            <span>
                                <?php if($product->id_sex){ ?>
                                    <?php if($product->id_sex == 1 && $size['rus_caption_wom']){
                                        echo $size['rus_caption_wom'];
                                    }elseif ($product->id_sex == 2 && $size['rus_caption_men']){
                                        echo $size['rus_caption_men'];
                                    } ?>
                                <?php } ?>
                            </span>
                        </label>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    <?php } else { ?>
        <!-- блок если нет рамеров -->
        <div class="subjectforreplace_row subjectforreplace_size_row">
            <input class="product-size" type="radio" name="product[id_size]" style="display: none;" value="0" checked>
        </div>
    <?php } ?>
<?php } else if($product->id_type == 26){ ?>
    <!--    кружки    -->
<?php } else {
    global $komplect_data;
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
                <div class="subjectforreplace_row subjectforreplace_size_row">
                    <div class="subjectforreplace_left_item">
                        <?= $kd_type->scaption; ?>
                    </div>
                    <div class="subjectforreplace_mobil_block subjectforreplace_mobil_select_item">
                        <label class="subjectforreplace_select">
                            <select class="product_size_select" data-type="<?=$kd['id_type']?>">
                                <?php foreach ($kd_sizes as $size){ ?>
                                    <?php if(isset($sizes_arr[$size])){  ?>
                                        <?php $size = (array) $sizes_arr[$size] ?>
                                        <option value="size-<?=$kd['id_type'].'-'.$size['id_size']?>" <?=$size['id_size'] == $default_size ? 'selected' : ''?>><?=$size['caption']?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </label>
                    </div>
                    <?php foreach ($kd_sizes as $size){ ?>
                        <?php if(isset($sizes_arr[$size])){  ?>
                            <?php $size = (array) $sizes_arr[$size] ?>
                            <div class="subjectforreplace_item">
                                <input
                                        data-komplect="1"
                                        data-type="<?=$kd['id_type']?>"
                                        data-size="<?=$size['id_size']?>"
                                        id="size-<?=$kd['id_type'].'-'.$size['id_size']?>"
                                        name="product[id_size][<?=$kd['id_type']?>]"
                                        type="radio"
                                        class="product-size"
                                        data-caption="<?=$size['caption']?>"
                                        value="<?=$size['id_size']?>"
                                    <?= $size['id_size'] == $default_size ? 'checked' : '' ?>
                                >
                                <label for="size-<?=$kd['id_type'].'-'.$size['id_size']?>">
                                    <?= $size['caption'] ?>
                                    <span>
                                        <?php if($product->id_sex){ ?>
                                            <?php if($product->id_sex == 1 && $size['rus_caption_wom']){
                                                echo $size['rus_caption_wom'];
                                            }elseif ($product->id_sex == 2 && $size['rus_caption_men']){
                                                echo $size['rus_caption_men'];
                                            } ?>
                                        <?php } ?>
                                    </span>
                                </label>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    <?php } ?>
<?php } ?>
