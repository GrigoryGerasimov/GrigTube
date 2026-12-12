<?php

declare(strict_types=1);

namespace backend\assets;

use yii\web\AssetBundle;
use yii\web\YiiAsset;

class ModuleAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = [
        'app.js'
    ];
    public $jsOptions = [
        'type' => 'module'
    ];
    public $depends = [
        YiiAsset::class
    ];
}