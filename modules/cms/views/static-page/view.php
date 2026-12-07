<?php
/**
 * @var $this yii\web\View
 * @var $model app\models\StaticPages
 */
use yii\helpers\Html;
use yii\widgets\DetailView;
$this->title = 'Страница #'.$model->id_page;
$this->params['breadcrumbs'][] = ['label' => 'Статические страницы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Порсмотр</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>
        </div>
    </div>
    <!-- /.card-header -->
    <!-- .card-body -->
    <div class="card-body">
        <div class="row" style="margin-bottom: 15px;">
            <div class="col-md-12">
                <div class="float-right">
                    <?= Html::a('<i class="fas fa-edit mr-1"></i> Редактировать', ['update', 'id' => $model->id_page], ['class' => 'btn btn-primary btn-xs']) ?>
                    <?= Html::a('<i class="fas fa-trash mr-1"></i> Удалить', ['delete', 'id' => $model->id_page], [
                        'class' => 'btn btn-danger btn-xs',
                        'data' => [
                            'confirm' => 'Удалить страницу',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'created_at',
                [
                    'label' => 'Публикация',
                    'value' => function($model){
                        return $model->public ? 'Опубликована' : 'Снята с публикации';
                    }
                ],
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
                'description:ntext',
                [
                    'label' => 'Мета теги',
                    'format' => 'raw',
                    'value' => function($model){
                        $html = '';
                        if($model->meta){
                            $meta_tags = unserialize($model->meta);
                            if(!empty($meta_tags) && is_array($meta_tags)){
                                foreach ($meta_tags as $tag){
                                   $html .= '<code>&lt;meta name="'.$tag['name'].'" content="'.$tag['content'].'"&gt;</code><br>';
                                }
                            }
                        }
                        return $html;
                    }
                ],
                'content:ntext',
            ],
        ]) ?>
    </div>
    <!-- /.card-body -->
</div>
