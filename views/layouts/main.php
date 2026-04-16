<?php
use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Breadcrumbs;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | Фотостудия «Мои истории»</title>
    <?php $this->head() ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: #333;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            padding: 1rem 0;
        }
        .hero-section {
            background: linear-gradient(135deg, #f5f5f0 0%, #e8e4d8 100%);
            padding: 80px 0;
        }
        .btn-primary {
            background: #c4a47a;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #b08f66;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-outline-primary {
            border: 2px solid #c4a47a;
            color: #c4a47a;
            border-radius: 30px;
            padding: 10px 28px;
        }
        .btn-outline-primary:hover {
            background: #c4a47a;
            border-color: #c4a47a;
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .footer {
            background: #1a1a1a;
            color: #999;
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #c4a47a;
        }
        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: #c4a47a;
        }
        .status-new { background: #ffc107; color: #000; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .status-accepted { background: #17a2b8; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .status-completed { background: #28a745; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .status-cancelled { background: #dc3545; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => 'Мои истории',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar navbar-expand-lg navbar-light'],
]);

if (Yii::$app->user->isGuest) {
    $menuItems = [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'О студии', 'url' => ['/site/about']],
        ['label' => 'Услуги', 'url' => ['/site/services']],
        ['label' => 'Галерея', 'url' => ['/gallery/index']],
        ['label' => 'Новости', 'url' => ['/news/index']],
        ['label' => 'Контакты', 'url' => ['/site/contacts']],
        ['label' => 'Забронировать', 'url' => ['/booking/index'], 'linkOptions' => ['class' => 'btn btn-primary ms-2', 'style' => 'color: white;']],
        ['label' => 'Вход', 'url' => ['/auth/login']],
        ['label' => 'Регистрация', 'url' => ['/auth/register']],
    ];
} else {
    $menuItems = [
        ['label' => 'Главная', 'url' => ['/site/index']],
        ['label' => 'О студии', 'url' => ['/site/about']],
        ['label' => 'Услуги', 'url' => ['/site/services']],
        ['label' => 'Галерея', 'url' => ['/gallery/index']],
        ['label' => 'Новости', 'url' => ['/news/index']],
        ['label' => 'Контакты', 'url' => ['/site/contacts']],
        ['label' => 'Забронировать', 'url' => ['/booking/index'], 'linkOptions' => ['class' => 'btn btn-primary ms-2', 'style' => 'color: white;']],
        ['label' => 'Личный кабинет', 'url' => ['/cabinet/index']],
    ];
    
    if (Yii::$app->user->identity->isAdmin()) {
        $menuItems[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
    }
    
    $menuItems[] = [
        'label' => 'Выход (' . Yii::$app->user->identity->username . ')',
        'url' => ['/auth/logout'],
        'linkOptions' => ['data-method' => 'post']
    ];
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto'],
    'items' => $menuItems,
]);
NavBar::end();
?>

<div class="container-fluid p-0">
    <?= Breadcrumbs::widget([
        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        'options' => ['class' => 'breadcrumb bg-light p-3 px-5 m-0 rounded-0'],
        'homeLink' => ['label' => 'Главная', 'url' => ['/site/index']],
    ]) ?>
    
    <?= $content ?>
</div>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>Фотостудия «Мои истории»</h5>
                <p>Создаем истории, которые остаются в кадрах уже более 5 лет.</p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-vk fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-telegram fa-lg"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6>Навигация</h6>
                <ul class="list-unstyled">
                    <li><a href="/site/about" class="text-secondary">О нас</a></li>
                    <li><a href="/site/services" class="text-secondary">Услуги</a></li>
                    <li><a href="/gallery/index" class="text-secondary">Галерея</a></li>
                    <li><a href="/booking/index" class="text-secondary">Бронирование</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Контакты</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt me-2"></i> г. Москва, ул. Тверская, 15</li>
                    <li><i class="fas fa-phone me-2"></i> +7(999)123-45-67</li>
                    <li><i class="fas fa-envelope me-2"></i> info@moi-istorii.ru</li>
                    <li><i class="fas fa-clock me-2"></i> Ежедневно 10:00 - 22:00</li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Подпишитесь на новости</h6>
                <form action="/site/subscribe" method="post">
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="Ваш email" required>
                        <button class="btn btn-primary" type="submit">→</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center">
            <small>&copy; Фотостудия «Мои истории» <?= date('Y') ?>. Все права защищены.</small>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>