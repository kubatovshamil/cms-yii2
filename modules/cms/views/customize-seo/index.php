<?php
/**
 * @var $this yii\web\View
 */
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use app\models\SiteSeo;
$this->title = 'Шаблоны СЕО';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Шаблоны</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div id="" class="card-body">
        <?php $form = ActiveForm::begin(['action'=>['store'],'method'=>'post']) ?>
        <fieldset>
            <h5>Шаблон тегов для типов</h5>
            <?php
            $types_data = SiteSeo::getMeta('types');
            ?>
            <hr>
            <div class="form-group">
                <label>Title</label>
                <input class="form-control" name="seo[types][title]" placeholder="" value="<?= $types_data ? $types_data['title'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: Лучшие {$caption} для {$sex} у меня на сайте</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужчин,Женщин,Детей или Мужчин, женщин и детей)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <textarea class="form-control" name="seo[types][keywords]" placeholder="" required><?= $types_data ? $types_data['keywords'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} {$caption},купить {$sex} {$caption}, {$sex} {$caption} с принтом, оригинальные {$sex} {$caption}</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужские,Женские,Детские)
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea class="form-control" name="seo[types][description]" placeholder="" required><?= $types_data ? $types_data['description'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} {$caption} с принтами - купить на сайте {$siteName}. Оригинальные {$sex} {$caption} любых размеров</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужские,Женские,Детские)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>H1</label>
                <input class="form-control" name="seo[types][h1]" placeholder="" value="<?= $types_data ? $types_data['h1'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} {$caption} c принтом</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужские,Женские,Детские)
                    </code>
                </span>
            </div>
            <h5>Шаблон тегов для коллекций</h5>
            <?php
            $collections_data = SiteSeo::getMeta('collections');
            ?>
            <hr>
            <div class="form-group">
                <label>Title</label>
                <input class="form-control" name="seo[collections][title]" placeholder="" value="<?= $collections_data ? $collections_data['title'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} одежда {$caption} - купить на сайте {$siteName}</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название Коллекции.
                        <br>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <textarea class="form-control" name="seo[collections][keywords]" placeholder="" required><?= $collections_data ? $collections_data['keywords'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} одежда {$caption}, купить на сайте {$siteName} с доставкой по Москве и всей России</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название Коллекции.
                        <br>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea class="form-control" name="seo[collections][description]" placeholder="" required><?= $collections_data ? $collections_data['description'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} одежда {$caption}, купить на сайте {$siteName} с доставкой по Москве и всей России.</code>
                    <br>
                    <code>
                        {$caption} - будет проставлятся название Коллекции.
                        <br>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>H1</label>
                <input class="form-control" name="seo[collections][h1]" placeholder="" value="<?= $collections_data ? $collections_data['h1'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} одежда {$caption}</code>
                    <br>
                   <code>
                        {$caption} - будет проставлятся название Коллекции.
                        <br>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>

            <h5>Шаблон тегов для коллекций по типам</h5>
            <?php
            $collections_type_data = SiteSeo::getMeta('collections_type');
            ?>
            <hr>
            <div class="form-group">
                <label>Title</label>
                <input class="form-control" name="seo[collections_type][title]" placeholder="" value="<?= $collections_type_data ? $collections_type_data['title'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$type_caption} {$collection_name} - в магазине {$siteName}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$collection_name} - будет проставлятся название Коллекции.
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <textarea class="form-control" name="seo[collections_type][keywords]" placeholder="" required><?= $collections_type_data ? $collections_type_data['keywords'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: заказать {$type_caption} {$collection_name}, купить {$type_caption} {$collection_name}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$collection_name} - будет проставлятся название Коллекции.
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea class="form-control" name="seo[collections_type][description]" placeholder="" required><?= $collections_type_data ? $collections_type_data['description'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: Купить {$type_caption} {$collection_name} - в магазине {$siteName}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$collection_name} - будет проставлятся название Коллекции.
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>H1</label>
                <input class="form-control" name="seo[collections_type][h1]" placeholder="" value="<?= $collections_type_data ? $collections_type_data['h1'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$type_caption} {$collection_name}</code>
                    <br>
                   <code>
                        {$type_caption} - будет проставлятся название типа. (Футболки,Майки,Худи итд...)
                        <br>
                        {$collection_name} - будет проставлятся название Коллекции.
                    </code>
                </span>
            </div>
            <h5>Шаблон тегов для каталога</h5>
            <?php
            $catalog_data = SiteSeo::getMeta('catalog');
            ?>
            <hr>
            <div class="form-group">
                <label>Title</label>
                <input class="form-control" name="seo[catalog][title]" placeholder="" value="<?= $catalog_data ? $catalog_data['title'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} одежда с крутыми принтами - купить в интернет магазине {$siteName}</code>
                    <br>
                    <code>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <textarea class="form-control" name="seo[catalog][keywords]" placeholder="" required><?= $catalog_data ? $catalog_data['keywords'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} одежда, {$sex} одежда с принтом, крутая {$sex} одежда, оригинальная {$sex} одежда</code>
                    <br>
                    <code>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea class="form-control" name="seo[catalog][description]" placeholder="" required><?= $catalog_data ? $catalog_data['description'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$sex} одежда с крутыми принтами недорого по цене производителя</code>
                    <br>
                    <code>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>H1</label>
                <input class="form-control" name="seo[catalog][h1]" placeholder="" value="<?= $catalog_data ? $catalog_data['h1'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} одежда с принтами</code>
                    <br>
                   <code>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>

            <h5>Шаблон тегов для продуктов</h5>
            <?php
            $product_data = SiteSeo::getMeta('product');
            ?>
            <hr>
            <div class="form-group">
                <label>Title</label>
                <input class="form-control" name="seo[product][title]" placeholder="" value="<?= $product_data ? $product_data['title'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$type_caption} для {$sex} {$print_caption} {$art} - купить на сайте {$siteName}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболка,Майка,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужчин,Женщин,Детей)
                        <br>
                        {$print_caption} - название принта
                        <br>
                        {$art} - артикул принта
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Keywords</label>
                <textarea class="form-control" name="seo[product][keywords]" placeholder="" required><?= $product_data ? $product_data['keywords'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$type_caption} для {$sex}  {$print_caption} {$art},  {$type_caption} для {$sex}  {$print_caption} {$art} на сайте {$siteName}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболка,Майка,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужчин,Женщин,Детей)
                        <br>
                        {$print_caption} - название принта
                        <br>
                        {$art} - артикул принта
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>Meta Description</label>
                <textarea class="form-control" name="seo[product][description]" placeholder="" required><?= $product_data ? $product_data['description'] : '' ?></textarea>
                <span class="help-block">
                    <code>Пример: {$type_caption} для {$sex} {$print_caption} {$art} - заказать на сайте {$siteName}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболка,Майка,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужчин,Женщин,Детей)
                        <br>
                        {$print_caption} - название принта
                        <br>
                        {$art} - артикул принта
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <label>H1</label>
                <input class="form-control" name="seo[product][h1]" placeholder="" value="<?= $product_data ? $product_data['h1'] : '' ?>" required>
                <span class="help-block">
                    <code>Пример: {$sex} {$type_caption} {$print_caption}</code>
                    <br>
                    <code>
                        {$type_caption} - будет проставлятся название типа. (Футболка,Майка,Худи итд...)
                        <br>
                        {$sex} - в зависимости от пола. (Мужская,Женская,Детская)
                        <br>
                        {$print_caption} - название принта
                        <br>
                        {$art} - артикул принта
                        <br>
                        {$siteName} - название сайта
                    </code>
                </span>
            </div>
            <div class="form-group">
                <button class="btn btn-primary">Сохранить</button>
            </div>
        </fieldset>
        <?php ActiveForm::end() ?>
    </div>
</div>
