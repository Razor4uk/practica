<?php

namespace app\models;

use yii\db\ActiveRecord;

class Gallery extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%gallery}}';
    }
    
    public function rules()
    {
        return [
            [['image', 'category'], 'required'],
            [['title', 'image', 'category', 'style', 'hall_type'], 'string', 'max' => 255],
            [['sort_order'], 'integer'],
            [['is_active'], 'boolean'],
        ];
    }
}