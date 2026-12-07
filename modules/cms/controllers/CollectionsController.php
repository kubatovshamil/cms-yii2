<?php

namespace app\modules\cms\controllers;

use app\models\PrintsSearch;
use Yii;
use app\models\Collections;
use app\components\StrHelper;

class CollectionsController extends Controller
{
    public function actionIndex()
    {
        $where = '';
        switch (Yii::$app->request->get('show')){
            case 'all':
                $where = '';
            break;
            case 'printbar':
                $where = 'AND collections.is_pb=1';
            break;
            case 'my':
                $where = 'AND collections.is_pb=0';
            break;
            case 'visible':
                $where = 'AND collections.visible=1 AND inner_collections.visible=1';
            break;
        }
        $collections = $this->getCollectionsList($where);
        return $this->render('index',[
            'collections' => $collections
        ]);
    }

    public function actionCreate(){
        $model = new Collections();
        if($model->load(Yii::$app->request->post()) && $model->save()){
            if(Yii::$app->request->isAjax){
                $message = 'Коллекция &ldquo;'.$model->caption.'&rdquo; добавлена в список ваших коллекций.';
                return [
                    'success' => true,
                    'message' => $message,
                    'form' => $this->renderAjax('_form',[
                        'model' => (new Collections()),
                        //'message' => $message
                    ])
                ];
            }
        }
    }

    public function actionUpdate(){
        $model = Collections::findOne(['id_collection'=>Yii::$app->request->post('id_collection')]);
        if($model->load(Yii::$app->request->post()) && $model->save()){
            if(Yii::$app->request->isAjax){
                $message = 'Коллекция &ldquo;'.$model->caption.'&rdquo; оновлена.';
                return [
                    'success' => true,
                    'message' => $message,
                    'form' => $this->renderAjax('_form',[
                        'model' => $model,
                        //'message' => $message
                    ])
                ];
            }
        }
    }

    public function actionGetCollectionForm()
    {
        $id_collection = Yii::$app->request->post('id_collection');
        if($id_collection){
            $model = Collections::findOne(['id_collection'=>$id_collection]);
        }else{
            $model = new Collections();
        }
        return [
            'success' => true,
            'form' => $this->renderAjax('_form',['model' => $model])
        ];
    }

    public function actionPrintbar()
    {
        $action = Yii::$app->request->post('_action');
        $response = [
            'success' => '',
            'data' => ''
        ];
        switch ($action){
            case 'install':
                $collections = Collections::getPbCollections();
                if($collections){
                    //Collections::deleteAll('is_pb = 1');
                    $this->insertCollections($collections);
                    $response['success'] = true;
                }
            break;
            case 'partial':
                    $collections = Yii::$app->request->post('collection');
                    if($collections){
                        $pb_collections = Collections::getPbCollections();
                        foreach ($pb_collections as $pb_collection){
                            if(in_array($pb_collection['id'],$collections)){
                                $parent = $this->insertCollection($pb_collection,0,1);
                                if($parent && !empty($pb_collection['sub_collections'])){
                                    foreach ($pb_collection['sub_collections'] as $sub){
                                        $this->insertCollection($sub,$parent,1);
                                    }
                                }
                            }
                        }
                        $response['success'] = true;
                    }
                break;
            case 'update':
                $collections = Collections::getPbCollections();
                if($collections){
                    $this->insertCollections($collections);
                    $response['success'] = true;
                }
                break;
            case 'get_printbar_collections':
                $collections = $this->api->request('getCollections')->get();
                if($collections){
                    $collections_db = Collections::find()->select(['id_pb','visible'])->where(['is_pb'=>1])->asArray()->all();
                    $install_collections = [];
                    if($collections_db){
                        foreach ($collections_db as $col){
                            $install_collections[$col['id_pb']] = $col;
                        }
                    }
                    $response['success'] = true;
                    $response['data'] = $this->renderAjax('_api_collections_list',[
                        'collections' => $collections,
                        'install_collections' => $install_collections
                    ]);
                }
            break;
        }

        return $response;
    }

    public function actionSortable()
    {
        $sort_list = Yii::$app->request->post('items');

        if($sort_list){
            foreach ($sort_list as $key => $value){
                $col = Collections::findOne(['id_collection'=>$value]);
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
    }

    public function actionCollectionActions()
    {
        $action = Yii::$app->request->post('_action');
        $id_collection = Yii::$app->request->post('id_collection');
        $message = '';
        switch ($action){
            case 'delete':
                $collection = Collections::findOne(['id_collection'=>$id_collection]);
                if($collection){
                    if(!$collection->id_parent){
                        Collections::updateAll([
                            'is_deleted'=> 1,
                            'visible'=> 0,
                            'deleted_at' => date('Y-m-d H:i:s')
                        ],
                        [
                            'id_parent'=>$collection->id_collection
                        ]);
                    }
                    $collection->is_deleted = 1;
                    $collection->visible = 0;
                    $collection->deleted_at = date('Y-m-d H:i:s');
                    $collection->save(false);
                    $message = 'Коллекция '.$collection->caption.' добалена в корзину';
                }
            break;
            case 'visibility':
               $collection = Collections::findOne(['id_collection'=>$id_collection]);
               if($collection){
                   $visible = Yii::$app->request->post('visible',0);
                   $collection->visible = $visible;
                   $collection->save(false);

                   if(!$collection->id_parent){
                       Collections::updateAll(['visible'=>$visible],['id_parent'=>$collection->id_collection,'is_deleted'=>0]);
                   }

                   $message = 'Коллекция '.$collection->caption;
                   if($visible){
                       $message = $message.' активирована.';
                   }else{
                       $message = $message.' деактивирована.';
                   }
               }
            break;
            case 'get_sub_collections':
                $collections = Collections::find()->where(['id_parent'=>$id_collection,'is_deleted'=>0])->orderBy(['sort'=>SORT_ASC])->all();
                if($collections){
                    foreach ($collections as $collection){
                        $message .= $this->renderAjax('_drag_handle_collection_item',[
                            'item' => $collection,
                            'sub_item' => true
                        ]);
                    }
                }
            break;
            case 'all_collections':
                $collections = $this->getCollectionsList();
                if($collections){
                    foreach ($collections as $collection){
                        $message .= $this->renderAjax('_drag_handle_collection_item',[
                            'item' => $collection
                        ]);
                    }
                }
            break;
            case 'prinbar_collections':
                $collections = $this->getCollectionsList("AND collections.is_pb=1");
                if($collections){
                    foreach ($collections as $collection){
                        $message .= $this->renderAjax('_drag_handle_collection_item',[
                            'item' => $collection
                        ]);
                    }
                }
            break;
            case 'my_collections':
                $collections = $this->getCollectionsList("AND collections.is_pb=0");
                if($collections){
                    foreach ($collections as $collection){
                        $message .= $this->renderAjax('_drag_handle_collection_item',[
                            'item' => $collection
                        ]);
                    }
                }
            break;
            case 'active_collections':
                $collections = $this->getCollectionsList("AND collections.visible=1");
                if($collections){
                    foreach ($collections as $collection){
                        $message .= $this->renderAjax('_drag_handle_collection_item',[
                            'item' => $collection
                        ]);
                    }
                }
            break;
        }
        return [
            'success' => true,
            'message' => $message
        ];
    }


    public function actionProducts()
    {



        return $this->renderAjax('_products',[]);
    }

    public function actionAddSeo(){
        $collection = $this->findModel(Yii::$app->request->post('id_collection'));
        if($collection){
            $collection->url = StrHelper::rusToLat(trim(Yii::$app->request->post('url'),'/'));
            $collection->title = Yii::$app->request->post('title');
            $collection->h1 = Yii::$app->request->post('h1');
            $collection->keywords = Yii::$app->request->post('keywords');
            $collection->content = Yii::$app->request->post('content');
            $collection->description = Yii::$app->request->post('description');
            $collection->save(false);
            return [
                'success' => true,
                'message' => 'Запись обновлена.',
                'form' => $this->renderAjax('_seo_form',[
                    'model' => $collection
                ])
            ];
        }
        return [
            'success' => false,
            'message' => 'Ошибка запись не найдена.'
        ];
    }

    public function actionGetSeoForm()
    {
        $collection = $this->findModel(Yii::$app->request->post('id_collection'));
        if($collection){
            return [
                'success' => true,
                'form' => $this->renderAjax('_seo_form',[
                    'model' => $collection
                ])
            ];
        }
        return [
            'success' => false,
            'message' => 'Ошибка запись не найдена.'
        ];
    }

    protected function findModel($id)
    {
        $model = Collections::findOne(['id_collection'=>$id]);
        if ($model) {
            return $model;
        }
        return false;
    }

    protected function getCollectionsList($where=''){
        $collections = Yii::$app->db->createCommand("
            SELECT 
                `collections`.`id_collection`, 
                `collections`.`caption`, 
                `collections`.`ident`, 
                `collections`.`id_pb`, 
                `collections`.`is_pb`, 
                `collections`.`visible`,
                `collections`.`id_parent`,
                SUM(IF(`inner_collections`.`is_deleted`='0', 1, 0)) AS sub_collections_count,
                GROUP_CONCAT( `inner_collections`.`id_collection` ORDER BY `inner_collections`.`sort` ASC) AS ids_sub   
            FROM 
                `collections` 
            LEFT JOIN 
                `collections` `inner_collections` 
            ON 
                collections.id_collection=inner_collections.id_parent 
            WHERE 
                `collections`.`id_parent`= 0 
                ".$where."
            AND `collections`.`is_deleted` = 0
            GROUP BY 
                `collections`.`id_collection` 
            ORDER BY 
                `collections`.`sort` ASC
        ")->queryAll(\PDO::FETCH_CLASS);

        return $collections;
    }

    protected function insertCollections($collections)
    {
        foreach ($collections as $collection){
            $parent = $this->insertCollection($collection,0,1);
            if($parent && !empty($collection['sub_collections'])){
                foreach ($collection['sub_collections'] as $sub){
                    $this->insertCollection($sub,$parent,1);
                }
            }
        }
    }

    protected function insertCollection($collection,$parent=0,$is_pb = 0)
    {
        $col = Collections::findOne(['id_pb'=>$collection['id']]);
        if(!$col){
            $col = new Collections();
        }
        $col->caption = $collection['title'];
        $col->ident = $collection['ident'];
        $col->id_parent = $parent;
        $col->id_pb = $collection['id'];
        $col->id_parent_pb = !empty($collection['id_parent']) ? $collection['id_parent'] : 0;
        $col->is_pb = $is_pb;
        $col->save(false);
        return $col->id_collection;
    }

}