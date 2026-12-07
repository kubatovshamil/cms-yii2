<?php
/**
 * @var $delivery array
 */
?>
<?php if(!empty($delivery)){ ?>
    <div class="subjectforreplace_tab">
        <ul class="subjectforreplace_tab_nav">
            <!--  li active class subjectforreplace_active -->
            <?php $i = 0; foreach ($delivery['prices'] as $type_delivery => $d_data) {?>
                <?php
                    $tab_title = '';
                    if($type_delivery == 'courier'){
                        $tab_title = 'Курьером';
                    }else if($type_delivery == 'pickup'){
                        $tab_title = 'Самовывоз';
                    }
                    $min_price = [];
                    foreach ($d_data as $data_type => $data){
                        if(!empty($data['price_online']) && $data['price_online'] > 0){
                            $min_price[] = $data['price_online'];
                        }
                        if(!empty($data['price_npp']) && $data['price_npp'] > 0){
                            $min_price[] = $data['price_npp'];
                        }
                    }
                    $min_price = !empty($min_price) ? min($min_price) : 0;
                ?>
                <li data-tab="<?= $type_delivery ?>_tab_content" class="<?= $i == 0 ? 'subjectforreplace_active' : '' ?> <?= $type_delivery == 'pickup' ? 'active_map' : '' ?>">
                    <a href="javascript://">
                        <span><?= $tab_title ?></span>
                        <?php if($min_price && $min_price > 0){ ?>
                            от <?= $min_price ?> <i class="subjectforreplace_icon-rub"></i>
                        <?php }else{ ?>
                            Бесплатно
                        <?php } ?>
                    </a>
                </li>
            <?php $i++;} ?>
        </ul>
        <!--    div active class subjectforreplace_active -->
        <?php $post_addr = false; ?>
        <?php $i = 0; foreach ($delivery['prices'] as $type_delivery => $d_data) {?>
            <div id="<?= $type_delivery ?>_tab_content" class="subjectforreplace_tabs_content <?= $i == 0 ? 'subjectforreplace_active' : '' ?> <?= $type_delivery == '' ? '' : '' ?> ">
                <?php if($type_delivery == 'courier'){ ?>
                    <div class="subjectforreplace_input_row">
                        <div class="subjectforreplace_text">Адрес <span>*</span></div>
                        <div class="input-wrapper">
                            <input id="cart-form-address" type="text" name="address" autocomplete="off">
                        </div>
                    </div>
                <?php } ?>
                <?php foreach ($d_data as $data_type => $data){ ?>
                    <?php if($type_delivery == 'pickup' && $data['tkId'] == 3){ ?>
                        <?php if(!$post_addr){ ?>
                            <div class="subjectforreplace_input_row">
                                <div class="subjectforreplace_text">Адрес <span>*</span></div>
                                <div class="input-wrapper">
                                    <input id="cart-form-address" type="text" name="address" autocomplete="off">
                                </div>
                            </div>
                            <?php $post_addr = true; ?>
                        <?php } ?>
                    <?php } ?>
                    <div class="subjectforreplace_input_row subjectforreplace_payment">
                        <div class="subjectforreplace_text"><?= $data['tkTitle'] ?><br><strong><?= $data['dayFull']; ?></strong></div>
                        <div class="subjectforreplace_radio_row">
                            <?php if (isset($data['price_npp'])){ ?>
                                <input id="oplata_npp_<?= $data['id'] ?>"
                                       type="radio"
                                       name="delivery_type"
                                       data-pay="2"
                                       data-price-id="<?= $data['id'] ?>"
                                       data-deliver="<?= $data['integrationCode'] ?>"
                                       data-prime="<?= $data['sebes'] ?>"
                                       data-cost="<?= $data['price_npp']?>"
                                       data-type="<?=$type_delivery?>"
                                       data-tk="<?=$data['tkId']?>"
                                >
                                <label for="oplata_npp_<?= $data['id'] ?>">
                                    <span>Оплата наличными</span>
                                    <?php if($data['price_npp'] > 0){?>
                                        <?= $data['price_npp'] ?> <i class="subjectforreplace_icon-rub"></i>
                                    <?php } else { ?>
                                        Бесплатно
                                    <?php } ?>
                                </label>
                            <?php } ?>
                            <?php if (isset($data['price_online'])) {?>
                                <input id="oplata_online_<?= $data['id'] ?>"
                                       type="radio"
                                       name="delivery_type"
                                       data-pay="1"
                                       data-price-id="<?= $data['id'] ?>"
                                       data-deliver="<?= $data['integrationCode'] ?>"
                                       data-prime="<?= $data['sebes'] ?>"
                                       data-cost="<?= $data['price_online']?>"
                                       data-type="<?=$type_delivery?>"
                                       data-tk="<?=$data['tkId']?>"
                                >
                                <label for="oplata_online_<?= $data['id'] ?>">
                                    <span>Онлайн оплата</span>
                                    <?php if($data['price_online'] > 0){?>
                                        <?= $data['price_online'] ?> <i class="subjectforreplace_icon-rub"></i>
                                    <?php } else { ?>
                                        Бесплатно
                                    <?php } ?>
                                </label>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
                <?php if($type_delivery == 'pickup' && $post_addr == false){ ?>
                    <h3>Пункты самовывоза</h3>
                    <div class="subjectforreplace_search">
                        <input id="search_map_points" type="text" placeholder="Поиск">
                        <button class="subjectforreplace_icon-search"></button>
                    </div>
                    <div class="subjectforreplace_maps">
                        <div id="pickup_map" style="width:100%; height: 400px;"></div>
                    </div>
                <?php } ?>
            </div>
        <?php $i++;} ?>
        <input type="hidden" name="geo_point" value="<?=!empty($delivery['point']['id']) ? $delivery['point']['id'] : ''?>">
    </div>
<?php } ?>