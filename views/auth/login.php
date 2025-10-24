<?php


/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Авторизация';
?>
<div class="content">
        <?php $form = ActiveForm::begin([
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'inputOptions' => ['class' => 'form-control'],
                'labelOptions' => ['class' => 'form-label'],
            ],
            'id' => 'register'
        ]); ?>
        <h1>Авторизация</h1>
        <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>
        <?= $form->field($model, 'password')->passwordInput() ?>


        <?= Html::submitButton('Войти', ['name' => 'login-button']) ?>
        <a href="<?= Url::to('/register')?>">Зарегистрироваться</a>
        <?php ActiveForm::end(); ?>
</div>