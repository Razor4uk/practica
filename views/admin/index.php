<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <div class="col-12 mb-4">
            <h1 class="h2">Панель администратора</h1>
            <p class="text-muted">Управление контентом и заявками</p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Новых заявок</h5>
                    <h2 class="display-4"><?= $newBookingsCount ?></h2>
                    <?= Html::a('Просмотр →', ['/admin/bookings'], ['class' => 'text-white']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Всего заявок</h5>
                    <h2 class="display-4"><?= $totalBookings ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Пользователей</h5>
                    <h2 class="display-4"><?= $totalUsers ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Отзывов</h5>
                    <h2 class="display-4"><?= $totalReviews ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Последние заявки</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Клиент</th>
                                    <th>Услуга</th>
                                    <th>Дата</th>
                                    <th>Статус</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentBookings as $booking): ?>
                                <tr>
                                    <td>#<?= $booking->id ?></td>
                                    <td><?= Html::encode($booking->client_name) ?></td>
                                    <td><?= Html::encode($booking->service->name ?? '—') ?></td>
                                    <td><?= Yii::$app->formatter->asDate($booking->booking_date) ?></td>
                                    <td><span class="status-<?= $booking->status ?>"><?= $booking->getStatusLabel() ?></span></td>
                                    <td>
                                        <?= Html::a('Изменить статус', ['/admin/update-booking-status', 'id' => $booking->id, 'status' => 'accepted'], ['class' => 'btn btn-sm btn-outline-success']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Быстрые действия</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('➕ Добавить новость', ['/admin/create-news'], ['class' => 'btn btn-outline-primary']) ?>
                        <?= Html::a('🖼️ Добавить фото в галерею', ['/admin/create-gallery'], ['class' => 'btn btn-outline-secondary']) ?>
                        <?= Html::a('📋 Управление услугами', ['/admin/services'], ['class' => 'btn btn-outline-info']) ?>
                        <?= Html::a('👥 Управление пользователями', ['/admin/users'], ['class' => 'btn btn-outline-warning']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>