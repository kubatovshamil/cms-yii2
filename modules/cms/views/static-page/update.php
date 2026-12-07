<?php
/**
 * @var $this yii\web\View
 * @var $model app\models\StaticPages
 */
$this->title = 'Редактировать страницу: ' .'#'.$model->id_page;
$this->params['breadcrumbs'][] = ['label' => 'Статические страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => '#'.$model->id_page, 'url' => ['view', 'id' => $model->id_page]];
$this->params['breadcrumbs'][] = 'Редактор';
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title"></h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>
    <!-- /.card-body -->
</div>
