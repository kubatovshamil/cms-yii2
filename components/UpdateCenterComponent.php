<?php


namespace app\components;
use app\models\UpdateCenter;
use yii\httpclient\Client;
use Yii;

class UpdateCenterComponent
{
    const UPDATES_PATH = '@app/runtime/updates';
    const UPDATES_LOG = '@app/runtime/logs/updates.log';
    public function find()
    {
        $client = new Client();
        $resp = $client->createRequest()->setHeaders([
            'Accept: application/json',
            'Content-Type: application/json',
        ])
        ->setMethod('get')
        ->setUrl(\Yii::$app->params['updateCenterUrl'])->setData([
            'version' => \Yii::$app->params['cmsVersion']
        ])->send();
        return $resp->getData();
    }

    public function installUpdates($code)
    {
        $client = new Client();
        $resp = $client->createRequest()->setHeaders([
            'Accept: application/json',
            'Content-Type: application/json',
        ])
        ->setMethod('get')
        ->setUrl(\Yii::$app->params['updateCenterUrl'].'/get-updates')->setData([
            'code' => $code
        ])->send();
        $resp_data = $resp->getData();
        if(!empty($resp_data['data']['updates'])){
            $this->install($resp_data['data']['updates']);
        }
        return $resp->getData();
    }

    public function install(array $updates)
    {
        foreach ($updates as $update){
            $arhiv = $this->download($update);
            if($arhiv){
                $this->unzipAndRebaseFiles($update['code'],$arhiv);
                $this->saveDb($update);
            }
        }
    }

    public function download($update){
        $arrContextOptions = [
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
            ],
        ];
        $arhiv = file_get_contents(\Yii::$app->params['updateCenterUrl'].'/download-arhive?code='.$update['code'],false, stream_context_create($arrContextOptions));
        if(!file_exists(\Yii::getAlias(self::UPDATES_PATH))){
            mkdir(\Yii::getAlias(self::UPDATES_PATH),0777);
        }
        file_put_contents(\Yii::getAlias(self::UPDATES_PATH.'/'.$update['arhive']),$arhiv);
        if(file_exists(\Yii::getAlias(self::UPDATES_PATH.'/'.$update['arhive']))){
            return \Yii::getAlias(self::UPDATES_PATH.'/'.$update['arhive']);
        }
        return false;
    }

    public function unzipAndRebaseFiles($code,$arhiv)
    {
        $zip = new \ZipArchive;
        $map_data = [];
        $migrate = [];
        if ($zip->open($arhiv))
        {
            for($i = 0; $i < $zip->numFiles; $i++)
            {
                $map_data[$i] = $zip->getNameIndex($i);
                if(file_exists(\Yii::getAlias('@app/'.$map_data[$i]))){
                   if(!is_dir(\Yii::getAlias('@app/'.$map_data[$i]))){
                       $file = \Yii::getAlias('@app/'.$map_data[$i]);
                       $content = $zip->getFromIndex($i);
                       $this->logger([
                           $code => [
                                'file' => [
                                    'path' => $file,
                                    'from' => file_get_contents($file),
                                    'to' => $content
                                ]
                           ]
                       ]);
                       file_put_contents($file,$content);
                       $file_dir = explode('/',dirname($file));
                       $file_dir = end($file_dir);
                       if($file_dir == 'migrations'){
                           $migrate[] = $file;
                       }
                   }
                }else{
                    $is_dir = (substr($map_data[$i], -1, 1) == '/') ? true : false;
                    if($is_dir){
                        mkdir(\Yii::getAlias('@app/'.$map_data[$i]));
                    }else{
                        $file = \Yii::getAlias('@app/'.$map_data[$i]);
                        $content = $zip->getFromIndex($i);
                        $this->logger([
                            $code => [
                                'file' => [
                                    'path' => $file,
                                    'from' => '',
                                    'to' => $content
                                ]
                            ]
                        ]);
                        file_put_contents($file,$content);
                        $file_dir = explode('/',dirname($file));
                        $file_dir = end($file_dir);
                        if($file_dir == 'migrations'){
                            $migrate[] = $file;
                        }
                    }
                }
            }
            if(!empty($migrate)){
                $this->runMigrates($code,$migrate);
            }
        }
    }

    public function logger($data){
        $data = date('Y-m-d H:i:s').' '.json_encode($data).PHP_EOL;
        file_put_contents(\Yii::getAlias(self::UPDATES_LOG),$data,FILE_APPEND);
    }

    public function saveDb($update)
    {
        $new_update = new UpdateCenter();
        $new_update->code = $update['code'];
        $new_update->install = 1;
        $new_update->params = serialize($update);
        $new_update->save(false);
    }

    public function runMigrates($code,$migrate){
          if(!empty($migrate)){
              foreach ($migrate as $file){
                  if(file_exists($file)){
                      $migrations = include $file;
                      if(!empty($migrations) && is_array($migrations)){
                          foreach ($migrations as $migrate){
                              $query = trim($migrate);
                              try{
                                  Yii::$app->db->createCommand($query)->execute();
                                  $this->logger([
                                      $code => [
                                          'migration' => $query
                                      ]
                                  ]);
                              }catch (\Exception $e){
                                  $this->logger([
                                      $code => [
                                          'migration' => $e->getMessage()
                                      ]
                                  ]);
                              }
                          }
                      }
                  }
              }
          }
    }
}