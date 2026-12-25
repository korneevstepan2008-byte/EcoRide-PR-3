<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\BikeStatus */

$this->title = 'Изменить статус велосипеда: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Статусы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Изменить';
?>
<div class="bike-status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
