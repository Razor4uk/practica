<?php
use yii\helpers\Html;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">О фотостудии «Мои истории»</h1>
            <p class="lead">Мы создаем пространство, где рождаются незабываемые кадры</p>
        </div>
    </div>
    
    <!-- История и миссия -->
    <div class="row mb-5">
        <div class="col-md-6">
            <h2 class="section-title">Наша история</h2>
            <p style="font-size: 1.1rem; line-height: 1.8;">
                Фотостудия «Мои истории» открыла свои двери в 2019 году. Мы начинали с одного зала и 
                мечты создать уютное пространство для творческих людей. Сегодня это современная студия 
                с двумя профессиональными залами, командой опытных фотографов и тысячами довольных клиентов.
            </p>
            <p style="font-size: 1.1rem; line-height: 1.8;">
                Наша миссия — помогать людям сохранять важные моменты жизни в красивых и искренних фотографиях. 
                Мы верим, что каждая история заслуживает быть рассказанной, а каждый кадр — быть совершенным.
            </p>
        </div>
        <div class="col-md-6">
            <img src="https://via.placeholder.com/600x400/e8e4d8/ffffff?text=Наша+студия" class="img-fluid rounded shadow" alt="Наша студия">
        </div>
    </div>
    
    <!-- Команда -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="section-title">Наша команда</h2>
            <p>Профессионалы, которые любят своё дело</p>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <img src="https://via.placeholder.com/150/c4a47a/ffffff?text=Фото" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5>Анна Петрова</h5>
                    <p class="text-muted">Основатель студии</p>
                    <small>Фотограф с 10-летним опытом, специализируется на семейных и портретных съёмках</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <img src="https://via.placeholder.com/150/c4a47a/ffffff?text=Фото" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5>Дмитрий Соколов</h5>
                    <p class="text-muted">Главный фотограф</p>
                    <small>Мастер репортажной и свадебной съёмки, победитель конкурсов</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <img src="https://via.placeholder.com/150/c4a47a/ffffff?text=Фото" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5>Екатерина Морозова</h5>
                    <p class="text-muted">Администратор</p>
                    <small>Организует бронирования и всегда рада помочь с выбором</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <img src="https://via.placeholder.com/150/c4a47a/ffffff?text=Фото" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5>Максим Волков</h5>
                    <p class="text-muted">Ретушер</p>
                    <small>Профессиональная обработка и цветокоррекция</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Оборудование -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Оборудование и технологии</h2>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5><i class="fas fa-camera"></i> Камеры</h5>
                    <p>Canon EOS R5, Sony A7IV, Nikon Z9 — профессиональные камеры для съемки в любых условиях</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5><i class="fas fa-lightbulb"></i> Свет</h5>
                    <p>Godox, Profoto — профессиональный студийный свет, софтбоксы, октобоксы, отражатели</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5><i class="fas fa-palette"></i> Реквизит</h5>
                    <p>Более 50 видов реквизита: фоны, стулья, декорации, ткани, аксессуары</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Отзывы клиентов -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="section-title">Отзывы наших клиентов</h2>
        </div>
        
        <?php if (isset($reviews) && $reviews): ?>
            <?php foreach ($reviews as $review): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= $review->rating ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="card-text">"<?= Html::encode($review->comment) ?>"</p>
                        <footer class="blockquote-footer mt-2">
                            <?= Html::encode($review->user->fullname) ?>
                            <small><?= Yii::$app->formatter->asDate($review->created_at, 'd MMMM Y') ?></small>
                        </footer>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>Пока нет отзывов. Будьте первыми!</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Преимущества -->
    <div class="row">
        <div class="col-12">
            <div class="bg-light p-5 rounded">
                <h3 class="text-center mb-4">Почему выбирают нас?</h3>
                <div class="row">
                    <div class="col-md-4 text-center">
                        <i class="fas fa-clock fa-3x mb-3" style="color: #c4a47a;"></i>
                        <h5>Удобное расписание</h5>
                        <p>Работаем ежедневно с 10:00 до 22:00</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-map-marker-alt fa-3x mb-3" style="color: #c4a47a;"></i>
                        <h5>Удобное расположение</h5>
                        <p>В центре Москвы, 5 минут от метро</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-star fa-3x mb-3" style="color: #c4a47a;"></i>
                        <h5>Гарантия качества</h5>
                        <p>Возврат средств, если вы недовольны</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>