<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="rental-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя']) ?>
    <?php endif; ?>

    <?= $form->field($model, 'bike_id')->dropDownList($bikes, ['prompt' => 'Выберите велосипед']) ?>

    <?= $form->field($model, 'start_time')->input('datetime-local', ['value' => $model->start_time ? str_replace(' ', 'T', substr($model->start_time, 0, 16)) : '']) ?>

    <?= $form->field($model, 'end_time')->input('datetime-local', ['value' => $model->end_time ? str_replace(' ', 'T', substr($model->end_time, 0, 16)) : '']) ?>

    <?= $form->field($model, 'status_id')->dropDownList($statuses, ['prompt' => 'Выберите статус']) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
