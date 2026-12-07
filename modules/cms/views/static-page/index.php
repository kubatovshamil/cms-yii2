<?php
/**
 * @var $this yii\web\View
 * @var $searchModel app\models\StaticPagesSearch
 * @var $dataProvider yii\data\ActiveDataProvider
 */
use yii\helpers\Html;
use yii\grid\GridView;
$this->title = 'Статические страницы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <?= Html::a('Создать страницу', ['create'], ['class' => 'btn btn-success float-right']) ?>
    </div>
</div>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Список страниц</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            //'filterModel' => $searchModel,
            'columns' => [
                //['class' => 'yii\grid\SerialColumn'],
                //'id_page',
                'title',
                [
                    'label' => 'url',
                    'format' => 'raw',
                    'value' => function($model){
                        return '<a href="/'.$model->ident.'/'.'" target="_blank">'.$model->url.'</a>';
                    }
                ],
                'h1',
                'keywords:ntext',
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function($url, $model, $key) {
                            return Html::a('<i class="fa fa-info mr-1"></i> просмотр',$url,[
                                    'class' => 'btn btn-primary btn-xs'
                            ]);
                        },
                        'update' => function($url, $model, $key) {
                            return Html::a('<i class="fas fa-edit mr-1"></i> редактировать',$url,[
                                'class' => 'btn btn-success btn-xs'
                            ]);
                        },
                        'delete' => function($url, $model, $key) {
                            return Html::a('<i class="fas fa-trash mr-1"></i> удалить',$url,[
                                'class' => 'btn btn-danger btn-xs',
                                'data' => [
                                    'confirm' => 'Удалить страницу.',
                                    'method' => 'post',
                                ],
                            ]);
                        }
                    ]
                ],
            ],
        ]); ?>
    </div>
    <!-- /.card-body -->
</div>
