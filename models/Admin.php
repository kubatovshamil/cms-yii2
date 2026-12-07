<?php


namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "admin".
 *
 * @property string $username
 * @property string $password
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $authKey
 * @property string|null $created_at
 * @property string|null $updated_at
 */

class Admin extends ActiveRecord implements IdentityInterface
{

    public static function tableName()
    {
        return '{{%admin}}';
    }

    public function rules()
    {
        return [
            [['username','password'],'required'],
            ['username','unique','targetClass' => '\app\Models\Admin','message'=>'Пользователь с таким логином существует.'],
            [['first_name','last_name','authKey'],'string'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return self::findOne(['accessToken' => $token]);
    }


    public function getId()
    {
        return $this->id;
    }


    public function getAuthKey()
    {
        return $this->authKey;
    }


    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    public function validatePassword($password)
    {
        return \Yii::$app->security->validatePassword($password,$this->password);
    }

    public static function findByUsername($username)
    {
        return self::findOne(['username' => $username]);
    }

    public function setPassword($password)
    {
        $this->password = \Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->authKey = \Yii::$app->security->generateRandomString();
    }

    public static function createAdmin($username,$password,$first_name='')
    {
        $admin = new Admin();
        $admin->username = $username;
        $admin->password = \Yii::$app->security->generatePasswordHash($password);
        if($first_name){
            $admin->first_name = $first_name;
        }
        $admin->save(false);
        return $admin->id;
    }
}