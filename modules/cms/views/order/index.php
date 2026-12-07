<?php
/**
 * @var $this yii\web\View
 * @var $searchModel app\models\OrderSearch
 * @var $dataProvider yii\data\ActiveDataProvider
 */
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Orders;
use app\models\OrderStatus;
$this->title = 'Заказы';
$this->params['breadcrumbs'][] = $this->title;
$status_list = OrderStatus::getList();
?>
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-default-dark">
            Статусы заказов обновляются каждый час.
            <? if(Yii::$app->cache->exists('update_orders_status')){ ?>
                Следующее обновление будет - <b><?= date('Y-m-d H:i:s',strtotime('+1 hour',Yii::$app->cache->get('update_orders_status'))) ?></b>
            <? } ?>
        </div>
    </div>
</div>
<!-- card -->
<div class="card card-default">
    <!-- .card-header -->
    <div class="card-header">
        <h3 class="card-title">Список заказов</h3>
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
            'filterModel' => $searchModel,
            'columns' => [
                //['class' => 'yii\grid\SerialColumn'],
                //'id_order',
                'number',
                [
                    'attribute' => 'status',
                    'value' => function($model) use ($status_list) {
                        $status = !empty($status_list[$model->status]) ? $status_list[$model->status] : '';
                        return $status;
                    },
                    'filter' => $status_list,
                ],
                //'phone',
                //'email:email',
                //'name',
                [
                    'attribute' => 'delivery',
                    'value' => function($model){
                        $status = !empty(Orders::$getDeliveriesData[$model->delivery]) ? Orders::$getDeliveriesData[$model->delivery] : Orders::$getDeliveriesData[3];
                        return $status;
                    },
                    'filter' => Orders::$getDeliveriesData
                ],
                [
                    'attribute' => 'delivery_cost',
                    'value' => function($model){
                        return number_format($model->delivery_cost,0,' ',' ') . ' р.';
                    }
                ],
                //'comment:ntext',
                //'address',
                //'address_detail:ntext',
                [
                     'attribute' => 'total_sum',
                     'value' => function($model){
                            return number_format($model->total_sum,0,' ',' ') . ' р.';
                     }
                ],
                //'payment_link:ntext',
                'created_at',
                //'updated_at',
                //'deleted_at',
                //'is_deleted',
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view}', // {update} {delete}
                    'buttons' => [
                        'view' => function($url, $model, $key) {
                            return Html::a('<i class="fa fa-info mr-1"></i> просмотр',$url,[
                                'class' => 'btn btn-primary btn-xs'
                            ]);
                        },
//                        'update' => function($url, $model, $key) {
//                            return Html::a('<i class="fas fa-edit mr-1"></i> редактировать',$url,[
//                                'class' => 'btn btn-success btn-xs'
//                            ]);
//                        },
//                        'delete' => function($url, $model, $key) {
//                            return Html::a('<i class="fas fa-trash mr-1"></i> удалить',$url,[
//                                'class' => 'btn btn-danger btn-xs'
//                            ]);
//                        }
                    ]
                ],
            ],
        ]); ?>
    </div>
    <!-- /.card-body -->
</div>
