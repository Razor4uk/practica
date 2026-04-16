<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\User;
use app\models\Booking;
use app\models\Review;

class CabinetController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $bookings = Booking::find()
            ->where(['user_id' => $user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        $reviews = Review::find()
            ->where(['user_id' => $user->id])
            ->all();
            
        return $this->render('index', [
            'user' => $user,
            'bookings' => $bookings,
            'reviews' => $reviews,
        ]);
    }

    public function actionUpdateProfile()
    {
        $user = Yii::$app->user->identity;
        $user->scenario = 'update';
        
        if ($user->load(Yii::$app->request->post()) && $user->save()) {
            Yii::$app->session->setFlash('success', 'Профиль успешно обновлен!');
            return $this->redirect(['index']);
        }
        
        return $this->render('update-profile', ['user' => $user]);
    }

    public function actionAddReview($bookingId)
    {
        $booking = Booking::findOne($bookingId);
        
        if (!$booking || $booking->user_id != Yii::$app->user->id) {
            throw new NotFoundHttpException('Бронирование не найдено');
        }
        
        $review = Review::findOne(['booking_id' => $bookingId]);
        if (!$review) {
            $review = new Review();
            $review->user_id = Yii::$app->user->id;
            $review->booking_id = $bookingId;
        }
        
        if ($review->load(Yii::$app->request->post()) && $review->save()) {
            Yii::$app->session->setFlash('success', 'Спасибо за ваш отзыв! Он будет опубликован после проверки администратором.');
            return $this->redirect(['index']);
        }
        
        return $this->render('add-review', [
            'review' => $review,
            'booking' => $booking,
        ]);
    }
}