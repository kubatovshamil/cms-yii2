<?php

namespace app\modules\cms\controllers;

use Yii;
use app\models\Orders;
use app\models\OrderSearch;
use app\models\OrderStatus;
use app\components\PrintBarApi;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * OrderController implements the CRUD actions for Orders model.
 */
class OrderController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->updateOrders();
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function updateOrders()
    {
        $cache = Yii::$app->cache->get('update_orders_status');
        if(!$cache){
            $time = time();
            Yii::$app->cache->add('update_orders_status',$time,60*60);
            $api = new PrintBarApi();
            $orders = Orders::find()->select(["number"])->where(['not in','status','2'])->orderBy(['created_at'=>SORT_DESC])->asArray()->all();
            $numbers = [];
            if($orders){
                foreach ($orders as $order){
                    $numbers[] = $order['number'];
                }
                $order_statuses = $api->request('getOrderStatuses',['order_number'=>implode(',',$numbers)])->get();
                if(!empty($order_statuses) && is_array($order_statuses)){
                    foreach ($order_statuses as $o_s){
                        $u_o = Orders::findOne(['number'=>(int)$o_s['number']]);
                        if($o_s['status_id'] == 56){
                            $u_o->status = 2;
                        }else{
                            $u_o->status = $o_s['status_group_id'];
                        }
                        $u_o->updated_at = date('Y-m-d H:i:s');
                        $u_o->save(false);
                    }
                }
            }
        }
    }

    /**
     * Displays a single Orders model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Orders model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Orders();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_order]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Orders model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_order]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Orders model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Orders model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Orders the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Orders::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
