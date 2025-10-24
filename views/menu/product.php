<?php
/**
 * @var $product
 */

use yii\helpers\Html;

$this->title = $product->title;
?>

<div class="content">
    <div class="about-block1">
        <div class="about-block-text">
            <h1><?= $product->title ?>, <?= $product->price ?>₽</h1>
            <p><?= $product->description ?></p>
            <?= Html::a('В корзину', ['basket/add', 'productId' => $product->id], [
                'class' => 'btn',
                'data' => [
                    'confirm' => 'Добавить товар в корзину?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <?= Html::img('@web/'. $product->image, ['alt' => $product->title]) ?>
    </div>
</div>
