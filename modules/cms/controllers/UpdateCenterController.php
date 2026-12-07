<?php


namespace app\modules\cms\controllers;

use app\models\UpdateCenter;
use app\components\UpdateCenterComponent;
use yii\data\ArrayDataProvider;

class UpdateCenterController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index',[]);
    }

    public function actionFindUpdates()
    {
        $update_center = new UpdateCenterComponent();
        $updates = $update_center->find();
        $new_updates = [];
        $forced = [];
        if(!empty($updates['data']['updates'])){
            foreach ($updates['data']['updates'] as $update){
                $db_update = UpdateCenter::findOne([
                    'code' => $update['code']
                ]);
                if(!$db_update){
                    if(!empty($update['forced']) && $update['forced'] == 1){
                        $forced[] = $update['code'];
                    }else{
                        $new_updates[] = $update;
                    }
                }
            }
        }
        if(!empty($forced)){
            $update_center->installUpdates(implode(',',$forced));
        }
        $provider = new ArrayDataProvider([
            'allModels' => $new_updates,
            'pagination' => [
                'pageSize' => 100,
            ]
        ]);
        return [
            'count' => count($new_updates),
            'view' => $this->renderAjax('_view',['updatesData'=>$provider])
        ];
    }

    public function actionInstallUpdates(){
        $action =  \Yii::$app->request->post('action');
        switch ($action){
            case 'install_selected_updates':
                $codes = \Yii::$app->request->post('codes');
                if($codes){
                    $update_center = new UpdateCenterComponent();
                    $updates = $update_center->installUpdates($codes);
                    return [
                        'success' => true,
                        'message' => 'Обновления установлены.',
                        'updates' => $updates
                    ];
                }
            break;
        }
    }
}