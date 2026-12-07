<?php
/**
 * @var $product
 * @var $sex
 * @var $print
 * @var $theme
 * @var $manage_price
 */
use app\components\ThumbHelper;
$other_sex = \app\models\PrintProducts::find()->where([
    'id_print' => $product->id_print,
    'id_sex'  => ['1','2'],
    'id_type' => $product->id_type
])->all();
$other_sex_arr = [];
if($other_sex){
    foreach ($other_sex as $other){
        $other_sex_arr[$other->id_sex] = $other;
    }
}
?>
<div class="subjectforreplace_tab_nav">
    <ul>
        <?php if($other_sex){ ?>
            <?php $sex = !$sex ? 'men' : $sex; ?>
            <?php if(isset($other_sex_arr[2])){ ?>
                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[2]->id_type) ?>
                <li class="<?= $sex && $sex === 'men' ? 'subjectforreplace_active' : '' ?>">
                    <a href="/product/men/<?= $other_sex_arr[2]->url ? $other_sex_arr[2]->url : $other_sex_arr[2]->ident ?>/">Мужчинам</a>
                </li>
            <?php } ?>
            <?php if(isset($other_sex_arr[1])){ ?>
                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[1]->id_type) ?>
                <li class="<?= $sex && $sex === 'woman' ? 'subjectforreplace_active' : '' ?>">
                    <a href="/product/woman/<?= $other_sex_arr[1]->url ? $other_sex_arr[1]->url : $other_sex_arr[1]->ident ?>/">Женщинам</a>
                </li>
            <?php } ?>
            <?php if(isset($other_sex_arr[2]) && $print->is18plus == 0){ ?>
                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[2]->id_type) ?>
                <?php if($o_s->children_sizes){ ?>
                    <li class="<?= $sex && $sex === 'boy' ? 'subjectforreplace_active' : '' ?>">
                        <a href="/product/boy/<?= $other_sex_arr[2]->url ? $other_sex_arr[2]->url : $other_sex_arr[2]->ident ?>/">Мальчикам</a>
                    </li>
                <?php } ?>
            <?php } ?>
            <?php if(isset($other_sex_arr[1]) && $print->is18plus == 0){ ?>
                <?php $o_s = ThumbHelper::getType($types,$other_sex_arr[1]->id_type) ?>
                <?php if($o_s->children_sizes){ ?>
                    <li class="<?= $sex && $sex === 'girl' ? 'subjectforreplace_active' : '' ?>">
                        <a href="/product/girl/<?= $other_sex_arr[1]->url ? $other_sex_arr[1]->url : $other_sex_arr[1]->ident ?>/">Девочкам</a>
                    </li>
                <?php } ?>
            <?php } ?>
        <?php } ?>
    </ul>
</div>
<?php
    $sex_str_arr = [
        'boy' => 2,
        'men' => 2,
        'girl' => 1,
        'woman' => 1
    ];
    $other_types = \app\models\PrintProducts::find()->where([
        'id_print' => $print->id_print,
        'id_sex' => $sex && in_array($sex,array_keys($sex_str_arr)) ? [$sex_str_arr[$sex],'0'] : ['1','2','0']
    ])->groupBy(['id_type'])->all();
?>
<?php if($other_types){ ?>
<div class="subjectforreplace_tab_content">
    <div class="subjectforreplace_car_4_items owl-carousel">
        <?php foreach ($other_types as $other_type){ ?>
            <?php $other_type = $manage_price->getProductPrice($other_type) ?>
            <a href="<?=ThumbHelper::productUrl($other_type)?>" class="subjectforreplace_item <?= $other_type->id_type == $product->id_type ? 'active' : '' ?>">
                <span class="subjectforreplace_img">
                    <img src="<?= ThumbHelper::thumb(['image'=>$other_type->m_photo,'size'=>'330x0'])?>" alt="">
                </span>
                <span class="subjectforreplace_title">
                    <?php
                        $o_t = ThumbHelper::getType($types,$other_type->id_type);
                        echo $other_type->title ?  $other_type->title : $o_t['scaption'].' '.$print->caption;
                    ?>
                </span>
                <span class="subjectforreplace_price">
                    <?= number_format($other_type->price,0,' ',' ') ?> <i class="subjectforreplace_icon-rub"></i>
                </span>
            </a>
        <?php } ?>
    </div>
</div>
<?php } ?>