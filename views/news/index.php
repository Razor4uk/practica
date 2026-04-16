<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">Новости и акции</h1>
            <p class="lead">Следите за нашими новостями и специальными предложениями</p>
        </div>
    </div>
    
    <?php if ($promotions): ?>
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">🔥 Акции</h2>
        </div>
        <?php foreach ($promotions as $item): ?>
        <div class="col-md-6 mb-4">
            <div class="card border-danger h-100">
                <div class="card-header bg-danger text-white">
                    <span class="badge bg-light text-danger">Действует до <?= Yii::$app->formatter->asDate($item->end_date) ?></span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?= Html::encode($item->title) ?></h3>
                    <p class="card-text"><?= Html::encode(substr($item->content, 0, 200)) ?>...</p>
                    <?= Html::a('Подробнее об акции →', ['view', 'id' => $item->id], ['class' => 'btn btn-danger']) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-12">
            <h2 class="section-title">📰 Новости студии</h2>
        </div>
        <?php foreach ($news as $item): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if ($item->image): ?>
                <img src="<?= $item->image ?>" class="card-img-top" alt="<?= Html::encode($item->title) ?>" style="height: 200px; object-fit: cover;">
                <?php else: ?>
                <div class="bg-secondary" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-camera fa-3x text-white"></i>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        <i class="far fa-calendar-alt"></i> <?= Yii::$app->formatter->asDate($item->created_at) ?>
                        <i class="far fa-eye ms-2"></i> <?= $item->views ?>
                    </div>
                    <h5 class="card-title"><?= Html::encode($item->title) ?></h5>
                    <p class="card-text"><?= Html::encode(substr(strip_tags($item->content), 0, 120)) ?>...</p>
                    <?= Html::a('Читать далее →', ['view', 'id' => $item->id], ['class' => 'btn btn-link p-0']) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>