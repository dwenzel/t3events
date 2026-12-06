<?php

declare(strict_types=1);

use a9f\Fractor\Configuration\FractorConfiguration;
use a9f\Typo3Fractor\Set\Typo3LevelSetList;

/**
 * Fractor configuration (TypoScript, FlexForms, Fluid, YAML, XLIFF)
 * for the 2.x line (TYPO3 11.5). Installed in Build/Tools, see rector.php.
 */
return FractorConfiguration::configure()
    ->withPaths([
        __DIR__ . '/Configuration',
        __DIR__ . '/Resources',
    ])
    ->withSets([
        Typo3LevelSetList::UP_TO_TYPO3_11,
    ])
    ->withSkip([
        // No rule applies; Fractor would only reformat these files.
        __DIR__ . '/Configuration/FlexForms/flexform_events.xml',
        __DIR__ . '/Resources/Private/Language/locallang_csh_flexform.xml',
    ]);
