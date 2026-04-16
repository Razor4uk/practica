<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class News extends ActiveRecord
{
    public $imageFile;
    
    public static function tableName()
    {
        return '{{%news}}';
    }
    
    public function rules()
    {
        return [
            [['title', 'content'], 'required'],
            [['content'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['type'], 'string', 'max' => 20],
            [['image'], 'string', 'max' => 255],
            [['is_active'], 'boolean'],
            [['views'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Заголовок',
            'content' => 'Содержание',
            'image' => 'Изображение',
            'imageFile' => 'Изображение',
            'type' => 'Тип',
            'is_active' => 'Активно',
            'start_date' => 'Дата начала',
            'end_date' => 'Дата окончания',
            'views' => 'Просмотры',
            'created_at' => 'Дата создания',
        ];
    }
    
    public function getTypeLabel()
    {
        $labels = [
            'news' => 'Новость',
            'promotion' => 'Акция',
        ];
        return $labels[$this->type] ?? $this->type;
    }
    
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->views = 0;
            }
            return true;
        }
        return false;
    }
}