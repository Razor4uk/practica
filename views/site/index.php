<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Фотостудия «Мои истории»</h1>
        <p class="lead mb-4">Пространство для творчества и вдохновения. Профессиональные залы, оборудование и фотографы.</p>
        <div>
            <?= Html::a('Забронировать зал', ['/booking/index'], ['class' => 'btn btn-primary btn-lg me-3']) ?>
            <?= Html::a('Записаться на съёмку', ['/booking/index'], ['class' => 'btn btn-outline-primary btn-lg']) ?>
        </div>
    </div>
</div>

<div class="container my-5">
    <?php if ($news): ?>
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Акции и новости</h2>
        </div>
        <?php foreach ($news as $item): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <?php if ($item->image): ?>
                <img src="<?= $item->image ?>" class="card-img-top" alt="<?= Html::encode($item->title) ?>">
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-<?= $item->type == 'promotion' ? 'danger' : 'secondary' ?> mb-2">
                        <?= $item->type == 'promotion' ? 'Акция' : 'Новость' ?>
                    </span>
                    <h5 class="card-title"><?= Html::encode($item->title) ?></h5>
                    <p class="card-text"><?= Html::encode(substr($item->content, 0, 100)) ?>...</p>
                    <?= Html::a('Подробнее →', ['/news/view', 'id' => $item->id], ['class' => 'btn btn-link p-0']) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="section-title">Почему выбирают нас</h2>
        </div>
        <div class="col-md-3 text-center">
            <div class="mb-3"><i class="fas fa-camera fa-3x" style="color: #c4a47a;"></i></div>
            <h5>Профессиональное оборудование</h5>
            <p>Студийный свет, фоны, реквизит высокого качества</p>
        </div>
        <div class="col-md-3 text-center">
            <div class="mb-3"><i class="fas fa-palette fa-3x" style="color: #c4a47a;"></i></div>
            <h5>Стильные интерьеры</h5>
            <p>4 уникальных зала для любых съемок</p>
        </div>
        <div class="col-md-3 text-center">
            <div class="mb-3"><i class="fas fa-users fa-3x" style="color: #c4a47a;"></i></div>
            <h5>Опытные фотографы</h5>
            <p>Команда профессионалов с портфолио</p>
        </div>
        <div class="col-md-3 text-center">
            <div class="mb-3"><i class="fas fa-clock fa-3x" style="color: #c4a47a;"></i></div>
            <h5>Удобное расположение</h5>
            <p>В центре города, рядом с метро</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Лучшие работы</h2>
        </div>
        <?php foreach ($gallery as $item): ?>
        <div class="col-md-3 mb-3">
            <div class="card">
                <img src="<?= $item->image ?>" class="card-img-top" alt="<?= Html::encode($item->title) ?>">
            </div>
        </div>
        <?php endforeach; ?>
        <div class="col-12 text-center mt-3">
            <?= Html::a('Смотреть все работы →', ['/gallery/index'], ['class' => 'btn btn-outline-primary']) ?>
        </div>
    </div>

    <div class="row mb-5 bg-light p-5 rounded">
        <div class="col-lg-6">
            <h3 class="mb-4">Быстрое бронирование</h3>
            <?php $form = ActiveForm::begin(['action' => ['/booking/index'], 'method' => 'get']); ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Выберите зал</label>
                    <select name="hall" class="form-select">
                        <option value="small">Малый зал</option>
                        <option value="big">Большой зал</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Дата</label>
                    <input type="date" name="date" class="form-control">
                </div>
            </div>
            <?= Html::submitButton('Забронировать', ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-lg-6">
            <div id="map" style="height: 300px; background: #ddd; border-radius: 10px;"></div>
        </div>
    </div>

    <?php if ($reviews): ?>
    <div class="row">
        <div class="col-12 text-center">
            <h2 class="section-title">Отзывы клиентов</h2>
        </div>
        <?php foreach ($reviews as $review): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?= $i <= $review->rating ? 'text-warning' : 'text-muted' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="card-text">"<?= Html::encode(substr($review->comment, 0, 150)) ?>"</p>
                    <footer class="blockquote-footer mt-2">
                        <?= Html::encode($review->user->fullname) ?>
                        <small><?= Yii::$app->formatter->asDate($review->created_at, 'd MMMM Y') ?></small>
                    </footer>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>