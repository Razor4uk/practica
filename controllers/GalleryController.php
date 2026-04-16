<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Gallery;

class GalleryController extends Controller
{
    public function actionIndex()
    {
        $categories = [
            'portrait' => 'Портреты',
            'family' => 'Семейные',
            'wedding' => 'Свадебные',
            'kids' => 'Детские',
        ];
        
        $selectedCategory = \Yii::$app->request->get('category', 'portrait');
        $selectedStyle = \Yii::$app->request->get('style');
        $selectedHall = \Yii::$app->request->get('hall');
        
        $query = Gallery::find()->where(['is_active' => 1]);
        
        if ($selectedCategory) {
            $query->andWhere(['category' => $selectedCategory]);
        }
        
        if ($selectedStyle) {
            $query->andWhere(['style' => $selectedStyle]);
        }
        
        if ($selectedHall) {
            $query->andWhere(['hall_type' => $selectedHall]);
        }
        
        $galleries = $query->orderBy(['sort_order' => SORT_ASC])->all();
        
        // Получаем уникальные стили и залы для фильтров
        $styles = Gallery::find()->select(['style'])->where(['is_active' => 1])->andWhere(['not', ['style' => null]])->distinct()->column();
        $halls = Gallery::find()->select(['hall_type'])->where(['is_active' => 1])->andWhere(['not', ['hall_type' => null]])->distinct()->column();
        
        return $this->render('index', [
            'galleries' => $galleries,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'selectedStyle' => $selectedStyle,
            'selectedHall' => $selectedHall,
            'styles' => $styles,
            'halls' => $halls,
        ]);
    }
}