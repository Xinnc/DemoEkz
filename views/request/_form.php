<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Request $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="request-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'course')->dropDownList(['Основы алгоритмизации и программирования' => 'Основы алгоритмизации и программирования',
            'Основы веб-дизайна' => 'Основы веб-дизайна', 'Основы проектирования баз данных' => 'Основы проектирования баз данных']) ?>

    <?= $form->field($model, 'start_date')->input( 'date') ?>

    <?= $form->field($model, 'start_time')->input('time') ?>

    <?= $form->field($model, 'payment')->dropDownList([ 'Наличными' => 'Наличными', 'Перевод на номер телефона' => 'Перевод на номер телефона', ], ['prompt' => 'выберите удобный способ оплаты']) ?>

    <div class="form-group">
        <?= Html::submitButton('Отправить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
