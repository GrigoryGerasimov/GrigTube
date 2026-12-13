<?php

declare(strict_types=1);

use yii\helpers\StringHelper;

?>

<div class="media" style="width: 300px">
    <a href=<?= \yii\helpers\Url::to(['video/update', 'video_id' => $model->video_id]) ?>>
        <div class="embed-responsive embed-responsive-16by9">
            <video class="w-100 embed-responsive-item" src=<?= $model->getVideoLink() ?> poster=<?= $model->getThumbnailLink() ?>></video>
        </div>
        <div class="media-body">
            <p class="mt-0"><?= $model->title ?></p>
            <?= !empty($model->description) ? StringHelper::truncateWords($model->description, 10) : '' ?>
        </div>
    </a>  
</div>