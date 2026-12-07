<?php

namespace app\modules\cms\controllers;

use app\components\Helper;
use app\models\AdminLogin;
use app\models\AppConfig;
use Yii;

class DefaultController extends Controller
{

    public $replaces = [
        '@app/views/{theme_path}',
        '@app/web/{theme_path}/css',
        '@app/web/{theme_path}/js',
    ];

    public $logo_path = '@app/web/img';

    public $allowedFileExtensions = ['jpg', 'gif', 'png'];

    public function actionIndex()
    {
        if(Yii::$app->request->isPost){
            $conf = AppConfig::findOne([
                'id' => 1
            ]);
            $action = Yii::$app->request->post('action');
            switch ($action){
                case 'api_params':
                    $conf->shop_id = Yii::$app->request->post('shop_id');
                    $conf->api_key = Yii::$app->request->post('api_key');
                    $conf->save(false);
                break;
                case 'site_params':
                    $conf->site_name = Yii::$app->request->post('site_name');
                    $conf->theme = Yii::$app->request->post('theme');
                    $conf->site_about = Yii::$app->request->post('site_about');
                    if($conf->css_prefix != Yii::$app->request->post('css_prefix')){
                        $repl_css_prefix = Yii::$app->request->post('css_prefix');
                        foreach ($this->replaces as $repl){
                            $repl = str_replace('{theme_path}',$conf->theme,$repl);
                            $tree = Helper::getDirectoryTree(Yii::getAlias($repl));
                            if(!empty($tree)){
                                foreach ($tree as $key => $value){
                                    if(is_array($value)){
                                        foreach ($value as $k => $v){
                                            Helper::replaceFileData($v,$conf->css_prefix.'_',$repl_css_prefix.'_');
                                        }
                                    }else{
                                        Helper::replaceFileData($value,$conf->css_prefix.'_',$repl_css_prefix.'_');
                                    }
                                }
                            }
                        }
                        $conf->css_prefix = Yii::$app->request->post('css_prefix');
                    }
                    if(!empty($_FILES['site_logo']) && !empty($_FILES['site_logo']['tmp_name'])){
                        $file = $_FILES['site_logo'];
                        $fileTmpPath = $file['tmp_name'];
                        $fileName = $file['name'];
                        $fileSize = $file['size'];
                        $fileType = $file['type'];
                        $fileNameCmps = explode(".", $fileName);
                        $fileExtension = strtolower(end($fileNameCmps));
                        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                        if (in_array($fileExtension, $this->allowedFileExtensions)) {
                            $uploadFileDir = Yii::getAlias($this->logo_path).'/';
                            $dest_path = $uploadFileDir . $newFileName;
                            if(move_uploaded_file($fileTmpPath, $dest_path)){
                                $conf->site_logo = $newFileName;
                            }
                        }
                    }
                    $conf->save(false);
                break;
                case 'delete_site_icon':
                    $logo = Yii::getAlias($this->logo_path).'/'.$conf->site_logo;
                    if(file_exists($logo)){
                        unlink($logo);
                        $conf->site_logo = '';
                        $conf->save();
                        return [
                            'success' => true
                        ];
                    }
                break;
            }
            return $this->redirect('/cms/index/');
        }
        return $this->render('index');
    }

    public function actionLogin()
    {
        $this->layout = 'default';
        if (!\Yii::$app->user->isGuest) {
            return $this->redirect('/cms/index/');
        }
        $model = new AdminLogin();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect('/cms/index/');
        } else {
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect('/cms/login/');
    }
}
