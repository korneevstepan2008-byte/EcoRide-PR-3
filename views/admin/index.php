<?php

use yii\helpers\Html;

$this->title = 'Административная панель';
$sections = [
    'rental' => 'Заявки на аренду',
    'user' => 'Пользователи',
    'bike' => 'Электровелосипеды',
    'bike-type' => 'Типы велосипедов',
    'bike-status' => 'Статусы велосипедов',
    'rental-status' => 'Статусы аренды',
    'role' => 'Роли',
];
?>
<div class="admin-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Выберите раздел для управления:</p>
    <div class="admin-grid">
        <?php $index = 0; ?>
        <?php foreach ($sections as $route => $label): ?>
            <?= Html::a(Html::encode($label), ['/' . $route . '/index'], [
                'class' => 'btn ' . ($index++ < 3 ? 'btn-primary' : 'btn-outline-secondary'),
            ]) ?>
        <?php endforeach; ?>
    </div>
</div>
