<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;
use Rector\Php83\Rector\ClassConst\AddTypeToConstRector;
use Rector\Php83\Rector\ClassMethod\AddOverrideAttributeToOverriddenMethodsRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
    ])
    ->withParallel(360)
    ->withImportNames()
    ->withPhpSets(php83: true)
    ->withTypeCoverageLevel(0)
    ->withSkip([
        AddTypeToConstRector::class,
        AddOverrideAttributeToOverriddenMethodsRector::class,
        ReadOnlyPropertyRector::class,
        ReadOnlyClassRector::class
    ])
    ->withDeadCodeLevel(0)
    ->withCodeQualityLevel(0);
