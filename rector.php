<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;
use Rector\CodeQuality\Rector\ClassMethod\OptionalParametersAfterRequiredRector;
use Ssch\TYPO3Rector\CodeQuality\General\GeneralUtilityMakeInstanceToConstructorPropertyRector;
use Ssch\TYPO3Rector\CodeQuality\General\InjectMethodToConstructorInjectionRector;
use Ssch\TYPO3Rector\Set\Typo3SetList;
use Ssch\TYPO3Rector\TYPO311\v5\SubstituteBackendTemplateViewWithModuleTemplateRector;

/**
 * Rector configuration for the 2.x line (TYPO3 11.5, PHP 7.4 or later).
 *
 * Rector is installed separately in Build/Tools (composer tools:install):
 * TYPO3 11 requires nikic/php-parser 4, Rector needs version 5. The classes
 * of the extension and of TYPO3 are loaded from .Build/vendor.
 * No PHP 8 syntax here: the CI lints all files with PHP 7.4.
 */
return RectorConfig::configure()
    ->withAutoloadPaths([
        __DIR__ . '/.Build/vendor/autoload.php',
    ])
    ->withPaths([
        __DIR__ . '/Classes',
        __DIR__ . '/Configuration',
        __DIR__ . '/Tests',
        __DIR__ . '/ext_emconf.php',
        __DIR__ . '/ext_localconf.php',
        __DIR__ . '/ext_tables.php',
    ])
    ->withSkip([
        __DIR__ . '/Tests/Compatibility',
        // Not applied in the 2.x maintenance line: these change how classes
        // are created or called and could break extending code. Remaining
        // deprecations of 2.x: https://github.com/dwenzel/t3events/issues/229
        InjectMethodToConstructorInjectionRector::class,
        GeneralUtilityMakeInstanceToConstructorPropertyRector::class,
        SubstituteBackendTemplateViewWithModuleTemplateRector::class,
        OptionalParametersAfterRequiredRector::class => [
            __DIR__ . '/Classes/Service/NotificationService.php',
        ],
    ])
    ->withPhpVersion(PhpVersion::PHP_74)
    // PHP sets for the version in composer.json (require.php)
    ->withPhpSets()
    ->withSets([
        Typo3LevelSetList::UP_TO_TYPO3_11,
        Typo3SetList::CODE_QUALITY,
        Typo3SetList::GENERAL,
    ]);
