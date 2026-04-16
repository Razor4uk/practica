<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Booking;
use app\models\News;
use app\models\Gallery;
use app\models\User;
use app\models\Review;
use app\models\Service;
use yii\web\UploadedFile;

class AdminController extends Controller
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
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isAdmin();
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete-booking' => ['post'],
                    'delete-news' => ['post'],
                    'delete-gallery' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $newBookingsCount = Booking::find()->where(['status' => 'new'])->count();
        $totalBookings = Booking::find()->count();
        $totalUsers = User::find()->count();
        $totalReviews = Review::find()->count();
        
        $recentBookings = Booking::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();
            
        return $this->render('index', [
            'newBookingsCount' => $newBookingsCount,
            'totalBookings' => $totalBookings,
            'totalUsers' => $totalUsers,
            'totalReviews' => $totalReviews,
            'recentBookings' => $recentBookings,
        ]);
    }

    public function actionBookings()
    {
        $bookings = Booking::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        return $this->render('bookings', ['bookings' => $bookings]);
    }

    public function actionUpdateBookingStatus($id, $status)
    {
        $booking = Booking::findOne($id);
        if ($booking) {
            $booking->status = $status;
            $booking->save();
            Yii::$app->session->setFlash('success', 'Статус заявки обновлен');
        }
        return $this->redirect(['bookings']);
    }

    public function actionNews()
    {
        $news = News::find()->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('news', ['news' => $news]);
    }

    public function actionCreateNews()
    {
        $model = new News();
        
        if ($model->load(Yii::$app->request->post())) {
            $model->image = UploadedFile::getInstance($model, 'image');
            if ($model->image && $model->validate()) {
                $path = 'uploads/news/' . time() . '.' . $model->image->extension;
                $model->image->saveAs($path);
                $model->image = $path;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Новость создана');
                return $this->redirect(['news']);
            }
        }
        
        return $this->render('create-news', ['model' => $model]);
    }

    public function actionUpdateNews($id)
    {
        $model = News::findOne($id);
        
        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'image');
            if ($image && $model->validate()) {
                $path = 'uploads/news/' . time() . '.' . $image->extension;
                $image->saveAs($path);
                $model->image = $path;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Новость обновлена');
                return $this->redirect(['news']);
            }
        }
        
        return $this->render('update-news', ['model' => $model]);
    }

    public function actionDeleteNews($id)
    {
        $model = News::findOne($id);
        if ($model) {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Новость удалена');
        }
        return $this->redirect(['news']);
    }

    public function actionGallery()
    {
        $items = Gallery::find()->orderBy(['sort_order' => SORT_ASC])->all();
        return $this->render('gallery', ['items' => $items]);
    }

    public function actionCreateGallery()
    {
        $model = new Gallery();
        
        if ($model->load(Yii::$app->request->post())) {
            $model->image = UploadedFile::getInstance($model, 'image');
            if ($model->image && $model->validate()) {
                $path = 'uploads/gallery/' . time() . '.' . $model->image->extension;
                $model->image->saveAs($path);
                $model->image = $path;
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Изображение добавлено');
                    return $this->redirect(['gallery']);
                }
            }
        }
        
        return $this->render('create-gallery', ['model' => $model]);
    }

    public function actionDeleteGallery($id)
    {
        $model = Gallery::findOne($id);
        if ($model) {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Изображение удалено');
        }
        return $this->redirect(['gallery']);
    }

    public function actionReviews()
    {
        $reviews = Review::find()
            ->with(['user', 'booking'])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        return $this->render('reviews', ['reviews' => $reviews]);
    }

    public function actionApproveReview($id)
    {
        $review = Review::findOne($id);
        if ($review) {
            $review->is_approved = 1;
            $review->save();
            Yii::$app->session->setFlash('success', 'Отзыв одобрен');
        }
        return $this->redirect(['reviews']);
    }

    public function actionUsers()
    {
        $users = User::find()->all();
        return $this->render('users', ['users' => $users]);
    }

    public function actionServices()
    {
        $services = Service::find()->orderBy(['sort_order' => SORT_ASC])->all();
        return $this->render('services', ['services' => $services]);
    }

    public function actionUpdateService($id)
    {
        $model = Service::findOne($id);
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Услуга обновлена');
            return $this->redirect(['services']);
        }
        
        return $this->render('update-service', ['model' => $model]);
    }
}