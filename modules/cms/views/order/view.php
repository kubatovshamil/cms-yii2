<?php
/**
 * @var $this yii\web\View
 * @var $model app\models\Orders
 */
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\components\Helper;
use app\models\SexList;
use app\models\Sizes;
use app\models\Types;
use app\models\Orders;
use app\models\OrderStatus;
$this->title = 'Заказ №'.$model->number;
$this->params['breadcrumbs'][] = ['label' => 'Заказы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$sizes = Sizes::getSizesList();
$types = Types::getTypesList();
$status_list = OrderStatus::getList();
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
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id_order',
                'number',
                [
                    'attribute'=> 'status',
                    'value' => function($model) use ($status_list) {
                        $status = !empty($status_list[$model->status]) ? $status_list[$model->status] : '';
                        return $status;
                    },
                ],
                //'phone',
                //'email:email',
                //'name',
                [
                    'attribute' => 'delivery',
                    'value' => function($model){
                        $status = !empty(Orders::$getDeliveriesData[$model->delivery]) ? Orders::$getDeliveriesData[$model->delivery] : Orders::$getDeliveriesData[3];
                        return $status;
                    }
                ],
                [
                    'attribute'=> 'delivery_cost',
                    'value' => function($model){
                        return number_format($model->delivery_cost,0,' ',' ') . ' р.';
                    }
                ],
                'comment:ntext',
                //'address',
                //'address_detail:ntext',
                [
                    'attribute'=> 'total_sum',
                    'value' => function($model){
                        return number_format($model->total_sum,0,' ',' ') . ' р.';
                    }
                ],
                [
                    'attribute' => 'payment_link',
                    'format' => 'raw',
                    'value' => function($model){
                        return $model->payment_link ? '<a href="'.$model->payment_link.'" target="_blank" class="btn btn-primary btn-xs">Ссылка на оплату</a>' : '';
                    }
                ],
                'created_at',
                [
                   'label' => 'Товары',
                    'format' => 'raw',
                    'value' => function($model) use ($sizes,$types){
                        $html = '';
                        if($model->products){
                            $html .= '
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Картинка</th>
                                            <th>Артикул</th>
                                            <th>Тип</th>
                                            <th>Пол</th>
                                            <th>Размер</th>
                                            <th>Цена</th>
                                            <th>Количество</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                            foreach ($model->products as $product){
                                if(!empty($product->product)){
                                    $html .= '<tr>
                                              <td>
                                                    <img src="'.Helper::thumb(['image'=>$product->product->m_photo,'size'=>'80x0']).'">
                                              </td>
                                              <td>'.$product->product->art.'</td>
                                              <td>'.(isset($types[$product->product->id_type]) ? $types[$product->product->id_type] : '').'</td>
                                              <td>'.SexList::getName($product->id_sex).'</td>
                                              <td>'.(isset($sizes[$product->id_size]) ? $sizes[$product->id_size] : '').'</td>
                                              <td>'.number_format($product->price,0,' ',' ').'р.</td>
                                              <td>'.$product->quantity.' шт.</td>
                                          </tr>';
                                }
                            }
                                   $html .='</tbody>
                                </table>';
                        }
                        return $html;
                    }
                ]
                //'updated_at',
                //'deleted_at',
                //'is_deleted',
            ],
        ]) ?>

    </div>
    <!-- /.card-body -->
</div>
