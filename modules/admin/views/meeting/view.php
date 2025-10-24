<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Meeting $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Meetings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="content">
    <div class="meeting-view">

        <h1><?= Html::encode($this->title) ?></h1>

        <p>
            <?= Html::a(Yii::t('app', 'Обновить'), ['update', 'id' => $model->id], ['class' => 'btn']) ?>
            <?= Html::a(Yii::t('app', 'Удалить'), ['delete', 'id' => $model->id], [
                'class' => 'btn',
                'data' => [
                    'confirm' => Yii::t('app', 'Вы действительно хотите удалить?'),
                    'method' => 'post',
                ],
            ]) ?>
        </p>

        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'title',
                'description',
                'date',
                'time',
                'image',
                [
                    'attribute' => 'image',
                    'format' => 'html',
                    'value' => function ($model) {
                        return $model->image ? Html::img(Yii::getAlias('@web') . '/' . $model->image, ['width' => '200px']) : 'Нет изображения';
                    },
                ],
            ],
        ]) ?>

    </div>
</div>