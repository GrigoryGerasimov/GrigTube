<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Video $model */

$this->title = 'Crear vídeo';
$this->params['breadcrumbs'][] = ['label' => 'Vídeos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="video-create">

    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="d-flex flex-column justify-content-center align-items-center">
    
        <div class="upload-icon">
            <i class="fa-solid fa-upload"></i>    
        </div>
    
        <p>Arrastra y suelta un archivo que quieras subir</p>
    
        <p class="text-muted mt-1">Tu video quedará privado hasta que lo publiques</p>
        
        <?php $form = ActiveForm::begin([
            'options' => [
                'id' => 'fileForm',
                'enctype' => 'multipart/form-data'
            ]
        ]) ?>
        
        <?= $form->errorSummary($model) ?>
        
        <button class="btn btn-primary btn-file mt-4">
            Elige el archivo
            <input type="file" id="videoFile" name="video"/>
        </button>
        
        <?php ActiveForm::end() ?>
    
    </div>

</div>
