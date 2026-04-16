<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h3 class="mb-0">Регистрация</h3>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?= $form->field($model, 'username')->textInput([
                        'placeholder' => 'Только латиница и цифры, не менее 9 символов'
                    ])->hint('Пример: john123456') ?>
                    
                    <?= $form->field($model, 'fullname')->textInput([
                        'placeholder' => 'Иванов Иван Иванович'
                    ])->hint('Только кириллица и пробелы') ?>
                    
                    <?= $form->field($model, 'phone')->textInput([
                        'placeholder' => '+7(999)999-99-99'
                    ])->hint('Формат: +7(XXX)XXX-XX-XX') ?>
                    
                    <?= $form->field($model, 'email')->textInput([
                        'placeholder' => 'example@mail.ru'
                    ]) ?>
                    
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Минимум 8 символов'
                    ]) ?>
                    
                    <?= $form->field($model, 'password_repeat')->passwordInput() ?>
                    
                    <div class="form-group text-center mt-4">
                        <?= Html::submitButton('Создать пользователя', ['class' => 'btn btn-primary btn-lg w-100']) ?>
                    </div>
                    
                    <div class="text-center mt-3">
                        <?= Html::a('Уже зарегистрированы? Войти', ['/auth/login']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>