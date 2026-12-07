<?php if(!empty($premium_data['PremiumPrice']) && !in_array($product->id_type,$premium_data['PremiumPrice']['exclude'])){ ?>
    <?php
    $dop_types = $premium_data['PremiumPrice']['default'];
    if(in_array($product->id_type,array_keys($premium_data['PremiumPrice']['except']))){
        $dop_types = $premium_data['PremiumPrice']['except'][$product->id_type];
    }
    ?>
    <div class="subjectforreplace_row">
        <div class="subjectforreplace_left_item">
            Ткань
        </div>
        <div class="subjectforreplace_mobil_block subjectforreplace_mobil_select_item">
            <label class="subjectforreplace_select">
                <select class="product_dop_cloth_select">
                    <option value="cloth_1">Обычная</option>
                    <?php foreach ($dop_types as $dop_type => $price){ ?>
                        <?php if($dop_type == 'premium'){ ?>
                            <option value="cloth_2">Премиум</option>
                        <?php } elseif ($dop_type == 'lux'){ ?>
                            <option value="cloth_3">Люкс</option>
                        <?php } elseif ($dop_type == 'sport'){ ?>
                            <option value="cloth_4">Спорт</option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </label>
        </div>
        <div class="subjectforreplace_item">
            <input  class="premium_dop_inp" id="cloth_1" type="radio" name="product[dop]" value="0" data-premium-price="0" checked>
            <label for="cloth_1">Обычная <span>0 <i class="subjectforreplace_icon-rub"></i></span></label>
        </div>
        <?php foreach ($dop_types as $dop_type => $price){ ?>
            <?php if($dop_type == 'premium'){ ?>
                <div class="subjectforreplace_item">
                    <input id="cloth_2" class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                    <label for="cloth_2">Премиум <span>+<?=$price?> <i class="subjectforreplace_icon-rub"></i></span></label>
                </div>
            <?php } elseif ($dop_type == 'lux'){ ?>
                <div class="subjectforreplace_item">
                    <input id="cloth_3" class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                    <label for="cloth_3">Люкс <span>+<?=$price?> <i class="subjectforreplace_icon-rub"></i></span></label>
                </div>
            <?php } elseif ($dop_type == 'sport'){ ?>
                <div class="subjectforreplace_item">
                    <input id="cloth_4" class="premium_dop_inp" type="radio" name="product[dop]" value='<?=json_encode([$dop_type=>$price])?>' data-premium-price="<?=$price?>">
                    <label for="cloth_4">Спорт <span>+<?=$price?> <i class="subjectforreplace_icon-rub"></i></span></label>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
<?php } ?>