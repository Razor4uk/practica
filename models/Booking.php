<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Booking extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%bookings}}';
    }

    public function rules()
    {
        return [
            [['service_id', 'booking_date', 'booking_time', 'payment_method', 'client_name', 'client_phone', 'client_email'], 'required'],
            [['user_id', 'service_id', 'persons_count'], 'integer'],
            [['booking_date', 'booking_time'], 'safe'],
            [['wishes'], 'string'],
            [['hall_type', 'time_slot', 'photoshoot_type', 'payment_method', 'status'], 'string', 'max' => 50],
            [['client_name', 'client_email'], 'string', 'max' => 255],
            [['client_phone'], 'string', 'max' => 20],
            ['client_email', 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'service_id' => 'Услуга',
            'hall_type' => 'Зал',
            'time_slot' => 'Длительность',
            'photoshoot_type' => 'Тип фотосессии',
            'booking_date' => 'Дата',
            'booking_time' => 'Время',
            'persons_count' => 'Количество человек',
            'wishes' => 'Пожелания',
            'payment_method' => 'Способ оплаты',
            'status' => 'Статус',
            'client_name' => 'Ваше имя',
            'client_phone' => 'Телефон',
            'client_email' => 'Email',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getService()
    {
        return $this->hasOne(Service::class, ['id' => 'service_id']);
    }

    public function getReview()
    {
        return $this->hasOne(Review::class, ['booking_id' => 'id']);
    }

    public function getStatusLabel()
    {
        $labels = [
            'new' => 'Новая',
            'accepted' => 'Принята',
            'completed' => 'Услуга оказана',
            'cancelled' => 'Отменена',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusClass()
    {
        $classes = [
            'new' => 'warning',
            'accepted' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];
        return $classes[$this->status] ?? 'secondary';
    }
}