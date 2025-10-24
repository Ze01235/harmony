<?php

use yii\helpers\Html;

$this->title = $meeting->title
?>

<div class="content">
    <div class="about-block1">
        <div class="about-block-text">
            <h1><?= $meeting->title ?></h1>
            <p><?= $meeting->description ?></p>
            <p><?= $meeting->date ?> в <?= $meeting->time ?></p>
        </div>
        <?= Html::img('@web/' . $meeting->image, ['alt' => $meeting->title]) ?>
    </div>
</div>


