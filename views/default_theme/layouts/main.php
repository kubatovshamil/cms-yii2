<?php
/**
 * @var $this \yii\web\View
 * @var $content string
 */
use yii\helpers\Html;
use app\components\PrintBarApi;
use app\widgets\TypesMenu;
$api = new PrintBarApi();
$types_menu = new TypesMenu();
$types_menu->init();
$this->beginPage();
$theme = Yii::$app->params['theme'];
$h1 = '';
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <?php $this->head() ?>
    <?php if(!empty(Yii::$app->params['seo_meta_tags']) && is_array(Yii::$app->params['seo_meta_tags'])) {
        foreach (Yii::$app->params['seo_meta_tags'] as $tag){
            $this->registerMetaTag(['name'=>$tag['name'],'content'=>$tag['content']],$tag['name']);
            if($tag['name'] == 'title'){
                $this->title = $tag['content'];
            }elseif ($tag['name'] == 'h1') {
                $h1 = $tag['content'];
            }
        }
    } ?>
    <?php if(in_array(Yii::$app->controller->action->id,['collections','types-collection'])){
        if(!empty(Yii::$app->params['active_collection'])){
            $description = Yii::$app->params['active_collection']->description ? Yii::$app->params['active_collection']->description : 'Коллекция Принтов '.Yii::$app->params['active_collection']->caption;
            $keywords = Yii::$app->params['active_collection']->keywords ? Yii::$app->params['active_collection']->keywords : Yii::$app->params['active_collection']->caption;
            $this->title = Yii::$app->params['active_collection']->title ? Yii::$app->params['active_collection']->title : 'Коллекция Принтов '.Yii::$app->params['active_collection']->caption;
            $this->registerMetaTag(['name'=>'description','content'=>$description],'description');
            $this->registerMetaTag(['name'=>'keywords','content'=>$keywords],'keywords');
        }
    } ?>
    <title><?= Html::encode($this->title ? $this->title : strtoupper($api->getConfig('site_name')).' — одежда и аксессуары с принтами') ?></title>
    <link rel="icon" href="/favicon.ico">
    <meta property="og:image" content="/<?= $theme ?>/images/dest/preview.jpg">
    <link rel="stylesheet" href="/<?= $theme ?>/css/app.min.css">
    <link rel="stylesheet" href="/css/custom.css">
</head>
    <body>
        <?php $this->beginBody() ?>
            <?= $this->render('_header',[
                'theme' => $theme,
                'types_menu' => $types_menu,
                'h1' => $h1
            ]); ?>
            <?= $content ?>
            <?= $this->render('_footer',[
                'theme' => $theme,
                'types_menu' => $types_menu,
            ]); ?>
            <?= $this->render('_scripts',[
                'theme' => $theme
            ]); ?>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
