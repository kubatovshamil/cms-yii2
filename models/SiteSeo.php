<?php

namespace app\models;

use Yii;
use app\components\PrintBarApi;
use yii\web\View;

/**
 * This is the model class for table "site_seo".
 *
 * @property int $id
 * @property string|null $intended
 * @property string|null $title
 * @property string|null $keywords
 * @property string|null $description
 * @property string|null $h1
 * @property string $created_at
 * @property string|null $updated_at
 */
class SiteSeo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'site_seo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'keywords', 'description', 'h1'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['intended'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'intended' => 'Intended',
            'title' => 'Title',
            'keywords' => 'Keywords',
            'description' => 'Description',
            'h1' => 'H1',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getDefaultData($intended = '')
    {
        $data = [
            'types' => [
                'title' => 'Лучшие {$caption} для {$sex} - купить на сайте {$siteName}',
                'keywords' => '{$sex} {$caption},купить {$sex} {$caption}, {$sex} {$caption} с принтом, оригинальные {$sex} {$caption}',
                'description' => '{$sex} {$caption} с принтами - купить на сайте {$siteName}. Оригинальные {$sex} {$caption} любых размеров',
                'h1' => '{$sex} {$caption} c принтом'
            ],
            'collections' => [
                'title' => '{$sex} одежда {$caption} - купить на сайте {$siteName}',
                'keywords' => '{$sex} одежда {$caption}, купить на сайте {$siteName} с доставкой по Москве и всей России',
                'description' => '{$sex} одежда {$caption}, купить на сайте {$siteName} с доставкой по Москве и всей России.',
                'h1' => '{$sex} одежда {$caption}'
            ],
            'collections_type' => [
                'title' => '{$type_caption} {$collection_name} - в магазине {$siteName}',
                'keywords' => 'заказать {$type_caption} {$collection_name}, купить {$type_caption} {$collection_name}',
                'description' => 'Купить {$type_caption} {$collection_name} - в магазине {$siteName}',
                'h1' => '{$type_caption} {$collection_name}'
            ],
            'catalog' => [
                'title' => '{$sex} одежда с крутыми принтами - купить в интернет магазине {$siteName}',
                'keywords' => '{$sex} одежда, {$sex} одежда с принтом, крутая {$sex} одежда, оригинальная {$sex} одежда',
                'description' => '{$sex} одежда с крутыми принтами недорого по цене производителя',
                'h1' => '{$sex} одежда с принтами'
            ],
            'product' => [
                'title' => '{$type_caption} для {$sex} {$print_caption} {$art} - купить на сайте {$siteName}',
                'keywords' => 'заказать {$type_caption} для {$sex} {$print_caption} {$art}, купить {$type_caption} для {$sex} {$print_caption} {$art} на сайте {$siteName}',
                'description' => '{$type_caption} для {$sex} {$print_caption} {$art} - заказать на сайте {$siteName}',
                'h1' => '{$sex} {$type_caption} {$print_caption}'
            ],
        ];
        if($intended != ''){
            if(!empty($data[$intended])){
                return $data[$intended];
            }else{
                return false;
            }
        }
        return $data;
    }

    public static function getMeta($intended)
    {
        $data = self::findOne(['intended' => $intended]);
        if($data){
            return [
                'title' => $data->title,
                'keywords' => $data->keywords,
                'description' => $data->description,
                'h1' => $data->h1
            ];
        }else{
            return self::getDefaultData($intended);
        }
    }

    public static function getMetaTags($intended,$params)
    {
        $meta = [];
        $seo_tags = self::getMeta($intended);
        foreach ($seo_tags as $tag => $value){
            if(!empty($params[$tag])){
                $str = $value;
                foreach ($params[$tag] as $param => $val){
                    $str = str_replace($param,$val,$str);
                }
                $meta[$tag] = $str;
            }
        }
        return $meta;
    }

    public static function productMetaData(\app\models\PrintProducts $product,\app\models\Prints $print,$sex)
    {
        $api = new PrintBarApi();
        $type = Types::findOne(['id_type'=>$product->id_type]);
        $s_sex = 'Мужчин,женщин и детей';
        $h1_sex = '';
        if($sex == 'woman'){
            $s_sex = 'Женщин';
            $h1_sex = 'Женская';
            if(in_array($product->id_type,['3','58','51','49','13','40'])){
                $h1_sex = 'Женский';
            }elseif (in_array($product->id_type,['8','24','10','11','12'])){
                $h1_sex = 'Женское';
            }elseif (in_array($product->id_type,['50'])){
                $h1_sex = 'Женские';
            }
        }elseif ($sex == 'men'){
            $s_sex = 'Мужчин';
            $h1_sex = 'Мужская';
            if(in_array($product->id_type,['3','58','51','49','13'])){
                $h1_sex = 'Мужской';
            }elseif (in_array($product->id_type,['8','24'])){
                $h1_sex = 'Мужское';
            }elseif (in_array($product->id_type,['50'])){
                $h1_sex = 'Мужские';
            }
        }elseif($sex == 'boy' || $sex == 'girl'){
            $s_sex = 'Детей';
            $h1_sex = 'Детская';
            if(in_array($product->id_type,['3','58','51','49','13'])){
                $h1_sex = 'Детский';
            }elseif (in_array($product->id_type,['8','24'])){
                $h1_sex = 'Детское';
            }elseif (in_array($product->id_type,['50'])){
                $h1_sex = 'Детские';
            }
        }

        $seo_params = [
            '{$type_caption}' => !empty($type) ? $type->scaption : '',
            '{$sex}' => $s_sex,
            '{$print_caption}' => $print->caption,
            '{$art}' => $product->art,
            '{$siteName}' => $api->getConfig('site_name')
        ];

        $tags = self::getMetaTags('product',[
            'title' => $seo_params,
            'keywords' => $seo_params,
            'description' => $seo_params,
            'h1' => array_merge($seo_params,['{$type_caption}' => (!empty($type) ? $type->scaption : ''), '{$sex}' => $h1_sex])
        ]);


        $product->h1 = $tags['h1'];
        $product->title = $tags['title'];
        $product->description = $tags['description'];
        $product->keywords = $tags['keywords'];

        return $product;
    }

    public static function typeMetaData(\app\models\Types $type,$sex='')
    {
        $api = new PrintBarApi();
        // Мужчин,Женщин,Детей или Мужчин, женщин и детей
        $s_sex = 'Мужские,женские и детские';
        $title_sex = 'Мужчин,женщин и детей';
        if($sex == 'men' || $sex == 2){
            $s_sex = 'Мужские';
            $title_sex = 'Мужчин';
        }elseif ($sex == 'woman' || $sex == 1){
            $s_sex = 'Женские';
            $title_sex = 'Женщин';
        }elseif($sex == 'boy' || $sex == 'girl'){
            $s_sex = 'Детские';
            $title_sex = 'Детей';
        }

        $seo_params = [
            '{$caption}' => !empty($type) ? $type->caption : '',
            '{$sex}' => $s_sex,
            '{$siteName}' => $api->getConfig('site_name')
        ];

        $tags = self::getMetaTags('types',[
            'title' => array_merge($seo_params,['{$sex}'=> $title_sex]),
            'keywords' => $seo_params,
            'description' => $seo_params,
            'h1' => $seo_params
        ]);

        if(!empty($tags)){
            Yii::$app->params['seo_meta_tags'] = [];
            foreach ($tags as $key => $val){
                Yii::$app->params['seo_meta_tags'][] = [
                    'name' => $key,
                    'content' => $val
                ];
            }
        }
    }

    public static function collectionMetaData(\app\models\Collections $collection,$sex = '')
    {
        $api = new PrintBarApi();
        $s_sex = 'Мужская,женская и детская';
        if($sex == 'men'){
            $s_sex = 'Мужская';
        }elseif ($sex == 'woman'){
            $s_sex = 'Женская';
        }elseif($sex == 'boy' || $sex == 'girl'){
            $s_sex = 'Детская';
        }
        $seo_params = [
            '{$caption}' => $collection->caption,
            '{$sex}' => $s_sex,
            '{$siteName}' => $api->getConfig('site_name')
        ];
        $tags = self::getMetaTags('collections',[
            'title' => $seo_params,
            'keywords' => $seo_params,
            'description' => $seo_params,
            'h1' => $seo_params
        ]);
        $collection->title = $tags['title'];
        $collection->keywords = $tags['keywords'];
        $collection->description = $tags['description'];
        $collection->h1 = $tags['h1'];
        return $collection;
    }

    public static function collectionTypesMetaData(\app\models\Types $type,\app\models\Collections $collection,$sex ='')
    {
        $api = new PrintBarApi();
        $seo_params = [
            '{$type_caption}' => $type->caption,
            '{$collection_name}' => $collection->caption,
            '{$siteName}' => $api->getConfig('site_name')
        ];
        $tags = self::getMetaTags('collections_type',[
            'title' => $seo_params,
            'keywords' => $seo_params,
            'description' => $seo_params,
            'h1' => $seo_params
        ]);
        $collection->title = $tags['title'];
        $collection->keywords = $tags['keywords'];
        $collection->description = $tags['description'];
        $collection->h1 = $tags['h1'];
        return $collection;
    }

    public static function catalogMetaData($sex='')
    {
        $api = new PrintBarApi();

        $s_sex = 'Мужская,женская и детская';
        if($sex == 'men'){
            $s_sex = 'Мужская';
        }elseif ($sex == 'woman'){
            $s_sex = 'Женская';
        }elseif($sex == 'boy' || $sex == 'girl'){
            $s_sex = 'Детская';
        }

        $seo_params = [
            '{$sex}' => $s_sex,
            '{$siteName}' => $api->getConfig('site_name')
        ];

        $tags = self::getMetaTags('catalog',[
            'title' => $seo_params,
            'keywords' => $seo_params,
            'description' => $seo_params,
            'h1' => $seo_params
        ]);

        if(!empty($tags)){
            Yii::$app->params['seo_meta_tags'] = [];
            foreach ($tags as $key => $val){
                Yii::$app->params['seo_meta_tags'][] = [
                    'name' => $key,
                    'content' => $val
                ];
            }
        }

    }
}
