<?php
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

$my_collections = Collections::getMyCollections();
$api_types = Types::getPbTypes();

if(Yii::$app->request->get('id_my_collection')){
    $products_db = PrintProducts::getPrintProductsInPrintBar($data['products'],1);
}else{
    $prods = !empty($data['products']) ? $data['products'] : [];
    $products_db = PrintProducts::getPrintProductsInPrintBar($prods,0);
}
$products_db = $products_db ? ArrayHelper::map($products_db,'id_product_pb','id_product_pb') : [];
?>
<div class="row mt-3">
    <!--    <div class="col-md-2">-->
    <!--        <h3 class="card-title" style="line-height: 30px;">Продукты <small>&copy;printbar</small></h3>-->
    <!--    </div>-->
    <div class="col-md-12">
        <div class="mr-1 float-left">
            <select id="my_collections_list_select" class="selectpicker form-control" title="Мои Коллекции" data-width="300px" data-style="btn-default btn-sm">
                <option value="">Мои Коллекции</option>
                <? if($my_collections){ ?>
                    <? foreach ($my_collections as $my_collection){ ?>
                        <option value="<?=$my_collection['id_collection']?>" <?=Yii::$app->request->get('id_my_collection') == $my_collection['id_collection'] ? 'selected' : ''?> >Сохранить в &ldquo;<?=$my_collection['caption']?>&rdquo;</option>
                    <?}?>
                <? } ?>
            </select>
        </div>
        <button class="checked_all btn btn-sm btn-primary">Выбрать все на странице</button>
        <button class="unchecked_all btn btn-sm bg-gradient-warning">Снять все на странице</button>
        <button class="save_checked btn btn-sm btn-success">Сохранить</button>
        <button class="save_all_prints btn btn-sm bg-gradient-secondary">Сохранить всю выборку (<?= !empty($data['products_count']) ? $data['products_count'] : 0 ?>) шт.</button>
    </div>
</div>
<div class="row">
    <div class="col-md-12 mt-2">
        <p style="margin: 0;">
            При загрузке продуктов коллекции загружаются атоматически и видны в каталоге.<br>
            При нажатии кнопки - <b>Сохранить всю выборку</b> процесс загрузки может быть <b>долговременным</b>.<br>
            Для вывода продуктов на главную страницу перейдите в раздел - <a href="/cms/products/">Продукты</a> выберите нужные вам продукты и нажмите на кнопку - <b>На главную</b>
        </p>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <hr>
    </div>
</div>
<div class="row product-list users-list clearfix mt-2">
<? if(!empty($data['products'])){?>
    <? foreach ($data['products'] as $product){ ?>
        <? $product['caption'] = str_replace(['"',"'","`"],'',$product['caption']); ?>
        <div class="item col-md-2">
            <form>
                <img src="<?= Helper::thumb(['image'=>$product['m_photo'],'size'=>'220x0']) ?>" alt="">
                <a class="users-list-name" href="javascript:void(0)">
                    <?= SexList::shortName($product['id_sex']) ?> <?=!empty($api_types[$product['id_type']]['scaption']) ? $api_types[$product['id_type']]['scaption'] : ''?>
                    <br>
                    <?= $product['caption'] ?>
                </a>
                <a class="users-list-name">арт.: <?= $product['prod_art'] ?></a>
                <div class="event-wrap">
                    <div class="icheck-primary d-inline ml-2">
                        <input class="save_print_product" type="checkbox" name="products[]" value='<?= json_encode($product) ?>' id="api_prod_check_<?= $product['id_product']?>" <?// isset($products_db[$product['id_product']]) ? 'checked' : '' ?>>
                        <label for="api_prod_check_<?= $product['id_product'] ?>"></label>
                    </div>
                </div>
                <span id="api_prod_save_<?= $product['id_product'] ?>" class="saved text-green <?= isset($products_db[$product['id_product']]) ? '' : 'hidden' ?>">
                    <i class="fas fa-check"></i>
                </span>
                <input type="hidden" name="<?= \Yii::$app->request->csrfParam; ?>" value="<?= \Yii::$app->request->csrfToken; ?>" />
            </form>
        </div>
    <? } ?>
<?}?>
</div>

