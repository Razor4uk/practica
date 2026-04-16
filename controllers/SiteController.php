<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\News;
use app\models\Gallery;
use app\models\Service;
use app\models\Review;
use app\models\Booking;

class SiteController extends Controller
{
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex()
    {
        $news = News::find()->where(['is_active' => 1])->orderBy(['created_at' => SORT_DESC])->limit(3)->all();
        $gallery = Gallery::find()->where(['is_active' => 1])->orderBy(['sort_order' => SORT_ASC])->limit(8)->all();
        $services = Service::find()->where(['category' => 'rent', 'is_active' => 1])->limit(4)->all();
        $reviews = Review::find()->where(['is_approved' => 1])->orderBy(['created_at' => SORT_DESC])->limit(6)->all();

        return $this->render('index', [
            'news' => $news,
            'gallery' => $gallery,
            'services' => $services,
            'reviews' => $reviews,
        ]);
    }

   public function actionAbout()
{
    $reviews = \app\models\Review::find()
        ->where(['is_approved' => 1])
        ->with('user')
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
        
    return $this->render('about', ['reviews' => $reviews]);
}

    public function actionServices()
    {
        $services = Service::find()->where(['is_active' => 1])->orderBy(['sort_order' => SORT_ASC])->all();
        
        $grouped = [
            'rent' => [],
            'photoshoot' => [],
            'retouch' => [],
            'photobook' => [],
        ];
        
        foreach ($services as $service) {
            $grouped[$service->category][] = $service;
        }
        
        return $this->render('services', ['grouped' => $grouped]);
    }

   public function actionContacts()
{
    $model = new \app\models\ContactForm();
    
    if ($model->load(Yii::$app->request->post()) && $model->validate()) {
        // Здесь можно отправить email или сохранить в БД
        Yii::$app->session->setFlash('contactSuccess', 'Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.');
        return $this->refresh();
    }
    
    return $this->render('contacts', ['model' => $model]);
}
}