<?
/**
 * @var $this
 * @var $updatesData  yii\data\ActiveDataProvider
 */
use yii\helpers\ArrayHelper;
use yii\grid\GridView;
?>
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-12">
        <span style="margin-right: 50px;">Отмечено: <span id="selected_rows_count">0</span></span>
        <button class="btn btn-default selected_rows_action" data-action="install_selected_updates" data-alert="Установить отмеченные обновления.">Установить</button>
    </div>
</div>
<?= GridView::widget([
    'dataProvider' => $updatesData,
    'id' => 'main-updates-list',
    'rowOptions' => function($model){
        return [
            'id' => 'update_item_'.$model['code'],
            'data-code' => $model['code']
        ];
    },
    'columns' => [
        ['class' => 'yii\grid\CheckboxColumn'],
        [
            'label' => 'Обновление',
            'value' => function($model){
                return $model['title'];
            }
        ],
        [
            'label' => 'Описание',
            'format' => 'raw',
            'value' => function($model){
                return $model['description'];
            }
        ],
        [
            'label' => 'Размер загрузки',
            'format' => 'raw',
            'value' => function($model){
                return $model['arhive_size'] .' kb';
            }
        ],
        [
            'label' => 'Дата создания',
            'format' => 'raw',
            'value' => function($model){
                return $model['created_at'];
            }
        ],
        [
            'label' => 'Действие',
            'format' => 'raw',
            'value' => function($model){
                return '<button class="btn-success btn install-update" data-code="'.$model['code'].'">Установить</button>';
            }
        ]
    ],
]); ?>

