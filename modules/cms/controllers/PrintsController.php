<?php


namespace app\modules\cms\controllers;

use Yii;
use app\models\Collections;
use app\models\Prints;
use app\models\PrintProducts;
use app\models\PrintsSearch;
use app\components\PrintBarApi;

class PrintsController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new PrintsSearch();
        $searchData = $searchModel->searchPB(Yii::$app->request->get(),$this->getPage());
        $count = 0;
        if(!empty($searchData['products_count'])){
            $count = $searchData['products_count'];
        }
        return $this->render('index',[
            'searchData'  => $searchData,
            'pages'=>$this->getPagination($count)
        ]);
    }

    public function actionCreate()
    {
        $action = Yii::$app->request->post('action');
        $prods = [];
        $message = '';
        switch ($action){
            case 'save_checked_prints':
                $prods = 0;
                $products = Yii::$app->request->post('products');
                $collection = false;
                $searchModel = new PrintsSearch();
                if(Yii::$app->request->post('save_to_my_collection')){
                    $collection = Collections::findOne([
                        'id_collection'=>Yii::$app->request->post('my_collection_id')
                    ]);
                }
                if($products){
                    $pb_collections = Collections::getPbCollectionItems();
                    foreach ($products as $product){
                        $product = json_decode($product,true);
                        $add_prods = $this->productPrintCollectionData($product,$collection,$pb_collections);
                        if($add_prods){
                            foreach ($add_prods as $prod){
                                $prods++;
                            }
                        }
                    }
                    $message = 'В список продуктов добавленно '.$prods.' принтов.';
                }
                break;
            case 'add_print_product':
                $product = json_decode(Yii::$app->request->post('product'),true);
                $pb_collections = Collections::getPbCollectionItems();
                if(Yii::$app->request->post('save_to_my_collection')){
                    $collection = Collections::findOne([
                        'id_collection'=> Yii::$app->request->post('my_collection_id')
                    ]);
                    $product['is_my_print'] = 1;
                    $product['id_my_collection'] = $collection ? $collection->id_collection : '';
                    $product['id_my_parent_collection'] = $collection ? $collection->id_parent : '';
                    $product['is_my_product'] = 1;
                }else{
                    $product = $this->findAndSaveCollectionProduct($pb_collections,$product);
                }
                $print = $this->createPrint($product);
                if($print){
                    $add_prods = $this->addPrintProduct($print,$product);
                    if($add_prods){
                        foreach ($add_prods as $prod){
                            $prods[] = $prod;
                        }
                        $message = 'Принт '.$product->art.' добавлен в список продуктов.';
                    }
                }
                break;
            case 'delete_print_product':
                $product = json_decode(Yii::$app->request->post('product'),true);
                $product = PrintProducts::findOne(['id_product_pb'=>$product['id_product']]);
                if($product){
                    $prods[] = $product->id_product_pb;
                    $product->delete();
                    $message = 'Принт удален из списка продуктов.';
                }
                break;
        }
        return [
            'success' => 'true',
            'prods' => $prods,
            'message' => $message
        ];
    }

    public function actionSaveAllPrints()
    {
        ini_set("max_execution_time", "300000");
        ini_set('memory_limit', '-1');
        $searchModel = new PrintsSearch();
        $searchData = $searchModel->searchPB(Yii::$app->request->get(),1,Yii::$app->request->get('prints_length'));
        $collection = false;
        $prods = 0;
        $message = '';
        if(Yii::$app->request->get('save_to_my_collection')){
            $collection = Collections::findOne([
                'id_collection'=>Yii::$app->request->get('id_my_collection')
            ]);
        }
        if(!empty($searchData['products'])){
            $pb_collections = Collections::getPbCollectionItems();
            foreach ($searchData['products'] as $product){
                $add_prods = $this->productPrintCollectionData($product,$collection,$pb_collections);
                if($add_prods){
                    foreach ($add_prods as $prod){
                        $prods++;
                    }
                }
            }
            $message = 'В список продуктов добавленно '.$prods.' принтов.';
        }
        return [
            'success' => 'true',
            'prods' => $prods,
            'message' => $message
        ];
    }

    protected function productPrintCollectionData($product,$collection,$pb_collections){
        $save_my_collections = false;
        if(Yii::$app->request->get('save_to_my_collection') || Yii::$app->request->post('save_to_my_collection')){
            $save_my_collections = true;
        }
        if($save_my_collections){
            $product['is_my_print'] = 1;
            $product['id_my_collection'] = $collection ? $collection->id_collection : '';
            $product['id_my_parent_collection'] = $collection ? $collection->id_parent : '';
            $product['is_my_product'] = 1;
        }else{
            $product = $this->findAndSaveCollectionProduct($pb_collections,$product);
        }
        $print = $this->createPrint($product);
        if($print){
            $add_prods = $this->addPrintProduct($print,$product);
            if($add_prods){
                return $add_prods;
            }
        }
        return false;
    }

    protected function findAndSaveCollectionProduct($pb_collections,$product)
    {
        $my_pb_collections = Collections::getSavedPbCollections();
        if(!empty($product['id_parent_collection'])){
            if(!isset($my_pb_collections[$product['id_parent_collection']])){
                $pb_collection = $pb_collections[$product['id_parent_collection']];
                $parent_collection = $this->createCollection($pb_collection,0);
                $product['id_my_parent_collection'] = $parent_collection->id_collection;
            }else{
                $product['id_my_parent_collection'] = $my_pb_collections[$product['id_parent_collection']]['id_collection'];
            }
        }
        if(!empty($product['id_collection'])){
            if(!isset($my_pb_collections[$product['id_collection']])){
                $pb_collection = $pb_collections[$product['id_collection']];
                $collection = $this->createCollection($pb_collection,(!empty($product['id_my_parent_collection']) ? $product['id_my_parent_collection'] : 0));
                $product['id_my_collection'] = $collection->id_collection;
            }else{
                $product['id_my_collection'] = $my_pb_collections[$product['id_collection']]['id_collection'];
            }
        }
        return $product;
    }

    protected function createCollection($pb_collection,$id_parent)
    {
        $collection = new Collections();
        $collection->is_pb = 1;
        $collection->caption = $pb_collection['caption'];
        $collection->id_pb = $pb_collection['id_collection'];
        $collection->id_parent_pb = $pb_collection['id_parent'];
        $collection->ident = $pb_collection['ident'];
        $collection->id_parent = !empty($id_parent) ? $id_parent : 0;
        $collection->visible = 1;
        $collection->save(false);
        return $collection;
    }

    protected function createPrint(array $data){
        if(empty($data['is_my_print'])){
            $print = Prints::findOne([
                'id_print_pb' => $data['id_print']
            ]);
        }else{
            $print = Prints::findOne([
                'id_print_pb' => $data['id_print'],
                'is_my_print' => $data['is_my_print']
            ]);
        }
        if(!$print){
            $print = new Prints();
        }
        $print->id_print_pb = $data['id_print'];
        $print->date_bp = $data['date'];
        $print->caption = $data['caption'];
        $print->dop_caption = $data['dop_caption'];
        $print->art = $data['art'];
        $print->id_collection_pb = $data['id_collection'];
        $print->id_parent_collection_pb = $data['id_parent_collection'];
        $print->is18plus = $data['is18plus'] ? $data['is18plus'] : 0;

        if(!empty($data['is_my_print'])){
            $print->is_my_print = $data['is_my_print'];
        }
        if(!empty($data['id_my_collection'])){
            $print->id_my_collection = $data['id_my_collection'];
        }
        if(!empty($data['id_my_parent_collection'])){
            $print->id_my_parent_collection = $data['id_my_parent_collection'];
        }
        $print->save(false);
        return $print;
    }

    protected function addPrintProduct($print,array $product_data){
        $products = [];
        $except_arr = [8,3,66];
        if($product_data['id_type'] == 58 && !$product_data['id_sex']){
            array_push($except_arr,58);
        }
        if(in_array($product_data['id_type'],$except_arr)){
            $prod_art = $product_data['prod_art'];
            foreach ([1,2] as $gen_sex){
                $product = new PrintProducts();
                $product->id_print = $print->id_print;
                $product_data['id_sex'] = $gen_sex;
                $product_data['prod_art'] = $prod_art.'-'.$gen_sex;
                $product = $this->saveProduct($product,$product_data);
                $products[] = $product->art;
            }
        }else{
            $product = new PrintProducts();
            $product->id_print = $print->id_print;
            $product = $this->saveProduct($product,$product_data);
            $products[] = $product->art;
        }
        return $products;
    }

    protected function saveProduct(PrintProducts $product,$product_data){
        $ident = explode('-',$product_data['ident']);
        array_pop($ident);
        $ident = implode('-',$ident).'-'.$product->id_print;
        $product->id_print_pb = $product_data['id_print'];
        $product->id_product_pb = $product_data['id_product'];
        $product->art = $product_data['prod_art'];
        $product->id_type = $product_data['id_type'];
        $product->id_sex = $product_data['id_sex'];
        $product->m_photo = $product_data['m_photo'];
        $product->b_photo = $product_data['b_photo'];
        $product->price = $product_data['price'];
        $product->old_price = $product_data['old_price'];
        $product->ident = $ident;
        $product->colors_ar = $product_data['colors_ar'];
        if(!empty($product_data['is_my_product'])){
            $product->is_my_product = $product_data['is_my_product'];
        }
        $product->save(false);
        return $product;
    }

}