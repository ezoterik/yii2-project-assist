<?php

declare(strict_types=1);

use yii\console\Application;

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/vendor/yiisoft/yii2/Yii.php';

// Yii использует приложение при построении SQL и рендеринге шаблонов. Компонент БД здесь не нужен.
new Application(['id' => 'yii2-project-assist-tests', 'basePath' => dirname(__DIR__)]);
Yii::setAlias('@vendor/ezoterik/yii2-project-assist', dirname(__DIR__));
