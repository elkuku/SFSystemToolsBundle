<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\Cast\RecastingRemovalRector;
use Rector\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddVoidReturnTypeWhereNoReturnRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withSkip([
        // $open is a by-reference closure variable; Rector thinks it is always false.
        ReduceAlwaysFalseIfOrRector::class => [__DIR__.'/src/Service/DeployLogParser.php'],
        // ini_get() returns string|false; keep the cast.
        RecastingRemovalRector::class,
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true
    )
    ->withAttributesSets(
        symfony: true
    )
    ->withPhpSets()
    ->withImportNames(importShortClasses: false, removeUnusedImports: true)
    ->withRules([
        AddVoidReturnTypeWhereNoReturnRector::class,
    ])
    ->withComposerBased(
        twig: true,
        phpunit: true,
        symfony: true
    )
    ->withRootFiles();
