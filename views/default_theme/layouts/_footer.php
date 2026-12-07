<?php
/**
 * @var $theme
 * @var $types_menu app\widgets\TypesMenu
 */
use app\components\PrintBarApi;
$api = new PrintBarApi();
?>
<footer class="subjectforreplace_footer">
    <div class="subjectforreplace_container">
        <div class="subjectforreplace_wrapper">
            <div class="subjectforreplace_col_3">
                <div class="subjectforreplace_logo">
                    <? if($api->getConfig('site_logo')){ ?>
                        <img src="/img/<?= $api->getConfig('site_logo') ?>" alt="">
                    <? }else{?>
                        <?= $api->getConfig('site_name') ?>
                    <? } ?>
                </div>
            </div>
            <div class="subjectforreplace_col_9">
                <?= $types_menu->menu; ?>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_copir">© <?=date('Y')?>, <?= $api->getConfig('site_name') ?></div>
            <ul>
                <? $stat_pages = \app\models\StaticPages::find()->where(['public'=>1])->all(); ?>
                <? if($stat_pages){ ?>
                    <? foreach ($stat_pages as $stat_page){?>
                        <li class="pull-left">
                            <a href="<?= '/'.$stat_page->ident.'/' ?>"><?=$stat_page->title?></a>
                        </li>
                    <? } ?>
                <? } ?>
            </ul>
        </div>
    </div>
</footer>
<div class="subjectforreplace_over"></div>