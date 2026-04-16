<?php
use yii\helpers\Html;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><?= Html::a('Главная', ['/site/index']) ?></li>
                    <li class="breadcrumb-item"><?= Html::a('Новости', ['index']) ?></li>
                    <li class="breadcrumb-item active"><?= Html::encode($model->title) ?></li>
                </ol>
            </nav>
            
            <div class="card shadow">
                <?php if ($model->image): ?>
                <img src="<?= $model->image ?>" class="card-img-top" alt="<?= Html::encode($model->title) ?>">
                <?php endif; ?>
                
                <div class="card-body">
                    <div class="mb-3">
                        <?php if ($model->type == 'promotion'): ?>
                            <span class="badge bg-danger">Акция</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Новость</span>
                        <?php endif; ?>
                        
                        <?php if ($model->start_date && $model->end_date): ?>
                            <span class="badge bg-warning text-dark ms-2">
                                <i class="far fa-calendar-alt"></i> 
                                <?= Yii::$app->formatter->asDate($model->start_date) ?> - <?= Yii::$app->formatter->asDate($model->end_date) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="display-5 mb-4"><?= Html::encode($model->title) ?></h1>
                    
                    <div class="text-muted mb-4">
                        <i class="far fa-calendar-alt"></i> Опубликовано: <?= Yii::$app->formatter->asDate($model->created_at) ?>
                        <i class="far fa-eye ms-3"></i> Просмотров: <?= $model->views ?>
                    </div>
                    
                    <div class="news-content" style="font-size: 1.1rem; line-height: 1.8;">
                        <?= nl2br(Html::encode($model->content)) ?>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-between">
                        <?= Html::a('← Назад к новостям', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                        <?= Html::a('Забронировать съёмку', ['/booking/index'], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>