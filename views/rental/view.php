<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки на аренду', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Удалить эту запись?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Html::encode(Yii::$app->session->getFlash('success')) ?></div>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['attribute' => 'user_id', 'value' => $model->user ? $model->user->email : 'Не указан'],
            ['attribute' => 'bike_id', 'value' => $model->bike ? $model->bike->name : 'Не указан'],
            'start_time',
            'end_time',
            ['attribute' => 'status_id', 'value' => $model->status ? $model->status->status : 'Не указан'],
        ],
    ]) ?>

</div>
