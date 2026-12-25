<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */

$this->title = 'Создать заявку';
$this->params['breadcrumbs'][] = ['label' => 'Заявки на аренду', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'users' => $users,
        'bikes' => $bikes,
        'statuses' => $statuses,
    ]) ?>

</div>
