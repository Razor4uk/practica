<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle fa-4x mb-3" style="color: #c4a47a;"></i>
                    <h5><?= Html::encode($user->fullname) ?></h5>
                    <p class="text-muted"><?= Html::encode($user->email) ?></p>
                    <hr>
                    <div class="d-grid gap-2">
                        <?= Html::a('Редактировать профиль', ['update-profile'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Мои бронирования</h4>
                </div>
                <div class="card-body">
                    <?php if ($bookings): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Услуга</th>
                                        <th>Дата</th>
                                        <th>Время</th>
                                        <th>Статус</th>
                                        <th>Действие</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td>#<?= $booking->id ?></td>
                                        <td><?= Html::encode($booking->service->name ?? '—') ?></td>
                                        <td><?= Yii::$app->formatter->asDate($booking->booking_date) ?></td>
                                        <td><?= $booking->booking_time ?></td>
                                        <td>
                                            <span class="status-<?= $booking->status ?>">
                                                <?= $booking->getStatusLabel() ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!$booking->review && $booking->status == 'completed'): ?>
                                                <?= Html::a('Оставить отзыв', ['add-review', 'bookingId' => $booking->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                            <?php elseif ($booking->review): ?>
                                                <span class="text-success">Отзыв оставлен</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">У вас пока нет бронирований</p>
                        <div class="text-center">
                            <?= Html::a('Забронировать сейчас', ['/booking/index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Мои отзывы</h4>
                </div>
                <div class="card-body">
                    <?php if ($reviews): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $review->rating ? 'text-warning' : 'text-muted' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p><?= Html::encode($review->comment) ?></p>
                                <small class="text-muted">
                                    К бронированию #<?= $review->booking_id ?> от <?= Yii::$app->formatter->asDate($review->created_at) ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Вы еще не оставляли отзывы</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>