<?php

namespace app\models;
use phpDocumentor\Reflection\Types\Self_;
use Yii;
use app\components\PrintBarApi;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "order_status".
 *
 * @property int $id
 * @property int $id_status
 * @property string $title
 */
class OrderStatus extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_status', 'title'], 'required'],
            [['id_status'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_status' => 'Id Status',
            'title' => 'Title',
        ];
    }

    public static function apiStatuses()
    {
        $api = new PrintBarApi();
        $statuses = $api->request('getStatusesData')->get();
        return $statuses;
    }

    public static function getList()
    {
        $list = [];
        $statuses = self::find()->select(['id_status','title'])->asArray()->all();
        if(empty($statuses)){
            $statuses = self::apiStatuses();
            if(!empty($statuses) && is_array($statuses)){
                if(empty($statuses['errors'])){
                    foreach ($statuses as $status){
                        $list[$status['id']] = $status['name'];
                        $new_stat = new OrderStatus();
                        $new_stat->id_status = (int) $status['id'];
                        $new_stat->title = $status['name'];
                        $new_stat->save();
                    }
                }
            }
        }else{
            $list = ArrayHelper::map($statuses,'id_status','title');
        }
        return $list;
    }
}
