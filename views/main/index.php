<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Главная';
?>
<div class="banner">
    <div class="banner-text">
        <div class="banner-text1">
            <h1>Настоящий вкус кофе</h1>
            <p>Погрузитесь в мир ароматного кофе и уютной атмосферы. В нашем кафе мы превращаем кофе в искусство. </p>
        </div>
        <a class="btn" href="<?= Url::to('/menu')?>">Перейти в меню</a>
    </div>
</div>
<div class="adv">
    <div class="adv-card">
        <?= Html::img('@web/images/coffee_adv.png', ['alt' => 'Кофе']) ?>
        <h2>Эстетично</h2>
        <p>Мы придаем большое значение не только вкусу, но и визуальному восприятию</p>
    </div>
    <div class="adv-card">
        <?= Html::img('@web/images/cup_adv.png', ['alt' => 'Стаканчик']) ?>
        <h2>Удобно</h2>
        <p>Наши картонные стаканчики позволяют наслаждаться любимым кофе в любом месте</p>
    </div>
    <div class="adv-card">
        <?= Html::img('@web/images/grains_adv.png', ['alt' => 'Зерна']) ?>
        <h2>Качественно</h2>
        <p>Используем только высококачественные зерна</p>
    </div>
    <div class="adv-card">
        <?= Html::img('@web/images/coffeemachine_adv.png', ['alt' => 'Кофеварка']) ?>
        <h2>Профессионально</h2>
        <p>Наши бариста — настоящие профессионалы</p>
    </div>
</div>
<div class="offer">
    <h1>Мы предлагаем</h1>
    <div class="offer-cards">
        <a class="offer-card" href="<?= Url::to('/menu')?>">Эспрессо</a>
        <a class="offer-card" href="<?= Url::to('/menu')?>">Американо</a>
        <a class="offer-card" href="<?= Url::to('/menu')?>">Капучино</a>
        <a class="offer-card" href="<?= Url::to('/menu')?>">Латте</a>
    </div>
    <a class="btn" href="<?= Url::to('/menu')?>">Перейти в меню</a>
</div>
<div class="about">
    <div class="about-text">
        <h1>О нас</h1>
        <p>Загляните в наше кафе, удобно расположенное рядом с главными достопримечательностями города! Мы гордимся нашей командой профессионалов, которые с радостью предложат вам широкий ассортимент кофе, чая и авторских напитков. У нас есть всё, чтобы сделать ваш день особенным!</p>
        <a href="<?= Url::to('/about')?>" class="btn1">Подробнее</a>
    </div>
    <?= Html::img('@web/images/restaurant_block.png', ['alt' => 'Ресторан Гармония']) ?>
</div>
<div class="meetings">
    <div class="meetings-block">
        <h1>Мероприятия</h1>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <p>
            Мастер-класс <svg
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                width="419.5px" height="4.5px">
                <path fill-rule="evenodd"  stroke="rgb(75, 44, 32)" stroke-width="1px" stroke-linecap="butt" stroke-linejoin="miter" fill="rgb(75, 44, 32)"
                      d="M1.976,2.071 L1.976,1.933 L417.024,1.933 L417.024,2.071 L1.976,2.071 Z"/>
            </svg> 15.01.2025
        </p>
        <a href="<?= Url::to('/meetings')?>" class="btn">Подробнее</a>
    </div>
</div>