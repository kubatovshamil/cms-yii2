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
<div class="row">
    <div class="col-md-12">
        <h1><?= $page->h1 ?></h1>
    </div>
    <div class="col-ma-12">
        <?= $page->content ?>
    </div>
</div>
