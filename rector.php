<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
    ->withPhpVersion(PhpVersion::PHP_82)
    ->withPhpSets(php82: true)
    ->withSkip([
        // Смешанные PHP-шаблоны управляют форматом генерируемого кода и HTML.
        __DIR__ . '/src/Console/views',
        __DIR__ . '/src/views',
    ]);
