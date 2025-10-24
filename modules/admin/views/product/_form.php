<?php

use app\models\Category;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Product $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'price')->textInput() ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'category_id')->dropDownList(
        ArrayHelper::map(Category::find()->all(), 'id', 'title'),
    ) ?>

    <?= $form->field($model, 'imageFile')->fileInput() ?>

    <div class="form-group text-center">
        <?= Html::submitButton(Yii::t('app', 'Сохранить'), ['class' => 'btn', 'style' => 'margin-top:10px']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
