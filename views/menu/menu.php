<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Меню';
?>

<div class="content">
    <form action="<?= Url::to(['menu/menu']) ?>" method="get" class="search">
        <label>
            <input type="search" class="search-field" placeholder="Поиск по напиткам" name="search" value="<?= Html::encode(Yii::$app->request->get('search', '')) ?>">
        </label>
        <button type="submit"><?= Html::img('@web/images/search.png', ['alt' => 'Поиск']) ?></button>
    </form>

    <?php if (!empty(Yii::$app->request->get('search'))): ?>
        <!-- Блок результатов поиска -->
        <div class="menu-block">
            <h1>Результаты поиска</h1>
            <div class="menu-block-cards">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="menu-block-card">
                            <?= Html::img($product->image, ['alt' => $product->title]); ?>
                            <a href="<?= Url::to(['menu/product', 'id' => $product->id]); ?>">
                                <p><?= Html::encode($product->title) ?>, <?= Html::encode($product->price) ?>₽</p>
                            </a>
                            <?= Html::a('В корзину', ['basket/add', 'productId' => $product->id], [
                                'class' => 'btn',
                                'data' => [
                                    'confirm' => 'Добавить товар в корзину?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="has-error">
                        <p>По вашему запросу ничего не найдено</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
    <div class="menu-block">
        <h1><a href="<?= Url::to('/all') ?>">Все напитки</a></h1>
        <div class="menu-block-cards">
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>

                    <div class="menu-block-card">
                        <?= Html::img($product->image, ['alt' => $product->title]); ?>
                        <a href="<?= Url::to(['menu/product', 'id' => $product->id]); ?>"><p><?= $product->title ?>
                                , <?= $product->price ?>₽</p></a>
                        <?= Html::a('В корзину', ['basket/add', 'productId' => $product->id], [
                            'class' => 'btn',
                            'data' => [
                                'confirm' => 'Добавить товар в корзину?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="has-error">
                    <p>Товары не найдены</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="menu-block">
        <h1><a href="<?= Url::to('/hot') ?>">Горячие напитки</a></h1>
        <div class="menu-block-cards">
            <?php if ($hot): ?>
            <?php foreach ($hot as $hot_item): ?>
                <div class="menu-block-card">
                    <?= Html::img($hot_item->image, ['alt' => $hot_item->title]); ?>
                    <a href="<?= Url::to(['menu/product', 'id' => $hot_item->id]); ?>"><p><?= $hot_item->title ?>
                            , <?= $hot_item->price ?>₽</p></a>
                    <?= Html::a('В корзину', ['basket/add', 'productId' => $hot_item->id], [
                        'class' => 'btn',
                        'data' => [
                            'confirm' => 'Добавить товар в корзину?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>

            <?php endforeach; ?>
            <?php else: ?>
            <div class="has-error">
                <p>Товары не найдены</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="menu-block">
        <h1><a href="<?= Url::to('/cold') ?>">Холодные напитки</a></h1>
        <div class="menu-block-cards">
            <?php if ($cold): ?>
            <?php foreach ($cold as $cold_item): ?>

                <div class="menu-block-card">
                    <?= Html::img($cold_item->image, ['alt' => $cold_item->title]); ?>
                    <a href="<?= Url::to(['menu/product', 'id' => $cold_item->id]); ?>"><p><?= $cold_item->title ?>
                            , <?= $cold_item->price ?>₽</p></a>
                    <?= Html::a('В корзину', ['basket/add', 'productId' => $cold_item->id], [
                        'class' => 'btn',
                        'data' => [
                            'confirm' => 'Добавить товар в корзину?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>

            <?php endforeach; ?>
            <?php else: ?>
            <div class="has-error">
                <p>Товары не найдены</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif;?>
</div>