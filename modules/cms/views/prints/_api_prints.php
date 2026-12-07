<?
/**
 * @var $api_types array
 * @var $api_collections array
 * @var $api_types array
 * @var $sex_list array
 * @var $products_db array
 * @var $prints_db array
 */
use app\components\Helper;
use app\models\PrintProducts;
use app\models\Prints;
use app\models\SexList;
use app\models\Collections;
use app\models\Types;
use yii\helpers\ArrayHelper;

$api_collections = Collections::getPbCollections();
$api_types = Types::getPbTypes();
$products_db = PrintProducts::find()->select(['id_product_pb'])->asArray()->all();
$products_db = $products_db ? ArrayHelper::map($products_db,'id_product_pb','id_product_pb') : [];
$prints_db = Prints::find()->select(['id_print_pb'])->asArray()->all();
$prints_db = $prints_db ? ArrayHelper::map($prints_db,'id_print_pb','id_print_pb') : [];
?>
<?php if(!empty($data['items'])){ ?>
<ul id="filter-prints-list" class="prints-list todo-list border-top">
    <?php foreach ($data['items'] as $item){?>
        <li id="id_pb_print_<?= $item['id_print'] ?>" class="print-item border">
            <form>
                <span class="text">Сохраить все продукты: </span>
                <div  class="icheck-primary d-inline ml-2">
                    <input class="save_print" type="checkbox" name="id_print" value="<?= $item['id_print'] ?>" id="api_print_check_<?= $item['id_print'] ?>" <?= isset($prints_db[$item['id_print']]) ? 'checked' : '' ?>>
                    <label for="api_print_check_<?= $item['id_print'] ?>"></label>
                </div>
                <span class="text"><?= $item['caption'] ?></span>
                <small class="float-right">Артикул: <?=$item['art']?></small>
                <input type="hidden" name="print_data" value='<?= json_encode($item) ?>'>
                <input type="hidden" name="<?= Yii::$app->request->csrfParam; ?>" value="<?= Yii::$app->request->csrfToken; ?>"/>
                <input type="hidden" name="action" value="save_print">
            </form>
            <div id="products-list-<?=$item['id_print']?>" class="row product-list users-list clearfix border-top mt-2">
                <? if(!empty($item['products'])){ ?>
                    <? foreach ($item['products'] as $prod){?>
                        <div class="item col-md-2">
                            <form>
                                <img src="<?= Helper::thumb(['image'=>$prod['m_photo'],'size'=>'220x0']) ?>" alt="">
                                <a class="users-list-name" href="javascript:void(0)"><?= SexList::shortName($prod['id_sex']) ?> <?=$api_types[$prod['id_type']]['scaption'] ? $api_types[$prod['id_type']]['scaption'] : $api_types[$prod['id_type']]['caption']?></a>
                                <div class="event-wrap">
                                    <div class="icheck-primary d-inline ml-2">
                                        <input class="save_print_product" type="checkbox" name="products[]" value="<?= $prod['id_product'] ?>" id="api_prod_check_<?= $prod['id_product'].'_'.$prod['art'] ?>" <?= isset($products_db[$prod['id_product']]) ? 'checked' : '' ?>>
                                        <label for="api_prod_check_<?= $prod['id_product'].'_'.$prod['art'] ?>"></label>
                                    </div>
                                </div>
                                <span id="api_prod_save_<?= $prod['id_product'].'_'.$prod['art'] ?>" class="saved text-green <?= isset($products_db[$prod['id_product']]) ? '' : 'hidden' ?>">
                                    <i class="fas fa-check"></i>
                                </span>
                                <input type="hidden" name="product_data" value='<?= json_encode($prod) ?>'>
                                <input type="hidden" name="print_data" value='<?= json_encode([
                                    'id_print' => $item['id_print'],
                                    'date' => $item['date'],
                                    'caption' => $item['caption'],
                                    'dop_caption' =>$item['dop_caption'],
                                    'art' => $item['art'],
                                    'id_collection' => $item['id_collection'],
                                    'id_parent_collection' => $item['id_parent_collection'],
                                    'is18plus' => $item['is18plus']
                                ]); ?>'>
                                <input type="hidden" name="<?= \Yii::$app->request->csrfParam; ?>" value="<?= \Yii::$app->request->csrfToken; ?>" />
                            </form>
                        </div>
                    <? } ?>
                <? } ?>
            </div>
        </li>
    <?php } ?>
</ul>
<?php } else {?>

<? } ?>

