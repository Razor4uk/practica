<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">Галерея работ</h1>
            <p class="lead">Вдохновляйтесь нашими работами и создавайте свои истории</p>
        </div>
    </div>
    
    <!-- Фильтры -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="get" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Категория</label>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <?php foreach ($categories as $key => $label): ?>
                                <option value="<?= $key ?>" <?= $selectedCategory == $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <?php if ($styles): ?>
                        <div class="col-md-3">
                            <label class="form-label">Стиль</label>
                            <select name="style" class="form-select" onchange="this.form.submit()">
                                <option value="">Все стили</option>
                                <?php foreach ($styles as $style): ?>
                                <option value="<?= $style ?>" <?= $selectedStyle == $style ? 'selected' : '' ?>>
                                    <?= ucfirst($style) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($halls): ?>
                        <div class="col-md-3">
                            <label class="form-label">Зал</label>
                            <select name="hall" class="form-select" onchange="this.form.submit()">
                                <option value="">Все залы</option>
                                <?php foreach ($halls as $hall): ?>
                                <option value="<?= $hall ?>" <?= $selectedHall == $hall ? 'selected' : '' ?>>
                                    <?= $hall == 'small' ? 'Малый зал' : 'Большой зал' ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-3 d-flex align-items-end">
                            <?= Html::a('Сбросить фильтры', ['index'], ['class' => 'btn btn-outline-secondary w-100']) ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Галерея -->
    <div class="row">
        <?php if ($galleries): ?>
            <?php foreach ($galleries as $item): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 gallery-item">
                    <img src="<?= $item->image ?>" class="card-img-top" alt="<?= Html::encode($item->title) ?>" style="height: 250px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="<?= $item->image ?>" data-title="<?= Html::encode($item->title) ?>">
                    <div class="card-body text-center">
                        <h6 class="card-title mb-0"><?= Html::encode($item->title) ?></h6>
                        <small class="text-muted">
                            <?php if ($item->style): ?>
                            <i class="fas fa-tag"></i> <?= ucfirst($item->style) ?>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h4>Фотографии не найдены</h4>
                <p>В данной категории пока нет фотографий</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Модальное окно для просмотра фото -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-body p-0">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <img src="" id="modalImage" class="img-fluid w-100" style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
var galleryModal = document.getElementById('galleryModal');
galleryModal.addEventListener('show.bs.modal', function(event) {
    var button = event.relatedTarget;
    var image = button.getAttribute('data-image');
    var title = button.getAttribute('data-title');
    var modalImage = galleryModal.querySelector('#modalImage');
    modalImage.src = image;
    modalImage.alt = title;
});
JS;
$this->registerJs($js);
?>