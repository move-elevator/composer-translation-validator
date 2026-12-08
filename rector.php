<?php

declare(strict_types=1);

/*
 * This file is part of the "composer-translation-validator" Composer plugin.
 *
 * (c) 2025-2026 Konrad Michalik <km@move-elevator.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddVoidReturnTypeWhereNoReturnRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests/src',
    ])
    ->withPhpSets()
    ->withComposerBased(symfony: true)
    ->withRules([
        AddVoidReturnTypeWhereNoReturnRector::class,
    ])
    ->withSkip([
        // Application::add() is called intentionally as a runtime fallback for Symfony Console < 8,
        // see ValidateTranslationCommandTest::addCommandToApplication().
        RenameMethodRector::class => [
            __DIR__.'/tests/src/Command/ValidateTranslationCommandTest.php',
        ],
    ])
;
