<?php

namespace app\models;

use yii\db\ActiveRecord;

class Review extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%reviews}}';
    }
    
    public function rules()
    {
        return [
            [['user_id', 'rating'], 'required'],
            [['user_id', 'booking_id', 'rating'], 'integer'],
            [['comment'], 'string'],
            [['is_approved'], 'boolean'],
            ['rating', 'in', 'range' => [1, 2, 3, 4, 5]],
        ];
    }
    
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
    
    public function getBooking()
    {
        return $this->hasOne(Booking::class, ['id' => 'booking_id']);
    }
}