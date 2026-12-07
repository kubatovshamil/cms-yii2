<?php
/* @var $this \yii\web\View */
/* @var $content string */
use app\assets\CmsAsset;
use yii\helpers\Html;
use app\widgets\Breadcrumbs;

CmsAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed pace-primary <?=Yii::$app->controller->action->id == 'login' ? 'login-page' : ''?>">
    <?php $this->beginBody() ?>
        <? if(Yii::$app->controller->action->id != 'login'){ ?>
        <div class="wrapper">
            <!---------------- navbar ---------------->
            <?= $this->render('_navbar') ?>
            <!--/------------ navbar ----------------->
            <!-------- main sidebar container -------->
            <?= $this->render('_main_sidebar') ?>
            <!--/----- main Sidebar container -------->
            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- content-header (Page header) -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1 class="m-0 text-dark"><?= Html::encode($this->title) ?></h1>
                            </div>
                            <div class="col-sm-6">
                                <?= Breadcrumbs::widget([
                                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ content-header -->
                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        <?= $content ?>
                    </div>
                </section>
                <!--/ Main content -->
            </div>
            <!--/ Content Wrapper. Contains page content -->
            <footer class="main-footer">
                <strong>Copyright &copy; <?=date('Y')?> <a href="https://printbar.ru">PRINT BAR</a></strong>
                <div class="float-right d-none d-sm-inline-block">
                    <b>Version</b> 0.0.1
                </div>
            </footer>
        </div>
        <? }else{?>
            <?= $content ?>
        <? } ?>

    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>