<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Video $model */

$this->title = 'Create Video';
$this->params['breadcrumbs'][] = ['label' => 'Videos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="video-create">

    <h1><?= Html::encode($this->title) ?></h1>
    
    <div>
    
        <div class="upload-icon">
            <i class="fa-solid fa-upload"></i>    
        </div>
    
        <p>Arrastra y suelta un archivo que quieras subir</p>
    
        <small class="text-muted">Tu video quedará privado hasta que lo publiques</small>
        
        <button class="btn btn-primary btn-file">
            Elige el archivo
            <input type="file" id="videoUpload" name="video"/>
        </button>
    
    </div>

</div>
