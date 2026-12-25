<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Bike */

$this->title = 'Создать велосипед';
$this->params['breadcrumbs'][] = ['label' => 'Велосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'types' => $types,
        'statuses' => $statuses,
    ]) ?>

</div>
