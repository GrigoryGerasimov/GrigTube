<?php

declare(strict_types=1);

namespace backend\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

class TagsInputAsset extends AssetBundle
{
    public $basePath = '@webroot/tagsinput';
    public $baseUrl = '@web/tagsinput';
    public $css = [
        'bootstrap-tagsinput.css'
    ];
    public $js = [
        'bootstrap-tagsinput.js'
    ];
    public $depends = [
        JqueryAsset::class
    ];
}