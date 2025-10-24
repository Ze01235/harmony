<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Холодные напитки';
?>

<div class="content">
    <form method="get" class="search">
        <input type="text" name="search" class="search-field" placeholder="Поиск по товарам" value="<?= Yii::$app->request->get('search') ?>">
        <?= Html::img('@web/images/search.png', ['alt' => 'Поиск']) ?>
    </form>

    <div class="menu-block">
        <h1>Холодные напитки</h1>

        <?php if ($products): ?>
            <div class="menu-block-cards">
                <?php foreach ($products as $product): ?>
                    <div class="menu-block-card">
                        <?= Html::img($product->image, ['alt' => $product->title]); ?>
                        <a href="<?= Url::to(['menu/product', 'id' => $product->id]); ?>">
                            <p><?= $product->title ?>, <?= $product->price ?>₽</p>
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
            </div>

            <div class="pagination-wrapper">
                <?= LinkPager::widget([
                    'pagination' => $pagination,
                    'options' => ['class' => 'pagination'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                ]) ?>
            </div>

        <?php else: ?>
            <div class="has-error">
                <p>Товары не найдены</p>
            </div>
        <?php endif; ?>
    </div>
</div>