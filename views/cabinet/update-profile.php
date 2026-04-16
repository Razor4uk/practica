<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h3 class="mb-0">Редактирование профиля</h3>
                    <p class="text-muted mb-0">Измените свои персональные данные</p>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?= $form->field($user, 'fullname')->textInput(['placeholder' => 'Иванов Иван Иванович']) ?>
                    
                    <?= $form->field($user, 'phone')->textInput(['placeholder' => '+7(999)999-99-99']) ?>
                    
                    <?= $form->field($user, 'email')->textInput(['placeholder' => 'example@mail.ru']) ?>
                    
                    <?= $form->field($user, 'username')->textInput(['disabled' => true, 'class' => 'form-control bg-light']) ?>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> <strong>Примечание:</strong> Логин и пароль нельзя изменить в этом разделе.
                    </div>
                    
                    <div class="form-group text-center mt-4">
                        <?= Html::submitButton('Сохранить изменения', ['class' => 'btn btn-primary btn-lg px-5']) ?>
                        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-secondary btn-lg px-5 ms-2']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>