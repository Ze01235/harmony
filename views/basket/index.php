<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Корзина';
?>

<div class="content">
    <div class="order-block">
        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success">
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
        <?php endif; ?>

        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>

        <div class="order-block-cards">

            <?php foreach ($cart->cartItems as $item): ?>
                <div class="order-block-card">
                    <?= Html::img('@web/' . $item->product->image, [
                        'alt' => $item->product->title,

                    ]) ?>
                    <h3><?= Html::encode($item->product->title) ?></h3>
                    <p><?= $item->price ?> руб.</p>

                    <div class="quantity-control">
                        <form method="post" action="<?= Url::to(['basket/change-quantity']) ?>">
                            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                            <input type="hidden" name="id" value="<?= $item->id ?>">
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit" class="btn-quantity">-</button>
                        </form>

                        <span class="quantity"><?= $item->quantity ?></span>

                        <form method="post" action="<?= Url::to(['basket/change-quantity']) ?>">
                            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                            <input type="hidden" name="id" value="<?= $item->id ?>">
                            <input type="hidden" name="action" value="increase">
                            <button type="submit" class="btn-quantity">+</button>
                        </form>
                    </div>

                    <p>Сумма: <?= $item->price * $item->quantity ?> руб.</p>

                    <a href="<?= Url::to(['basket/remove', 'id' => $item->id]) ?>"
                       class="btn"
                       onclick="return confirm('Удалить товар из корзины?')">
                        Удалить
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="order">
            <?php $form = ActiveForm::begin(['action' => ['basket/update-address']]); ?>
            <p><span>Адрес</span></p>
            <div class="address">
                <?= $form->field($cart, 'address')->textInput([
                    'value' => $cart->address ?: 'Улица Коли Мяготина, д. 1',
                    'class' => 'form-control'
                ])->label(false) ?>
                <?= Html::submitButton(Html::img('@web/images/edit.png', [
                    'alt' => 'Сохранить',
                    'style' => 'border: none; background: none; cursor: pointer;',
                ]), ['class' => 'btn']) ?>
            </div>
            <?php ActiveForm::end(); ?>

            <?php $form = ActiveForm::begin(['action' => ['basket/update-payment']]); ?>
            <div class="buy">
            <p><span>Способ оплаты</span></p>
            <div class="order-text">
                <?= $form->field($cart, 'payment_method')->dropDownList([
                    'visa' => Html::img('@web/images/visa.png', ['alt' => 'Visa']) . ' Visa',
                    'mastercard' => 'MasterCard',
                    'mir' => 'Мир',
                    'cash' => 'Наличные'
                ], [
                    'prompt' => 'Выберите способ оплаты',
                    'class' => 'form-control',
                    'encode' => false
                ])->label(false) ?>
            </div>
            <?= Html::submitButton('Сохранить', ['class' => 'btn']) ?>
            <?php ActiveForm::end(); ?>
            </div>
            <div class="order-text">
                <p><span>Итого: <?= $cart->getTotalPrice() ?> руб.</span></p>
            </div>

            <?php if (count($cart->cartItems) > 0): ?>
                <a href="<?= Url::to(['basket/checkout']) ?>"
                   class="btn"
                   onclick="return confirm('Оформить заказ?')">
                    Купить
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
