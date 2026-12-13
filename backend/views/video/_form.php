<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use backend\assets\TagsInputAsset;

/** @var yii\web\View $this */
/** @var common\models\Video $model */
/** @var yii\bootstrap5\ActiveForm $form */

TagsInputAsset::register($this);

?>

<div class="video-form">
    <div class="row">
        <div class="col-sm-8">
        
        <?php $form = ActiveForm::begin([
            'options' => [
                'enctype' => 'multipart/form-data'
            ]
        ]); ?>
        
        <?= $form->errorSummary($model) ?>
        
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        
        <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        
        <div class="form-group mb-3">
            <Label class="form-label"><?= $model->getAttributeLabel('thumbnail') ?></Label>
            <div class="custom-file">
                <input type="file" class="form-control" id="thumbnail" name="thumbnail"/>
            </div>
        </div>
        
        <?= $form->field($model, 'tags', [
            'inputOptions' => ['data-role' => 'tagsinput']
        ])->textInput(['maxlength' => true]) ?>
        
        <div class="col-sm-4">
        
            <div class="embed-responsive embed-responsive-16by9 mb-3">
                <video class="w-100 embed-responsive-item" src=<?= $model->getVideoLink() ?> poster=<?= $model->getThumbnailLink() ?> controls></video>
            </div>

            <div class="text-muted mb-3">Video Link</div>
            
            <p><a href=<?= $model->getVideoLink() ?>>Ver vídeo aquí</a></p>
            
            <div class="text-muted mb-3">Video Name</div>
            
            <p><?= $model->video_name ?></p>
            
            <?= $form->field($model, 'status')->dropDownList($model->getStatusLabels()) ?>
        </div>
        
    </div>
    
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>
            
        <?php ActiveForm::end(); ?>

    </div>
</div>