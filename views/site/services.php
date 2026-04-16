<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">Наши услуги</h1>
            <p class="lead">Профессиональная фотосъемка и аренда стильных фотозалов</p>
        </div>
    </div>
    
    <!-- Аренда залов -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Аренда фотозалов</h2>
            <p class="text-muted mb-4">Просторные и стильные залы для ваших съемок</p>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h3 class="mb-0">Малый зал</h3>
                    <small class="text-muted">Стиль минимализм, площадь 40 м²</small>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>25 минут</strong>
                            <span class="float-end price-tag">1 200 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>55 минут</strong>
                            <span class="float-end price-tag">2 000 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>2 часа</strong>
                            <span class="float-end price-tag">4 000 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>3 часа</strong>
                            <span class="float-end price-tag">6 000 ₽</span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <i class="fas fa-check-circle text-success"></i> Профессиональный свет<br>
                        <i class="fas fa-check-circle text-success"></i> Более 10 фонов<br>
                        <i class="fas fa-check-circle text-success"></i> Реквизит в подарок<br>
                        <i class="fas fa-check-circle text-success"></i> Зона ожидания
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Забронировать малый зал →', ['/booking/index'], ['class' => 'btn btn-outline-primary w-100']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h3 class="mb-0">Большой зал</h3>
                    <small class="text-muted">Стиль лофт, площадь 80 м²</small>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>25 минут</strong>
                            <span class="float-end price-tag">1 500 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>55 минут</strong>
                            <span class="float-end price-tag">2 500 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>2 часа</strong>
                            <span class="float-end price-tag">5 000 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>3 часа</strong>
                            <span class="float-end price-tag">7 500 ₽</span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <i class="fas fa-check-circle text-success"></i> Профессиональный свет<br>
                        <i class="fas fa-check-circle text-success"></i> Интерьерная съемка<br>
                        <i class="fas fa-check-circle text-success"></i> Гримерная комната<br>
                        <i class="fas fa-check-circle text-success"></i> Чайная зона
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Забронировать большой зал →', ['/booking/index'], ['class' => 'btn btn-outline-primary w-100']) ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Фотосессии -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Фотосессии</h2>
            <p class="text-muted mb-4">Профессиональная фотосъемка с нашими фотографами</p>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h3 class="mb-0">Малый зал</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>25 минут</strong>
                            <span class="float-end price-tag">6 000 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>55 минут</strong>
                            <span class="float-end price-tag">10 000 ₽</span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <i class="fas fa-camera"></i> Входит:<br>
                        - Услуги профессионального фотографа<br>
                        - 20+ обработанных фото<br>
                        - Все исходники
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Записаться на съёмку →', ['/booking/index'], ['class' => 'btn btn-outline-primary w-100']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <h3 class="mb-0">Большой зал</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong>25 минут</strong>
                            <span class="float-end price-tag">6 000 ₽</span>
                        </li>
                        <li class="mb-3">
                            <strong>55 минут</strong>
                            <span class="float-end price-tag">10 000 ₽</span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <i class="fas fa-camera"></i> Входит:<br>
                        - Услуги профессионального фотографа<br>
                        - 30+ обработанных фото<br>
                        - Все исходники<br>
                        - Помощь с позированием
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Записаться на съёмку →', ['/booking/index'], ['class' => 'btn btn-outline-primary w-100']) ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Дополнительные услуги -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">Дополнительные услуги</h2>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-magic fa-3x mb-3" style="color: #c4a47a;"></i>
                    <h4>Ретушь фотографий</h4>
                    <p>Профессиональная обработка и ретушь ваших фотографий</p>
                    <div class="price-tag">от 5 000 ₽</div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Заказать ретушь →', ['/booking/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-book fa-3x mb-3" style="color: #c4a47a;"></i>
                    <h4>Фотокниги</h4>
                    <p>Создание дизайнерских фотокниг и альбомов</p>
                    <div class="price-tag">от 3 000 ₽</div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Заказать фотокнигу →', ['/booking/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-star fa-3x mb-3" style="color: #c4a47a;"></i>
                    <h4>Съёмка "под ключ"</h4>
                    <p>Полная организация фотосессии: локация, стилист, визажист</p>
                    <div class="price-tag">договорная</div>
                </div>
                <div class="card-footer bg-white">
                    <?= Html::a('Узнать подробнее →', ['/booking/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Типы съемок -->
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h2 class="section-title">Виды съемок</h2>
            <p class="text-muted">Выберите подходящий формат для вашей истории</p>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user fa-2x mb-2" style="color: #c4a47a;"></i>
                    <h6>Портреты</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-2x mb-2" style="color: #c4a47a;"></i>
                    <h6>Семейные</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-heart fa-2x mb-2" style="color: #c4a47a;"></i>
                    <h6>Love Story</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-baby-carriage fa-2x mb-2" style="color: #c4a47a;"></i>
                    <h6>Детские</h6>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Блок с преимуществами -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="bg-light p-5 rounded text-center">
                <h3 class="mb-3">Не нашли нужную услугу?</h3>
                <p class="mb-4">Мы предлагаем индивидуальные условия и организуем съемку любой сложности</p>
                <?= Html::a('Связаться с нами', ['/site/contacts'], ['class' => 'btn btn-primary btn-lg']) ?>
            </div>
        </div>
    </div>
</div>