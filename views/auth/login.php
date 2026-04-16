<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-white py-3 text-center">
                    <h3 class="mb-0">Вход в личный кабинет</h3>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <?= $form->field($model, 'username')->textInput([
                        'autofocus' => true,
                        'placeholder' => 'Введите ваш логин'
                    ]) ?>
                    
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Введите пароль'
                    ]) ?>
                    
                    <?= $form->field($model, 'rememberMe')->checkbox() ?>
                    
                    <div class="form-group text-center mt-4">
                        <?= Html::submitButton('Войти', ['class' => 'btn btn-primary btn-lg w-100']) ?>
                    </div>
                    
                    <div class="text-center mt-3">
                        <?= Html::a('Еще не зарегистрированы? Регистрация', ['register']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
            
            <div class="alert alert-info mt-3">
                <small>
                    <strong>Тестовые данные:</strong><br>
                    Администратор: FotoAdmin / FotoAdmin123<br>
                    Обычный пользователь: зарегистрируйтесь самостоятельно
                </small>
            </div>
        </div>
    </div>
</div>