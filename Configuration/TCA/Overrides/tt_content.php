<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

// Plugin form (FlexForm) of a content element type. TYPO3 14 reads it from
// columnsOverrides; addPiFlexFormValue() is deprecated there (removed in 15).
$addFlexForm = static function (string $cType, string $flexForm): void {
    if ((new Typo3Version())->getMajorVersion() >= 14) {
        $GLOBALS['TCA']['tt_content']['types'][$cType]['columnsOverrides']['pi_flexform']['config']['ds'] = $flexForm;
        return;
    }
    ExtensionManagementUtility::addPiFlexFormValue('*', $flexForm, $cType);
};

// Combined plugin of earlier versions: deprecated, removed in 5.0. Kept so that
// existing content elements still render; not offered in the new content element
// wizard (Configuration/TSConfig/PageTSConfig.tsconfig).
ExtensionUtility::registerPlugin(
    't3events',
    'Events',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.combined.title',
    'ext-t3events-main',
    'plugins',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.combined.description',
);

// Register dedicated plugins (replaces switchableControllerActions, removed in TYPO3 v12)
ExtensionUtility::registerPlugin(
    't3events',
    'EventList',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.eventlist.title',
    'ext-t3events-event',
    'plugins',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.eventlist.description',
);
// Record storage page (tt_content.pages) and recursion level: used by Extbase as storage of the plugin
ExtensionManagementUtility::addToAllTCAtypes('tt_content', '--div--;Configuration,pi_flexform,pages,recursive,', 't3events_eventlist', 'after:subheader');
$addFlexForm('t3events_eventlist', 'FILE:EXT:t3events/Configuration/FlexForms/flexform_eventlist.xml');

ExtensionUtility::registerPlugin(
    't3events',
    'PerformanceList',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.performancelist.title',
    'ext-t3events-performance',
    'plugins',
    'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.performancelist.description',
);
// Record storage page (tt_content.pages) and recursion level: used by Extbase as storage of the plugin
ExtensionManagementUtility::addToAllTCAtypes('tt_content', '--div--;Configuration,pi_flexform,pages,recursive,', 't3events_performancelist', 'after:subheader');
$addFlexForm('t3events_performancelist', 'FILE:EXT:t3events/Configuration/FlexForms/flexform_eventlist.xml');

// Lists with filter (not cached), see ext_localconf.php
foreach (['EventFilterList' => 'ext-t3events-event', 'PerformanceFilterList' => 'ext-t3events-performance'] as $pluginName => $icon) {
    $key = strtolower($pluginName);
    ExtensionUtility::registerPlugin(
        't3events',
        $pluginName,
        'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.' . $key . '.title',
        $icon,
        'plugins',
        'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:plugin.' . $key . '.description',
    );
    ExtensionManagementUtility::addToAllTCAtypes('tt_content', '--div--;Configuration,pi_flexform,pages,recursive,', 't3events_' . $key, 'after:subheader');
    $addFlexForm('t3events_' . $key, 'FILE:EXT:t3events/Configuration/FlexForms/flexform_eventlist.xml');
}

$temporaryColumns = [
    'tx_t3events_event' => [
        'config' => [
            'type' => 'passthrough',
            'foreign_table' => 'tx_t3events_domain_model_event'
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns(
    'tt_content',
    $temporaryColumns
);

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content', 'tx_t3events_event'
);
