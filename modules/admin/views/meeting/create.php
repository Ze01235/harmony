<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Meeting $model */

$this->title = Yii::t('app', 'Создать мероприятие');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meetings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="content">
    <div class="meeting-create">

        <h1><?= Html::encode($this->title) ?></h1>

        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>

    </div>
</div>