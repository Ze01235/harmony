<?php

use app\models\CartItem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\CartItemSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Корзина содержимое');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="content">
    <div class="cart-item-index">

        <h1>Заказы содержимое</h1>

        <!--        <p>-->
        <!--            --><?php //= Html::a(Yii::t('app', 'Create Cart Item'), ['create'], ['class' => 'btn btn-success']) ?>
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
                    'attribute' => 'cart_id',
                    'value' => function ($model) {
                        return $model->cart->address;
                    }],
                [
                    'attribute' => 'product_id',
                    'value' => function ($model) {
                        return $model->product->title;
                    }],
                'quantity',
                [
                    'attribute' => 'price',
                    'value' => function ($model) {
                        return $model->price * $model->quantity . ' ₽';
                    }],
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, CartItem $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    }
                ],
            ],
        ]); ?>

        <?php Pjax::end(); ?>

    </div>
</div>