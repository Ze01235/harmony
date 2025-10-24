<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\models\Cart;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
$this->registerLinkTag(['rel' => 'stylesheet', 'href' => Yii::getAlias('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<body>
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<?php $this->beginBody() ?>

<header class="header">
    <div class="container">
        <a href="<?= Url::to('/')?>"><?= Html::img('@web/images/logo.png', ['alt' => 'Логотип гармония']) ?></a>
        <nav class="nav">
            <a href="<?= Url::to('/')?>">Главная</a>
            <a href="<?= Url::to('/menu')?>">Меню</a>
            <a href="<?= Url::to('/meetings')?>">Мероприятия</a>
            <a href="<?= Url::to('/about')?>">О нас</a>
            <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to('/login')?>">Войти</a>
            <a href="<?= Url::to('/register')?>">Регистрация</a>
            <?php else: ?>
            <a href="<?= Url::to('/logout')?>" data-method="post">Выйти (<?= Yii::$app->user->identity->first_name ?>)</a>
            <?php endif; ?>
        </nav>
        <a href="<?= Url::to('/basket')?>"><?= Html::img('@web/images/basket.png', ['alt' => 'Корзина']) ?>
        </a>
    </div>
</header>


<main>
    <?= $content ?>
</main>

<footer class="footer">
    <p>©Гармония 2024</p>
    <div class="social-links">
        <a href="#">Telegram</a>
        <a href="#">VK</a>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
