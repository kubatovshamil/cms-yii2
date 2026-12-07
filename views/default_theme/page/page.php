<?php
/**
 *  @var $this \yii\web\View
 *  @var $page \app\models\StaticPages
 */
$this->title = $page->title;
if($page->keywords){
    $this->registerMetaTag(['name'=>'keywords','content'=>$page->keywords],'keywords');
}
if($page->description){
    $this->registerMetaTag(['name'=>'description','content'=>$page->description],'description');
}
?>
<div class="subjectforreplace_container">
    <div class="subjectforreplace_wrapper">
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_col_12">
                <h1><?= $page->h1 ?></h1>
            </div>
        </div>
        <div class="subjectforreplace_row">
            <div class="subjectforreplace_col_12">
                <?= $page->content ?>
            </div>
        </div>
    </div>
</div>