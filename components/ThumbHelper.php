<?php


namespace app\components;
use app\models\Collections;
use Yii;

class ThumbHelper
{
    static $controllers = [
        'products-men' => 'men',
        'products-woman' => 'woman',
        'products-boy' => 'boy',
        'products-girl' => 'girl',
        'products-children' => 'children'
    ];

    static function getControllerSizeType()
    {
        $sex = !empty(self::$controllers[Yii::$app->controller->id]) ? self::$controllers[Yii::$app->controller->id] : 'men';
        return self::getSex($sex)['sizes'];
    }

    static function thumb($params)
    {
        if (isset($params['image']) && isset($params['size'])) {
            if (strpos($params['image'], '/') !== false) {
                $params['image'] = explode('/', $params['image']);
                $params['image'] = end($params['image']);
            }
            $salt = 'barmyprint.ruuu';
            $path = pathinfo($params['image']);
            if (!isset($path['extension'])) return '';
            $salt = substr(md5($params['image'].$params['size'].$salt), 2, 3);
            $thumb = $path['filename'].substr($path['extension'], 0 , 1).$salt.'_'.$params['size'].'.jpg';
            $pre_dir = substr($thumb,0,2);
            $src = '//printbar.ru/upload/thumb/images/'.$pre_dir.'/'.$thumb;
            return $src;
        }
    }

    public static function bPhoto($b_photo, $sex)
    {
        $photos = [];
        $b_photo = explode('|', $b_photo);
        foreach ($b_photo as $photo) {
            $photo = explode(';', $photo);
            $photo_sex = explode('_', $photo[0]);
            if ($photo_sex[0] != 0 && $sex == $photo_sex[0]) {
                $photos[] = !empty($photo[1]) ? $photo[1] : '';
            } elseif ($photo_sex[0] == 0) {
                $photos[] = !empty($photo[1]) ? $photo[1] : '';
            }
        }
        return $photos;
    }

    static function productUrl($product){
        $ident = $product->ident;
        if($product->id_sex == 1){
            $url =  $product->url ? '/product/woman/'.$product->url.'/' : '/product/woman/'.$ident.'/';
        }elseif ($product->id_sex == 2){
            $url =  $product->url ? '/product/men/'.$product->url.'/' : '/product/men/'.$ident.'/';
        }else{
            $url = $product->url ? '/product/'.$product->url.'/' : '/product/'.$ident.'/';
        }
        return $url;
    }

    static function getSex($sex){
        $arr = [
            'men' => [
                'ident' => 'men',
                'id_sex' => 2,
                'children' => false,
                'sizes' => 'men_sizes',
            ],
            'woman' => [
                'ident' => 'woman',
                'id_sex' => 1,
                'children' => false,
                'sizes' => 'wom_sizes'
            ],
            'boy' => [
                'ident' => 'boy',
                'id_sex' => 2,
                'children' => true,
                'sizes' => 'children_sizes'
            ],
            'girl' => [
                'ident' => 'girl',
                'id_sex' => 1,
                'children' => true,
                'sizes' => 'children_sizes'
            ],
            'children' => [
                'ident' => 'children',
                'id_sex' => 2,
                'children' => true,
                'sizes' => 'children_sizes'
            ],
            '1' => [
                'ident' => 'woman',
                'id_sex' => 1,
                'children' => false,
                'sizes' => 'wom_sizes'
            ],
            '2' => [
                'ident' => 'men',
                'id_sex' => 2,
                'children' => false,
                'sizes' => 'men_sizes',
            ]
        ];
        return isset($arr[$sex]) ? $arr[$sex] : [];
    }

    static function getSexBreadcrumbs($type,$sex=''){
        $arr = [
            'products-men' => [
                'label' => 'Мужские '.$type['caption'],
                'url' => '/products-men/collection/'.$type['ident']
            ],
            'products-woman' => [
                'label' => 'Женские '.$type['caption'],
                'url' => '/products-woman/collection/'.$type['ident']
            ],
            'products-boy' => [
                'label' => 'Мальчикам '.$type['caption'],
                'url' => '/products-boy/collection/'.$type['ident']
            ],
            'products-girl' => [
                'label' => 'Девочкам '.$type['caption'],
                'url' => '/products-girl/collection/'.$type['ident']
            ],
            'products-children' => [
                'label' => 'Детские '.$type['caption'],
                'url' => '/products-children/collection/'.$type['ident']
            ]
        ];
        return isset($arr[$sex]) ? $arr[$sex] : [
            'label' => $type['caption'],
            'url' => '/products/collection/'.$type['ident'].'/'
        ];
    }

    static function getCollectionBreadcrumbs($collection,$type,$sex){
        $parent_collection = Collections::findOne(['id_collection'=>$collection->id_parent]);
        $controllers = [
            '2' => 'products-men',
            '1' => 'products-woman',
        ];
        $url = '/';

        if(isset($controllers[$sex])){
            $url .=  $controllers[$sex].'/collection/';
        }else{
            $url .= 'products/collection/';
        }

        if(isset($type['ident'])){
            $url .= $type['ident'].'/';
        }

        if($collection->ident){
            $url .= $collection->ident;
        }

        $url = rtrim($url,'/').'/';

        return [
            'label' => 'Коллекция '.($parent_collection ? $parent_collection->caption.' - ' : '').$collection->caption,
            'url' => $url
        ];
    }

    static function getType($types,$id_type)
    {
        foreach ($types as $type){
            if($type->id_type == $id_type){
                return $type;
            }
        }
    }

    static function getImageData($id_photo,$images_data)
    {
        foreach ($images_data as $data){
            if($data['id_photo'] == $id_photo){
                return $data;
            }
        }
        return false;
    }

    static function getDiscountPercent($price,$old_price)
    {
        $discount = 0;
        if($old_price){
            $discount = (($old_price - $price) / $old_price) * 100;
            $discount = ceil($discount);
        }
        return $discount;
    }
}