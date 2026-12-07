<?php

namespace app\models;
use Yii;
/**
 * This is the model class for table "static_pages".
 *
 * @property int $id_page
 * @property string $title
 * @property string $url
 * @property string $ident
 * @property string $h1
 * @property string $keywords
 * @property string $description
 * @property string $meta
 * @property string $content
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * @property int $is_deleted
 * @property int $public
 */
class StaticPages extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'static_pages';
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'url', 'h1', 'keywords', 'description', 'content'], 'required'],
            [['keywords', 'description', 'content'], 'string'],
            [['created_at', 'updated_at', 'deleted_at','ident','meta'], 'safe'],
            [['is_deleted','public'], 'integer'],
            [['title', 'url', 'h1'], 'string', 'max' => 255],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_page' => 'ID',
            'title' => 'Название (title)',
            'url' => 'URL',
            'h1' => 'Заголовок h1',
            'keywords' => 'Ключевые слова',
            'description' => 'Мета Description',
            'content' => 'Контент',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
            'deleted_at' => 'Удалена',
            'is_deleted' => 'Is Deleted',
            'public' => 'Опубликовать'
        ];
    }

    public function beforeSave($insert)
    {
        $this->ident = trim($this->url,'/');
        $this->meta = !empty($this->meta) ? serialize($this->meta) : serialize([]);
        return parent::beforeSave($insert);
    }
}
