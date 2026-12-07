<?php
$this->title = 'Шаблоны';
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Шаблон главной страницы и каталога</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div id="accordion">
                    <!-- we are adding the .class so bootstrap.js collapse plugin detects it -->
                    <div class="card card-default">
                        <div class="card-header">
                            <h4 class="card-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse_1" class="" aria-expanded="true">
                                     Шапка сайта (header)
                                </a>
                            </h4>
                        </div>
                        <div id="collapse_1" class="panel-collapse in collapse show" style="">
                            <div class="card-body">
                                <img src="/img/temp-images/10-19-2020-header_template.png" style="width: auto">
                                <blockquote class="quote-secondary">
                                    <p>
                                        Шапка сайта подключается в основном шаблоне приложения <code><?= Yii::getAlias('@app/views/layouts/main.php') ?></code>
                                    </p>
                                    <textarea class="form-control code_view" data-height="100" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_inc_header_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#1 Название и Навигация сайта</h4>
                                    <h5>Название сайта</h5>
                                    <hr>
                                    <p>
                                        Устанавливаем на странице - <a href="/cms/default/" target="_blank">Главная</a>
                                        в поле (Название сайта) и сохраняем настройки.
                                    </p>
                                    <p>
                                        вызывается методом -
                                        <code>
                                            $api->getConfig('site_name')
                                        </code>
                                    </p>
                                    <textarea class="form-control code_view" data-height="150" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_name_doc.txt')) ?></textarea>
                                    <h5 style="margin-top: 15px;">Навигация сайта</h5>
                                    <hr>
                                    <p>
                                        Каталог выводит массив <code>\app\models\Types $types</code> подтвержденных типов - (<a href="javascript://" data-toggle="modal" data-target=".type-image-modal-lg">где стоит галка Видимость</a>) в заданном порядке - (<a href="javascript://" data-toggle="modal" data-target=".type-image-modal-lg">Для сортировки списка</a>)
                                        на странице <a href="/cms/types-and-sizes/" target="_blank">Типы и размеры</a>
                                    </p>
                                    <textarea class="form-control code_view" data-height="650" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_nav_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#2 Корзина</h4>
                                    <p>
                                        Корзину инициализирует класс <?= Yii::getAlias('@app/widgets/Cart.php') ?> <code>\app\widgets\Cart</code> метод <code>init()</code>.
                                    </p>
                                    <textarea class="form-control code_view" data-height="100" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_cart_doc.txt')) ?></textarea>
                                    <p style="margin-top: 1rem">
                                        <code>(new Cart())->init();</code> возвращает <code>html</code> контент кнопки
                                    </p>
                                    <textarea class="form-control code_view" data-height="250" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_cart_html_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <p><code><?php echo Yii::getAlias('@app/views/layouts/_header_nav.php') ?></code></p>
                                    <textarea class="form-control code_view" data-height="800" disabled><?= file_get_contents(Yii::getAlias('@app/views/layouts/_header_nav.php')) ?></textarea>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                    <div class="card card-default">
                        <div class="card-header">
                            <h4 class="card-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse_2" class="" aria-expanded="true">
                                   1 - Сайдбар, 2 - Фильтр, 3 - Продукт
                                </a>
                            </h4>
                        </div>
                        <div id="collapse_2" class="panel-collapse collapse show" style="">
                            <div class="card-body">
                                <img src="/img/temp-images/420bc9ad7a.png">
                                <blockquote class="quote-secondary">
                                    <h4>#1 Сайдбар</h4>
                                    <p>
                                        Подключается как виджет в основном шаблоне приложения <code><?= Yii::getAlias('@app/views/layouts/main.php') ?></code>
                                        <br>
                                        В списке выводятся коллекции и подколлекции котовые помечены галкой (<a href="javascript://" data-toggle="modal" data-target=".collection-image-modal-lg">Показывать в каталоге</a>) и (<a href="javascript://" data-toggle="modal" data-target=".collection-image-modal-lg">сортированы</a>) на странице
                                        <a href="/cms/collections/"" target="_blank">Коллекции</a>
                                    </p>
                                    <textarea class="form-control code_view" data-height="150" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_sidebar_doc.txt')) ?></textarea>
                                    <p style="margin-top: 1rem;">
                                        <code><?=Yii::getAlias('@app/widgets/SideBar.php')?></code>
                                        <br>
                                        <code>use app\widgets\SideBar::widget();</code> возвращает <code>html</code>.
                                    </p>
                                    <textarea class="form-control code_view" data-height="600" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_sidebar_html_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#2 Фильтр</h4>
                                    <p>
                                        Подключается в основном шаблоне приложения <code><?= Yii::getAlias('@app/views/layouts/main.php') ?></code>
                                    </p>
                                    <textarea class="form-control code_view" data-height="150" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_include_filter_doc.txt')) ?></textarea>
                                    <p style="margin-top: 1rem">
                                        Шаблон фильтра <code><?= Yii::getAlias('@app/views/layouts/_filter_nav.php') ?></code>
                                    </p>
                                    <p>
                                        Выбор типа -
                                        <code>\app\models\Types $types</code> выводит массив подтвержденных типов - (<a href="javascript://" data-toggle="modal" data-target=".type-image-modal-lg">где стоит галка Видимость</a>) в заданном порядке - (<a href="javascript://" data-toggle="modal" data-target=".type-image-modal-lg">Для сортировки списка</a>)
                                        на странице <a href="/cms/types-and-sizes/" target="_blank">Типы и размеры</a>
                                    </p>
                                    <p>
                                        Выбор пола -
                                        <code>
                                            (array) $sex_filter_arr = [<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;'products-men'   => 'Мужские',<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;'products-woman' => 'Женские',<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;'products-boy'   =>  'Для Мальчиков',<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;'products-girl'  =>  'Для Девочек'<br>
                                            ];
                                        </code>
                                    </p>
                                    <p>
                                        Выбор сортировки -
                                        <code>
                                            (array) $sort_arr = [<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;'new' => 'По новизне',<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;'hit' => 'По популярности'<br>
                                            ];
                                        </code>
                                    </p>
                                    <textarea class="form-control code_view" data-height="650" disabled><?= file_get_contents(Yii::getAlias('@app/views/layouts/_filter_nav.php')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#3 Продукт</h4>
                                    <p>Шаблон продукта подключается в файле <code><?= Yii::getAlias('@app/views/products/index.php') ?></code></p>
                                    <textarea class="form-control code_view" data-height="250" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_inc_product_thumb_doc.txt')) ?></textarea>
                                    <p style="margin-top: 1rem">
                                        Шаблон продукта <code><?= Yii::getAlias('@app/views/products/_product_thumb.php') ?></code>
                                    </p>
                                    <p>
                                        Переменная продукт -
                                        <code>
                                            $product = app\models\ProductSearch Object (<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[id_print]      => 1093<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[id_product]    => 8998<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[art]           => SSS-401876-msk-1<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[id_type]       => 66<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[id_sex]        => 1<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[m_photo]       => zg0o4eh.jpg<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[price]         => 399<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[old_price]     => 999<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[visible]       => 1<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[is_my_product] => 0<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[is_main_page]  => 0<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[sort]          => 0<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[ident]         => maska-sssr-1093<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[url]           => ''<br>
                                            &nbsp;&nbsp;&nbsp;&nbsp;[id_product_pb] => 2750184<br>
                                            )
                                        </code>
                                    </p>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/views/products/_product_thumb.php')) ?></textarea>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                    <div class="card card-default">
                        <div class="card-header">
                            <h4 class="card-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse_3" class="" aria-expanded="true">
                                    Карточка товара
                                </a>
                            </h4>
                        </div>
                        <div id="collapse_3" class="panel-collapse collapse show" style="">
                            <div class="card-body">
                                <img src="/img/temp-images/1737761dd8.png" style="width: auto">
                                <blockquote class="quote-secondary">
                                    <h4>Карточка продукта</h4>
                                    <p>Шаблон карточки продукта <code><?= Yii::getAlias('@app/views/product/product.php') ?></code></p>
                                    <p>
                                        Переменные шаблона<br>
                                        <code>
                                            app\models\PrintProducts $product<br>
                                            app\models\Prints $print<br>
                                            app\models\Collections $collection<br>
                                            app\models\Types $types<br>
                                            app\models\Sizes $sizes<br>
                                        </code>
                                    </p>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#1 Изображение продукта</h4>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_product_image_block_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#2 Размеры, печать, название, цена, кнопки заказа</h4>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_product_info_block_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#3 Характеристики продукта</h4>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_product_characteristic_block_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#4 Принт на других изделиях</h4>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_product_print_other_block_doc.txt')) ?></textarea>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <h4>#5 Блок - Рекомендуем</h4>
                                    <textarea class="form-control code_view" data-height="550" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_product_recommend_block_doc.txt')) ?></textarea>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                    <div class="card card-default">
                        <div class="card-header">
                            <h4 class="card-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse_4" class="" aria-expanded="true">
                                    Подвал сайта (footer)
                                </a>
                            </h4>
                        </div>
                        <div id="collapse_4" class="panel-collapse collapse show" style="">
                            <div class="card-body">
                                <blockquote class="quote-secondary">
                                    <h4>Подвал (footer)</h4>
                                    <p>Подключается в основном шаблоне приложения <code><?= Yii::getAlias('@app/views/layouts/main.php') ?></code></p>
                                    <p>
                                        Переменные шаблона<br>
                                        <code>
                                            app\models\StaticPages $stat_pages<br>
                                        </code>
                                    </p>
                                    <p>
                                        Выводит список страниц которые опубликованы на странице <a href="/cms/static-page/" target="_blank">Статические страницы</a>
                                    </p>
                                </blockquote>
                                <blockquote class="quote-secondary">
                                    <textarea class="form-control code_view" data-height="450" disabled><?= file_get_contents(Yii::getAlias('@app/web/docs/site_footer_doc.txt')) ?></textarea>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade type-image-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/img/temp-images/2eb665145c.png" style="width: 100%">
            </div>
        </div>
    </div>
</div>
<div class="modal fade collection-image-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="/img/temp-images/1cc40713cc.png" style="width: 100%">
            </div>
        </div>
    </div>
</div>
<?php
$this->registerCssFile('/plugins/codemirror/lib/codemirror.css');
$this->registerCssFile('/plugins/codemirror/theme/darcula.css');
$this->registerJsFile('/plugins/codemirror/lib/codemirror.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/php/php.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/htmlmixed/htmlmixed.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/css/css.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/javascript/javascript.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/clike/clike.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
$this->registerJsFile('/plugins/codemirror/mode/xml/xml.js',[
    'depends' => [
        \yii\web\JqueryAsset::class
    ]
]);
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('.code_view').each(function () {
            var editor = CodeMirror.fromTextArea($(this)[0], {
                lineNumbers: true,
                matchBrackets: true,
                mode: "application/x-httpd-php",
                indentUnit: 4,
                indentWithTabs: true,
                enterMode: "keep",
                tabMode: "shift",
                readOnly: true
            });
            editor.setOption("theme", 'darcula');
            editor.setSize('100%',$(this).data('height'));
        });
    });
</script>
