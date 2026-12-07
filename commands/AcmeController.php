<?php


namespace app\commands;

use yii\console\Controller;
use yii\console\ExitCode;
use League\Flysystem\Filesystem;
use League\Flysystem\Adapter\Local;
use Afosto\Acme\Client;

class AcmeController extends Controller
{
    public $root_path = '@app/web';
    /**
     * @example yii acme/install-ssl
     */
    public function actionInstallSsl()
    {
        echo 'run command acme/install-ssl'.PHP_EOL;
        $adapter = new Local(\Yii::getAlias($this->root_path));
        $filesystem = new Filesystem($adapter);
        $client = new Client([
            'username' => \Yii::$app->params['pb_shop_admin_email'],
            'fs'       => $filesystem,
            'mode'     => Client::MODE_STAGING, // MODE_LIVE , use for production
        ]);
        $domain = 'cms.printbar.ru';
        $order = $client->createOrder([$domain]);
        $authorizations = $client->authorize($order);
        $auth_path = $this->makeAuthCertDir();
        if(!empty($authorizations) && is_array($authorizations)){
            foreach ($authorizations as $authorization){
                $file = $authorization->getFile();
                file_put_contents($auth_path.'/'.$file->getFilename(), $file->getContents());
                if (!$client->selfTest($authorization, Client::VALIDATION_HTTP)) {
                    throw new \Exception('Could not verify ownership via HTTP');
                }else{
                    echo 'validate success'.PHP_EOL;
                    $client->validate($authorization->getHttpChallenge(), 15);
                    if ($client->isReady($order)) {
                        $certificate = $client->getCertificate($order);
                        if($certificate){
                            $crt_path = $this->makeCrtPath();
                            file_put_contents($crt_path.'/'.$domain.'.cert', $certificate->getCertificate());
                            file_put_contents($crt_path.'/'.$domain.'.key', $certificate->getPrivateKey());
                        }
                    }else{
                        throw new \Exception('Request validation error');
                    }
                }
            }
        }
        return ExitCode::OK;
    }

    protected function makeAuthCertDir(){
        $root_dir = \Yii::getAlias($this->root_path);
        if(!file_exists($root_dir.'/.well-known')){
            mkdir($root_dir.'/.well-known');
        }
        if(!file_exists($root_dir.'/.well-known/acme-challenge')){
            mkdir($root_dir.'/.well-known/acme-challenge');
        }
        return $root_dir.'/.well-known/acme-challenge';
    }

    protected function makeCrtPath(){
        $root_dir = \Yii::getAlias('@app');
        if(!file_exists($root_dir.'/ssl-crt')){
            mkdir($root_dir.'/ssl-crt');
        }
        return $root_dir.'/ssl-crt';
    }
}