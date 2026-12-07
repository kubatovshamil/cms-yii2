<?php
/**
 * @var $this \yii\web\View
 * @var $content string
 */
use app\widgets\SideBar;
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use app\models\Types;
use app\components\PrintBarApi;
AppAsset::register($this);
$types = Types::find()->where(['visible'=>1])->orderBy(['sort'=>SORT_ASC])->all();
$api = new PrintBarApi();
$h1 = '';
?>
<?php $this->beginPage() ?>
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
        <? if(in_array(Yii::$app->controller->action->id,['collections','types-collection'])){
             if(!empty(Yii::$app->params['active_collection'])){
                 $description = Yii::$app->params['active_collection']->description ? Yii::$app->params['active_collection']->description : 'Коллекция Принтов '.Yii::$app->params['active_collection']->caption;
                 $keywords = Yii::$app->params['active_collection']->keywords ? Yii::$app->params['active_collection']->keywords : Yii::$app->params['active_collection']->caption;
                 $this->title = Yii::$app->params['active_collection']->title ? Yii::$app->params['active_collection']->title : 'Коллекция Принтов '.Yii::$app->params['active_collection']->caption;
                 $this->registerMetaTag(['name'=>'description','content'=>$description],'description');
                 $this->registerMetaTag(['name'=>'keywords','content'=>$keywords],'keywords');
             }
         } ?>
        <title><?= Html::encode($this->title ? $this->title : strtoupper($api->getConfig('site_name')).' — одежда и аксессуары с принтами') ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha256-eZrrJcwDc/3uDhsdt61sL2oOBY362qM3lon1gyExkL0=" crossorigin="anonymous" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap">
    </head>
    <body>
    <?php $this->beginBody() ?>
    <div class="wrap">
        <!-- Шапка сайта -->
        <?= $this->render('_header_nav',['types'=>$types]) ?>
        <!--/ Шапка сайта -->
        <div class="container main-container">
            <div class="row">
                <div class="col-md-12">
                    <?= Breadcrumbs::widget([
                        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                    ]) ?>
                </div>
            </div>
            <? if(!in_array(Yii::$app->controller->id,['product','cart','page']) && Yii::$app->controller->action->id != 'error' ){ ?>
                <div class="row mb-15">
                    <div class="col-md-3"><span class="text-uppercase h4">Наши коллекции</span></div>
                    <div class="col-md-3">
                        <h1 class="h1_main_title">
                            <? if(in_array(Yii::$app->controller->action->id,['collections','types-collection'])){?>
                                <?php if(Yii::$app->params['active_collection']->h1){?>
                                    <?= Yii::$app->params['active_collection']->h1 ?>
                                <?php }else{ ?>
                                    <?= Yii::$app->params['active_collection']->caption;?>
                                <?php } ?>
                            <? }else{?>
                                <?= $h1 ?>
                            <? } ?>
                        </h1>
                    </div>
                    <!-- Фильтр по каталогу -->
                    <div class="col-md-6">
                        <?= $this->render('_filter_nav',['types'=>$types]) ?>
                    </div>
                    <!--/ Фильтр по каталогу -->
                </div>
                <div class="row">
                    <!-- Сайдбар -->
                    <div class="col-md-3">
                        <?= SideBar::widget() ?>
                    </div>
                    <!--/ Сайдбар -->
                    <div class="col-md-9">
                        <?= $content ?>
                        <div class="row">
                            <div class="col-md-12">
                                <? if(in_array(Yii::$app->controller->action->id,['collections','types-collection'])){?>
                                    <? if(!empty(Yii::$app->params['active_collection'])){ ?>
                                        <? if(Yii::$app->params['active_collection']->h1){ ?>
                                        <!-- <h1 class="title">-->
                                            <?//= Yii::$app->params['active_collection']->h1 ?>
                                        <!--</h1>-->
                                        <? } ?>
                                        <? if(Yii::$app->params['active_collection']->content){ ?>
                                            <div class="p_content"><?= Yii::$app->params['active_collection']->content ?></div>
                                        <? } ?>
                                    <? } ?>
                                <? } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <? }else{ ?>
                <div class="row">
                    <div class="col-md-12">
                        <?= $content ?>
                    </div>
                </div>
            <? } ?>
        </div>
    </div>
    <!-- Подвал сайта (footer) -->
    <footer class="footer">
        <div class="container">
            <ul class="pull-left stat_pages_list">
                <? $stat_pages = \app\models\StaticPages::find()->where(['public'=>1])->all(); ?>
                <? if($stat_pages){ ?>
                    <? foreach ($stat_pages as $stat_page){?>
                        <li class="pull-left">
                            <a href="<?= '/'.$stat_page->ident.'/' ?>"><?=$stat_page->title?></a>
                        </li>
                    <? } ?>
                <? } ?>
            </ul>
            <p class="pull-right"></p>
        </div>
    </footer>
    <!--/ Подвал сайта (footer)-->
    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>