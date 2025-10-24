<?php

use app\models\Cart;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CartSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Carts');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="content">
    <div class="cart-index">

        <h1>Заказы</h1>

<!--        <p>-->
<!--            --><?php //= Html::a(Yii::t('app', 'Create Cart'), ['create'], ['class' => 'btn']) ?>
<!--        </p>-->

        <?php Pjax::begin(); ?>
        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'id',
                [
                    'attribute' => 'user_id',
                    'value' => function ($model) {
                        return $model->user->first_name . ' ' . $model->user->last_name . ' (' . $model->user->phone . ')';
                    }],
                'created_at',
                'updated_at',
                'status',
                'address',
                'payment_method',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Cart $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    }
                ],
            ],
        ]); ?>

        <?php Pjax::end(); ?>

    </div>
</div>
