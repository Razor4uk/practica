<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h3 class="mb-0">Бронирование услуг</h3>
                    <p class="text-muted mb-0">Заполните форму и мы свяжемся с вами для подтверждения</p>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['id' => 'booking-form']); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'client_name')->textInput(['placeholder' => 'Иванов Иван Иванович']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'client_phone')->textInput(['placeholder' => '+7(999)999-99-99']) ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'client_email')->textInput(['placeholder' => 'example@mail.ru']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'persons_count')->textInput(['type' => 'number', 'min' => 1, 'value' => 1]) ?>
                        </div>
                    </div>
                    
                    <?= $form->field($model, 'service_id')->dropDownList(
                        ArrayHelper::map($services, 'id', 'name'),
                        ['prompt' => 'Выберите услугу', 'id' => 'service-select']
                    ) ?>
                    
                    <div id="hall-field" style="display: none;">
                        <?= $form->field($model, 'hall_type')->dropDownList(
                            ['small' => 'Малый зал', 'big' => 'Большой зал'],
                            ['prompt' => 'Выберите зал']
                        ) ?>
                    </div>
                    
                    <div id="timeslot-field" style="display: none;">
                        <?= $form->field($model, 'time_slot')->dropDownList(
                            ['25 минут' => '25 минут', '55 минут' => '55 минут', '2 часа' => '2 часа', '3 часа' => '3 часа'],
                            ['prompt' => 'Выберите длительность']
                        ) ?>
                    </div>
                    
                    <div id="photoshoot-field" style="display: none;">
                        <?= $form->field($model, 'photoshoot_type')->dropDownList(
                            ['school' => 'Школьная', 'family' => 'Семейная', 'individual' => 'Индивидуальная', 'thematic' => 'Тематическая'],
                            ['prompt' => 'Выберите тип фотосессии']
                        ) ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'booking_date')->input('date') ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'booking_time')->input('time') ?>
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="has-wishes">
                        <label class="form-check-label" for="has-wishes">Добавить пожелание</label>
                    </div>
                    
                    <div id="wishes-field" style="display: none;">
                        <?= $form->field($model, 'wishes')->textarea(['rows' => 3, 'placeholder' => 'Опишите ваши пожелания...']) ?>
                    </div>
                    
                    <?= $form->field($model, 'payment_method')->dropDownList(
                        ['cash' => 'Наличными', 'card' => 'Банковской картой', 'transfer' => 'Переводом на карту']
                    ) ?>
                    
                    <div class="form-group text-center mt-4">
                        <?= Html::submitButton('Забронировать', ['class' => 'btn btn-primary btn-lg px-5']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
$('#service-select').on('change', function() {
    var category = $(this).find('option:selected').text();
    $('#hall-field, #timeslot-field, #photoshoot-field').hide();
    
    if (category.indexOf('Аренда') !== -1) {
        $('#hall-field, #timeslot-field').show();
    } else if (category.indexOf('Фотосессия') !== -1) {
        $('#hall-field, #timeslot-field, #photoshoot-field').show();
    }
});

$('#has-wishes').on('change', function() {
    if ($(this).is(':checked')) {
        $('#wishes-field').slideDown();
    } else {
        $('#wishes-field').slideUp();
        $('#booking-wishes').val('');
    }
});
JS;
$this->registerJs($js);
?>