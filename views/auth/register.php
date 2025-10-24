<?php

/**
 * @var yii\web\View $this
 * @var yii\bootstrap5\ActiveForm $form
 * @var app\models\RegisterForm $model
 *
 */


use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>

<div class="content">
    <?php
    $form = ActiveForm::begin([
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'inputOptions' => ['class' => 'form-control'],
            'labelOptions' => ['class' => 'form-label'],
        ],
        'id' => 'register'
    ]);
    ?>
    <h1>Регистрация</h1>
    <?= $form->field($model, 'first_name')->textInput(['autofocus' => true]) ?>
    <?= $form->field($model, 'last_name')->textInput() ?>
    <?= $form->field($model, 'email')->textInput() ?>
    <?= $form->field($model, 'phone')->widget(\yii\widgets\MaskedInput::class, [
        'mask' => '+7.999.999-99-99',
    ]) ?>
    <?= $form->field($model, 'password')->passwordInput() ?>
    <?= $form->field($model, 'password_repeat')->passwordInput() ?>
    <?= Html::submitButton('Зарегистрироваться') ?>
    <a href="<?= \yii\helpers\Url::to('/login') ?>">Войти</a>
    <?php ActiveForm::end() ?>
</div>
