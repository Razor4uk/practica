<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\News;

class NewsController extends Controller
{
    public function actionIndex()
    {
        $news = News::find()
            ->where(['is_active' => 1])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        $promotions = News::find()
            ->where(['is_active' => 1, 'type' => 'promotion'])
            ->andWhere(['<=', 'start_date', date('Y-m-d')])
            ->andWhere(['>=', 'end_date', date('Y-m-d')])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        return $this->render('index', [
            'news' => $news,
            'promotions' => $promotions,
        ]);
    }
    
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $model->views += 1;
        $model->save();
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }
    
    protected function findModel($id)
    {
        if (($model = News::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('Страница не найдена');
    }
}