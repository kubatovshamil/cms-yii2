<?php
namespace app\modules\cms\controllers;

use app\models\Characteristics;
use Yii;
use app\models\Sizes;
use app\models\Types;

class TypesAndSizesController extends Controller
{

    public function actionIndex()
    {
        return $this->render('index',[
            'sizes' => Sizes::find()->all(),
            'types' => Types::find()->orderBy(['sort'=>SORT_ASC])->all()
        ]);
    }

    public function actionAction()
    {
        $action = Yii::$app->request->post('action');
        switch($action){
            case  'install_sizes_and_types':
                $pb_sizes = Sizes::getPbSizes();
                $pb_types = Types::getPbTypes();
                if($pb_sizes){
                    foreach ($pb_sizes as $size){
                        $this->addOrUpdateSize($size);
                    }
                }
                if($pb_types){
                    foreach ($pb_types as $type){
                        $this->addOrUpdateType($type);
                    }
                }
                return [
                    'success' => true
                ];
            break;
            case 'install_characteristics':
                Characteristics::setDefaultCharacteristics();
                return [
                    'success' => true
                ];
            break;
            case 'sort_types':
                $sort_list = Yii::$app->request->post('items');
                if($sort_list){
                    foreach ($sort_list as $key => $value){
                        $col = Types::findOne(['id_type'=>$value]);
                        if($col){
                            $col->sort = $key + 1;
                            $col->save(false);
                        }
                    }
                }
                return [
                    'success' => true,
                    'message' => 'Список сортирован успешно'
                ];
            break;
            case 'visible':
                $id = Yii::$app->request->post('id');
                $visible = Yii::$app->request->post('visible',0);
                $list = Yii::$app->request->post('list_name');
                $item = false;
                if($list == 'type'){
                    $item = Types::findOne(['id_type'=>$id]);
                } elseif ($list == 'size'){
                    $item = Sizes::findOne(['id_size'=>$id]);
                }
                if($item){
                    $item->visible = $visible;
                    $item->save(false);
                    return [
                        'success' => true,
                        'message' => 'Список обновлен успешно.'
                    ];
                }
                break;
        }
    }

    protected function addOrUpdateSize(array $data)
    {
        $size = Sizes::findOne(['id_size_pb'=>$data['id_size']]);
        if(!$size){
            $size = new Sizes();
        }
        $size->id_size = $data['id_size'];
        $size->caption = $data['caption'];
        $size->rus_caption_men = $data['rus_caption_men'];
        $size->rus_caption_wom = $data['rus_caption_wom'];
        $size->children = $data['children'] ? 1 : 0;
        $size->id_size_pb = $data['id_size'];
        $size->save(false);
        return $size;
    }

    protected function addOrUpdateType(array $data)
    {
        $type = Types::findOne(['id_type_pb'=>$data['id_type']]);
        if(!$type){
            $type = new Types();
        }
        $type->id_type = $data['id_type'];
        $type->caption = $data['caption'];
        $type->scaption = $data['scaption'];
        $type->ident = $data['ident'];
        $type->weight = $data['weight'];
        $type->child = $data['children'] ? 1 : 0;
        $type->id_type_pb = $data['id_type'];
        $type->part_art = $data['part_art'];
        if(!empty($data['sizes']['woman'])){
            $sizes = [];
            foreach ($data['sizes']['woman'] as $size){
                $sizes[] = $size['id_size'];
            }
            $type->wom_sizes = implode(',',$sizes);
        }
        if(!empty($data['sizes']['men'])){
            $sizes = [];
            foreach ($data['sizes']['men'] as $size){
                $sizes[] = $size['id_size'];
            }
            $type->men_sizes = implode(',',$sizes);
        }
        if(!empty($data['sizes']['children'])){
            $sizes = [];
            foreach ($data['sizes']['children'] as $size){
                $sizes[] = $size['id_size'];
            }
            $type->children_sizes = implode(',',$sizes);
        }
        $type->save(false);
        return $type;
    }

}