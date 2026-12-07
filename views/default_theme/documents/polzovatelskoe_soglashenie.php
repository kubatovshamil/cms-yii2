<?php
/**
 *  @var $this \yii\web\View
 */
use app\components\PrintBarApi;
$this->title = 'Пользовательское соглашение';
$api = new PrintBarApi();
$page = $api->request('getStaticPage',['ident'=>'polzovatelskoe-soglashenie'])->get();
?>
<div class="subjectforreplace_container">
    <div class="subjectforreplace_wrapper">
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_col_12">
                <h1><?= $this->title ?></h1>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_col_12">
                <?php if(!empty($page) && isset($page['text'])){?>
                    <?= $page['text'] ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>