<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Booking;
use app\models\Service;
use yii\web\NotFoundHttpException;

class BookingController extends Controller
{
    public function actionIndex()
    {
        $model = new Booking();
        
        // Если пользователь авторизован, заполняем его данные
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            $model->client_name = $user->fullname;
            $model->client_phone = $user->phone;
            $model->client_email = $user->email;
        }
        
        $services = Service::find()->where(['is_active' => 1])->all();
        
        if ($model->load(Yii::$app->request->post())) {
            if (!Yii::$app->user->isGuest) {
                $model->user_id = Yii::$app->user->id;
            }
            $model->status = 'new';
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.');
                return $this->redirect(['site/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при отправке заявки. Проверьте правильность заполнения полей.');
            }
        }
        
        return $this->render('index', [
            'model' => $model,
            'services' => $services,
        ]);
    }
    
    public function actionGetServices()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $category = Yii::$app->request->get('category');
        
        $services = Service::find()
            ->where(['category' => $category, 'is_active' => 1])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
            
        $result = [];
        foreach ($services as $service) {
            $result[] = [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->price,
                'duration' => $service->duration,
                'hall_type' => $service->hall_type,
            ];
        }
        
        return $result;
    }
}