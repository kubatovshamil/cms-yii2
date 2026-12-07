<?php


namespace app\modules\cms\controllers;
use app\models\PrintProducts;
use Yii;
use app\models\ProductSearch;
use app\components\StrHelper;

class ProductsController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $searchData = $searchModel->search(Yii::$app->request->queryParams,Yii::$app->request->get('per-page',50),true);
        return $this->render('index',[
            'searchModel' => $searchModel,
            'searchData' => $searchData
        ]);
    }

    public function actionSortProducts()
    {
        $sort_list = Yii::$app->request->post('items');
        if($sort_list){
            foreach ($sort_list as $key => $value){
                $col = PrintProducts::findOne(['id_product'=>$value]);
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

    public function actionSelectedRows()
    {
        $action = Yii::$app->request->post('action');
        $ids = Yii::$app->request->post('ids');
        switch ($action){
            case 'delete_selected_rows':
                PrintProducts::deleteAll(['id_product'=>explode(',',$ids)]);
            break;
            case 'unvisible_selected_rows':
                PrintProducts::updateAll(['visible'=>0],['id_product'=>explode(',',$ids)]);
            break;
            case 'visible_selected_rows':
                PrintProducts::updateAll(['visible'=>1],['id_product'=>explode(',',$ids)]);
                break;
            case 'main_selected_rows':
                PrintProducts::updateAll(['is_main_page'=>1],['id_product'=>explode(',',$ids)]);
            break;
            case 'remove_main_selected_rows':
                PrintProducts::updateAll(['is_main_page'=>0],['id_product'=>explode(',',$ids)]);
            break;
        }
    }

    public function actionAction()
    {
        $action = Yii::$app->request->post('action');
        $value = Yii::$app->request->post('value','0');
        $id_product = Yii::$app->request->post('id_product');
        $product = $this->findModel($id_product);
        if($product){
            switch ($action){
                case  'visible':
                    $product->visible = $value;
                break;
                case 'main_page':
                    $product->is_main_page = $value;
                break;
            }
            $product->save(false);
            return [
                'success' => true,
                'message' => 'Запись обновлена.'
            ];
        }
        return [
            'success' => false,
            'message' => 'Ошибка при записи в базу.'
        ];
    }

    public function actionDelete($id)
    {
        $product = $this->findModel($id);
        if($product){
            $product->delete();
        }
        return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
    }

    public function actionAddSeo(){
        $product = $this->findModel(Yii::$app->request->post('id_product'));
        if($product){
            $product->url = StrHelper::rusToLat(trim(Yii::$app->request->post('url'),'/'));
            $product->title = Yii::$app->request->post('title'); 
            $product->h1 = Yii::$app->request->post('h1'); 
            $product->keywords = Yii::$app->request->post('keywords'); 
            $product->content = Yii::$app->request->post('content'); 
            $product->description = Yii::$app->request->post('description');
            $product->save(false);
            return [
                'success' => true,
                'message' => 'Запись обновлена.',
                'form' => $this->renderAjax('_seo_form',[
                    'model' => $product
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
        $product = $this->findModel(Yii::$app->request->post('id_product'));
        if($product){
            return [
                'success' => true,
                'form' => $this->renderAjax('_seo_form',[
                    'model' => $product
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
        $model = PrintProducts::findOne(['id_product'=>$id]);
        if ($model) {
            return $model;
        }
        return false;
    }
}