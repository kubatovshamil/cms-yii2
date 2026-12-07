<?php

namespace app\models;

use Yii;
use yii\helpers\ArrayHelper;
use app\components\PrintBarApi;

/**
 * This is the model class for table "collections".
 *
 * @property int $id_collection
 * @property int $id_parent
 * @property string $caption
 * @property string $ident
 * @property int $visible
 * @property int $sort
 * @property int $is_pb
 * @property int $id_pb
 * @property int $id_parent_pb
 * @property boolean|int $is_deleted
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $url
 * @property string|null $title
 * @property string|null $h1
 * @property string|null $keywords
 * @property string|null $content
 * @property string|null $description
 */
class Collections extends \yii\db\ActiveRecord
{
    public $sub_collections_count;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'collections';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parent', 'visible', 'sort', 'is_pb', 'id_pb'], 'integer'],
            [['caption', 'ident'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['caption', 'ident'], 'string', 'max' => 255],
            [['url', 'title','h1'], 'string', 'max' => 255],
            [['keywords', 'content','description'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_collection' => 'Id Collection',
            'id_parent' => 'Родительская коллекция',
            'caption' => 'Название',
            'ident' => 'Идентификатор',
            'visible' => 'Visible',
            'sort' => 'Sort',
            'is_pb' => 'Is Pb',
            'id_pb' => 'Id Pb',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getMyCollections()
    {
        $list = self::find()->select(['id_collection','caption','id_parent'])->where(['is_pb'=>0,'is_deleted'=>0])->asArray()->all();
        return $list;
    }

    public static function getMyCollectionsGroup()
    {
        $list = self::find()->select(['id_collection','caption','id_parent'])->where(['is_pb'=>0,'is_deleted'=>0])->asArray()->all();
        return $list;
    }

    public static function getListCollections($is_pb=false)
    {
        $list = self::find()->select(['id_collection','caption'])->where(['is_pb'=>$is_pb,'id_parent'=>0,'is_deleted'=>0])->asArray()->all();
        return $list ? ArrayHelper::map($list,'id_collection','caption') : [];
    }

    public static function getListCollectionsAll()
    {
        $res = [];
        $list = self::find()->where(['is_deleted'=>0])->asArray()->all();
        if($list){
            foreach ($list as $li){
                $res[$li['id_collection']] = $li;
            }
        }
        return $res;
    }

    public static function getPbCollections()
    {
        $api = new PrintBarApi();
        $collections = $api->request('getCollections')->get();
        if($collections){
            return $collections;
        }
        return [];
    }

    public static function getCollectionByIdent($ident)
    {
        $model = self::findOne(['ident'=>$ident]);
        if(!$model){
            $model = self::findOne(['url'=>$ident]);
        }
        return $model;
    }

    public static function getSavedPbCollections()
    {
        $collections = self::find()->where(['is_pb'=>1])->asArray()->all();
        $arr = [];
        if($collections){
            foreach ($collections as $collection){
                $arr[$collection['id_pb']] = $collection;
            }
        }
        return $arr;
    }

    public static function getPbCollectionItems()
    {
        $collections = [];
        foreach (self::getPbCollections() as $collection){
            $collections[$collection['id']] = [
                'id_collection' => $collection['id'],
                'id_parent' => 0,
                'caption' => $collection['title'],
                'ident' => $collection['ident'],
            ];
            if(!empty($collection['sub_collections'])){
                foreach ($collection['sub_collections'] as $sub_collection){
                    $collections[$sub_collection['id']] = [
                        'id_collection' => $sub_collection['id'],
                        'id_parent' => $collection['id'],
                        'caption' => $sub_collection['title'],
                        'ident' => $sub_collection['ident'],
                    ];
                }
            }
        }
        return $collections;
    }

    public static function getPbCollectionById($id_collection)
    {
        $collections = self::getPbCollectionItems();
        if(isset($collections[$id_collection])){
           return $collections[$id_collection];
        }
        return false;
    }

    public static function getCollectionsPrints($params = []){
        $prints = PrintProducts::find()->select([
            Prints::tableName().'.id_my_collection AS id_collection',
            'COUNT('.PrintProducts::tableName().'.id_product'.') AS len'
        ])
        ->leftJoin(Prints::tableName(),PrintProducts::tableName().'.id_print='.Prints::tableName().'.id_print')
        ->where([PrintProducts::tableName().'.visible'=>1]);

        if(isset($params['sex']) && $params['sex'] != false){
            $prints = $prints->andWhere([PrintProducts::tableName().'.id_sex'=>$params['sex']]);
        }
        
        if(isset($params['type']) && $params['type'] != false){
            $prints = $prints->andWhere([PrintProducts::tableName().'.id_type'=>$params['type']]);
        }
        
        if(isset($params['children']) && $params['children'] != false){
            $prints = $prints->andWhere([Prints::tableName().'.is18plus'=>'0']);
        }
        
        $prints = $prints->groupBy([Prints::tableName().'.id_my_collection'])->asArray()->all();
        return $prints;
    }

    public static function getCollectionsPrintCounts($params = []){
        $collections_arr = [];
        $collection_products = self::getCollectionsPrints($params);
        $collection_products_arr = $collection_products ? ArrayHelper::map($collection_products,'id_collection','len') : [];
        $collections = self::find()->where([
            'visible' => 1,
            'is_deleted' => 0
        ])->orderBy(['sort'=>SORT_ASC])->all();

        foreach ($collections as $collection){
            if($collection->id_parent == 0){
                $collections_arr[$collection->id_collection] = [
                    'id' => $collection->id_collection,
                    'title' => $collection->caption,
                    'ident' => $collection->url ? $collection->url : $collection->ident,
                    'prints' => isset($collection_products_arr[$collection->id_collection]) ? $collection_products_arr[$collection->id_collection] : 0,
                    'sub_collections' => []
                ];
                foreach ($collections as $sub_collection){
                    if($collection->id_collection == $sub_collection->id_parent){
                        $collections_arr[$collection->id_collection]['sub_collections'][$sub_collection->id_collection] = [
                            'id' => $sub_collection->id_collection,
                            'id_parent' => $sub_collection->id_parent,
                            'title' => $sub_collection->caption,
                            'ident' => $sub_collection->url ? $sub_collection->url : $sub_collection->ident,
                            'prints' => isset($collection_products_arr[$sub_collection->id_collection]) ? $collection_products_arr[$sub_collection->id_collection] : 0,
                        ];
                    }
                }
            }
        }
        return $collections_arr;
    }
}
