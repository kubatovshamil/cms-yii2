<?
/**
 * @var $delivery array
 */
?>
<? if(!empty($delivery)){?>
    <? foreach ($delivery['prices'] as $type_delivery => $d_data) {?>
        <? foreach ($d_data as $data_type => $data){ ?>
            <div class="row block_mb">
                <div class="col-md-6">
                    <div class="image">
                        <? if ($data['tkCodeSimilar'] == 'drhl') {?>
                            <img class="deliver_ico" src="https://printbar.ru/images/themes/default/drhl.png" style="max-width:60px; width: auto; height: auto; background: none; margin-top: 5px;">
                        <?} elseif ($data['tkCodeSimilar'] == 'alemtat'){?>
                            <img class="deliver_ico" src="https://printbar.ru/images/themes/default/alemtat.jpg" style="max-height: 30px;width: auto;height: auto;background: none;margin-top: 15px;">
                        <?} elseif ($data['tkCodeSimilar'] == 'pyterochka') { ?>
                            <img class="deliver_ico" src="https://printbar.ru/images/themes/default/pyterochka.png" style="max-height:50px; width: auto; height: auto; background: none; margin-top: 5px;">
                        <?} else {?>
                            <span class="deliver_ico <?= $data['tkCodeSimilar'] == 'pochta' ? 'pr' : $data['tkCodeSimilar'] ?>"></span>
                        <? } ?>
                    </div>
                    <div class="dost_description">
                        <h3>
                            <?
                                if ($data['tkCodeSimilar'] == 'pb'){
                                    echo $data['tarifTitle'];
                                } elseif ($type_delivery == 'courier'){
                                    echo 'До двери';
                                } else {
                                    echo 'До склада';
                                }
                            ?>
                        </h3>
                        <a href="#" class="show-win-text" data-text="<?= $data['description']?>">Подробнее</a>
                        <span class="deliver_days"><?= $data['dayFull'] ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="btn-group btn-block">
                        <? if(isset($data['price_online'])){?>
                        <label class="btn delivery-type <?= $data_type != 'courier' ? 'delivery__block': ''?>" <? if($data_type != 'courier' && $data['tkCodeSimilar'] != 'pochta'){ ?> data-samo="samo_<?=$data['tkCodeSimilar']?>"<?}?>>
                            <input type="radio"
                                   name="delivery_type"
                                   <?= ($data['id'] == $delivery['recommended_id']) ? 'checked' : ''?>
                                   data-pay="1"
                                   data-price-id="<?= $data['id'] ?>"
                                   data-deliver="<?= $data['integrationCode'] ?>"
                                   data-prime="<?= $data['sebes'] ?>"
                                   data-cost="<?= isset($data['price_online']) ? $data['price_online'] : 0 ?>"
                                   data-type="<?=$type_delivery?>"
                                   data-tk="<?=$data['tkId']?>"
                            >
                            <span class="wrap-span">
                                <span class="delivery-type__text">
                                        <? if ($data['price_online']) {?>
                                            Онлайн
                                            <span>
                                                <?= $data['price_online'] ?>
                                                <? if($data['currency'] == 'RUB'){
                                                    echo 'руб.';
                                                } elseif ($data['currency'] == 'KZT') {
                                                    echo 'тг.';
                                                }?>
                                            </span>
                                        <? } else { ?>
                                            <span class="oneline">Бесплатно</span>
                                        <? } ?>
                                </span>
                            </span>
                        </label>
                        <? } ?>
                        <? if (isset($data['price_npp'])){ ?>
                            <label class="btn delivery-type <?= $data_type != 'courier' ? 'delivery__block' : '' ?>" <? if ($data_type != 'courier'  && $data['tkCodeSimilar'] != 'pochta') { ?> data-samo="samo_<?= $data['tkCodeSimilar'] ?>" <? } ?>>
                                <input type="radio"
                                       name="delivery_type"
                                       data-pay="2"
                                       data-price-id="<?= $data['id'] ?>"
                                       data-deliver="<?= $data['integrationCode'] ?>"
                                       data-prime="<?= $data['sebes'] ?>"
                                       data-cost="<?= isset($data['price_npp']) ? $data['price_npp'] : 0 ?>"
                                       data-type="<?=$type_delivery?>"
                                       data-tk="<?=$data['tkId']?>"
                                >
                                <span class="wrap-span">
                                    <span class="delivery-type__text">
                                        <? if($data['price_npp']){ ?>
                                            Наличными
                                            <span>
                                                <?= $data['price_npp'] ?>
                                                <? if($data['currency'] == 'RUB'){
                                                    echo 'руб.';
                                                } elseif ($data['currency'] == 'KZT') {
                                                    echo 'тг.';
                                                }?>
                                            </span>
                                        <? } else { ?>
                                            <span class="oneline">Бесплатно</span>
                                        <? } ?>
                                    </span>
                                </span>
                            </label>
                        <? } ?>
                    </div>
                </div>
            </div>
        <? } ?>
    <? } ?>
    <div id="pickup_addresses" class="row hidden">
        <div class="col-md-12 mt-15">
            <label class="span_title">Пункт выдачи заказа <span class="color-red">*</span></label>
        </div>
        <div class="col-md-12">
            <ul></ul>
        </div>
    </div>
    <input type="hidden" name="geo_point" value="<?=!empty($delivery['point']['id']) ? $delivery['point']['id'] : ''?>">
<? } ?>
