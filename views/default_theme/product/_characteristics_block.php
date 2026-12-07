<?php
/**
 * @var $product
 */
use app\models\Characteristics;
use app\models\CharacteristicsType;
?>
<div class="subjectforreplace_product_text">
    <?php if($product->id_type == 26){ ?>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Тип изделия</div>
            <div class="subjectforreplace_item">
                <p>Кружка 3D</p>
                <p>Классическая керамическая кружка с принтом, для повседневного использования - это стильный, красивый и оригинальный подарок для себя и друзей на любой праздник или даже без повода!</p>
                <p>Белая внутри, с цветным ободком по краю и цветной ручкой на выбор.</p>
                <p>Благодаря большому количеству цветовых решений, вы сможете гармонично подобрать цветовое оформление, соответствующее Вашему принту и вкусу в целом, создав гармоничную композицию, которая будет радовать вас своей оригинальностью.</p>
                <p>Наши кружки отлично выдерживают высокие температуры различных напитков.</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Объём</div>
            <div class="subjectforreplace_item">
                <p>300 мл</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Высота кружки</div>
            <div class="subjectforreplace_item">
                <p>95 мм</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Внешний диаметр</div>
            <div class="subjectforreplace_item">
                <p>83 мм</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Правила ухода</div>
            <div class="subjectforreplace_item">
                <p>Изображение наносится сублимационным методом. Рисунок на кружке сохранится надолго при соблюдении правил эксплуатации:<p>
                <p>1) Не допускается чистка абразивными материалами (металлические щетки и т.п.)</p>
                <p>2) Мойте кружку вручную, избегайте использования посудомоечных машин</p>
            </div>
        </div>
    <?php } else if(in_array($product->id_type,[51,33])) { ?>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Качество</div>
            <div class="subjectforreplace_item">
                <p>Экологичная HD печать</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Принт</div>
            <div class="subjectforreplace_item">
                <p>Выдерживает неограниченное количество стирок</p>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_left_item">Производство</div>
            <div class="subjectforreplace_item">
                <p>48 часов</p>
            </div>
        </div>
    <?php } else { ?>
        <?php
        $characteristics = Characteristics::find()
            ->select([
                CharacteristicsType::tableName().'.title',
                CharacteristicsType::tableName().'.ident',
                CharacteristicsType::tableName().'.description',
                CharacteristicsType::tableName().'.is_array',
            ])
            ->leftJoin(CharacteristicsType::tableName(),Characteristics::tableName().'.id_characteristics_type='.CharacteristicsType::tableName().'.id')
            ->where(['id_type'=>$product->id_type,'active'=>1])
            ->orderBy([CharacteristicsType::tableName().'.sort'=>SORT_ASC])
            ->asArray()
            ->all();
        ?>
        <?php if ($characteristics) { ?>
            <?php foreach ($characteristics as $characteristic){ ?>
                <?php if(!empty($characteristic['description'])){ ?>
                    <?php if($characteristic['description'] && !$characteristic['is_array']){ ?>
                        <div class="subjectforreplace_row">
                            <div class="subjectforreplace_left_item"><?= $characteristic['title'] ?></div>
                            <div class="subjectforreplace_item">
                                <p><?= $characteristic['description'] ?></p>
                            </div>
                        </div>
                    <?php } else { ?>
                        <?php //$params_arr = unserialize($characteristic['description']); ?>
                    <?php } ?>
                <?php } ?>
            <?php } ?>
        <?php }else{ ?>
            <div class="subjectforreplace_row">
                <div class="subjectforreplace_left_item">Ткань</div>
                <div class="subjectforreplace_item">
                    <p>Интерлок, 135-140 гр/кв.м</p>
                </div>
            </div>
            <div class="subjectforreplace_row">
                <div class="subjectforreplace_left_item">Описание ткани</div>
                <div class="subjectforreplace_item">
                    <p>Микрофибра (интерлок 135-140 гр/кв.м)– трикотажное полотно, позволяющее коже дышать и поддерживать комфортный микроклимат.</p>
                    <p>Микрофибра – это текстильный материал двадцать первого века, способный кардинально перевернуть традиционные представления об одежде. Благодаря химической и световой устойчивости, футболка из экологически чистого сверхтонкого микроволокна крайне практична, а также обладает высокими потребительскими свойствами. Микрофибра – дышащая ткань. Воздухопроницаемость обеспечивается малым сечением нити. Из-за особых свойств микрофибры одежда из нее всесезонна: летом она не впитывает влагу, а зимой отлично сохраняет тепло. Структура волокна делает ткань приятной для тела. Вещи из микрофибры дают возможность чувствовать себя очень свободно и естественно.</p>
                </div>
            </div>
            <div class="subjectforreplace_row">
                <div class="subjectforreplace_left_item">Состав</div>
                <div class="subjectforreplace_item">
                    <p>100% микрофибра</p>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>