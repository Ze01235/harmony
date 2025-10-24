<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput;

/** @var yii\web\View $this */
/** @var app\models\Meeting $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="meeting-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'date')->widget(MaskedInput::class, ['mask' => '9999-99-99', 'clientOptions' => ['placeholder' => '____.__.__']]) ?>

    <?= $form->field($model, 'time')->widget(MaskedInput::class, ['mask' => '99:99', 'clientOptions' => ['placeholder' => '__:__']]) ?>

    <?= $form->field($model, 'imageFile')->fileInput() ?>

    <div class="form-group text-center">
        <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn', 'style' => 'margin-top:10px']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
