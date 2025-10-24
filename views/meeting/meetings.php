<?php


use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Мероприятия';
?>

<div class="content">
    <?php if ($meetings):
        foreach ($meetings as $meeting): ?>
            <div class="meet-block"
                 style="background-image: url('<?= Url::to('@web/' . $meeting->image) ?>');">
                <h1><a href="<?= Url::to(['meeting/meeting', 'id' => $meeting->id]); ?>"><?= $meeting->title ?></a></h1>
                <h1><span><?= $meeting->date ?></span></h1>
            </div>
        <?php endforeach; ?>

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
        <div class="error">
            <p>Мероприятия не найдены</p>
        </div>
    <?php endif; ?>
</div>
