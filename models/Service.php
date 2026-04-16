<?php

namespace app\models;

use yii\db\ActiveRecord;

class Service extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%services}}';
    }
    
    public function rules()
    {
        return [
            [['name', 'category', 'price'], 'required'],
            [['price', 'sort_order'], 'integer'],
            [['name', 'category', 'duration', 'hall_type'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['is_active'], 'boolean'],
        ];
    }
    
    public function getBookings()
    {
        return $this->hasMany(Booking::class, ['service_id' => 'id']);
    }
}