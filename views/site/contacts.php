<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">Контакты</h1>
            <p class="lead">Мы всегда рады ответить на ваши вопросы</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Контактная информация</h3>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-map-marker-alt" style="color: #c4a47a;"></i> Адрес</h5>
                        <p class="text-muted">г. Москва, ул. Тверская, д. 15, м. Тверская / Пушкинская / Чеховская</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-phone" style="color: #c4a47a;"></i> Телефон</h5>
                        <p class="text-muted">
                            <a href="tel:+79991234567" class="text-decoration-none">+7 (999) 123-45-67</a>
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope" style="color: #c4a47a;"></i> Email</h5>
                        <p class="text-muted">
                            <a href="mailto:info@moi-istorii.ru" class="text-decoration-none">info@moi-istorii.ru</a>
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-clock" style="color: #c4a47a;"></i> Часы работы</h5>
                        <p class="text-muted">
                            Ежедневно: 10:00 - 22:00<br>
                            Без выходных
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fab fa-telegram-plane" style="color: #c4a47a;"></i> Мессенджеры</h5>
                        <p class="text-muted">
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fab fa-telegram"></i> Telegram
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-viber"></i> Viber
                            </a>
                        </p>
                    </div>
                    
                    <div>
                        <h5><i class="fas fa-share-alt" style="color: #c4a47a;"></i> Социальные сети</h5>
                        <div class="mt-2">
                            <a href="#" class="btn btn-dark me-2" style="background: #E4405F;">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="#" class="btn btn-dark me-2" style="background: #0077FF;">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                            <a href="#" class="btn btn-dark" style="background: #1DA1F2;">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Форма обратной связи</h3>
                    
                    <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Ваше имя *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Телефон</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+7(XXX)XXX-XX-XX">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Тема обращения *</label>
                        <select name="subject" class="form-select" required>
                            <option value="">Выберите тему</option>
                            <option value="question">Вопрос о услугах</option>
                            <option value="booking">Бронирование</option>
                            <option value="cooperation">Сотрудничество</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Сообщение *</label>
                        <textarea name="message" rows="5" class="form-control" required placeholder="Опишите ваш вопрос или предложение..."></textarea>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="agree" required>
                        <label class="form-check-label" for="agree">
                            Я согласен на обработку персональных данных
                        </label>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-paper-plane"></i> Отправить сообщение
                        </button>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <?php if (Yii::$app->session->hasFlash('contactSuccess')): ?>
                        <div class="alert alert-success mt-3">
                            <?= Yii::$app->session->getFlash('contactSuccess') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body p-0">
                    <div id="map" style="height: 400px; background: #e5e3df; border-radius: 10px; overflow: hidden;">
                        <iframe 
                            src="https://yandex.ru/map-widget/v1/?um=constructor%3A123456789&source=constructor" 
                            width="100%" 
                            height="100%" 
                            frameborder="0"
                            style="border:0;">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Как добраться -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4>Как добраться</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>🚇 На метро:</h6>
                            <p>Станции метро "Тверская", "Пушкинская" или "Чеховская". Выход к Тверской улице. Здание с вывеской "Мои истории", вход со двора.</p>
                        </div>
                        <div class="col-md-6">
                            <h6>🚗 На автомобиле:</h6>
                            <p>Бесплатная парковка для клиентов на прилегающей территории. Въезд с Большой Бронной улицы.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>