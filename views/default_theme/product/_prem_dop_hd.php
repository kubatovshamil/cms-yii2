<?php if(!empty($premium_data['HDPrice']) && !in_array($product->id_type,$premium_data['HDPrice']['exclude'])){ ?>
    <div class="subjectforreplace_row">
        <div class="subjectforreplace_left_item">
            Качество <div class="subjectforreplace_s"><div class="info">Печать с высоким разрешением до 720 dpi в 4 прохода <br> Изображение получается ярким и контрастным с насыщенными цветами.</div></div>
        </div>
        <div class="subjectforreplace_mobil_block subjectforreplace_mobil_select_item">
            <label class="subjectforreplace_select">
                <select class="product_dop_hd_select">
                    <option value="quality_1">SD печать</option>
                    <option value="quality_2">HD печать</option>
                    <option value="quality_3">Ultra HD</option>
                </select>
            </label>
        </div>
        <div class="subjectforreplace_item">
            <input id="quality_1" class="product_hd_inp" type="radio" name="product[HD]" value="0" data-hd-price="0" checked>
            <label for="quality_1">SD печать <span>0 <i class="subjectforreplace_icon-rub"></i></span></label>
        </div>
        <div class="subjectforreplace_item">
            <!--
            Печать с высоким разрешением до 1080 dpi в 8 проходов<br>
            Изображение очень яркое, отличается повышенной контрастностью. Качество печати сравнимо с фотопечатью и позволяет различать полутона на ткани.
            -->
            <input id="quality_2" class="product_hd_inp" type="radio" name="product[HD]" value='<?=json_encode(['HD'=>$premium_data['HDPrice']['default']['hd']])?>' data-hd-price="<?= $premium_data['HDPrice']['default']['hd'] ?>">
            <label for="quality_2">HD печать <span>+<?= $premium_data['HDPrice']['default']['hd'] ?> <i class="subjectforreplace_icon-rub"></i></span></label>
        </div>
        <div class="subjectforreplace_item">
            <!--
            Печать с самым высоким разрешением до 1440 dpi в 12 проходов.<br>
            Максимальная яркость и контрастность изображения.
            -->
            <input id="quality_3" class="product_hd_inp" type="radio" name="product[HD]" value='<?=json_encode(['UHD'=>$premium_data['HDPrice']['default']['uhd']])?>' data-hd-price="<?= $premium_data['HDPrice']['default']['uhd'] ?>">
            <label for="quality_3">Ultra HD <span>+<?= $premium_data['HDPrice']['default']['uhd'] ?> <i class="subjectforreplace_icon-rub"></i></span></label>
        </div>
    </div>
<?php } ?>



