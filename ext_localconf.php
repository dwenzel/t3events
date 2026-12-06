<?php
declare(strict_types=1);

use DWenzel\T3events\Controller\EventController;
use DWenzel\T3events\Controller\PerformanceController;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use DWenzel\T3events\Configuration\PeriodConstraintLegendFormElement;
use DWenzel\T3events\Form\Element\NotificationBodyElement;

defined('TYPO3') || die();

// Configuration of the backend modules as global TypoScript: TYPO3 14 no longer
// reads the TypoScript of "the first" page for backend modules (Breaking #105728)
ExtensionManagementUtility::addTypoScriptSetup(
    "@import 'EXT:t3events/Configuration/TypoScript/Module/setup.typoscript'"
);

// Combined plugin of earlier versions: deprecated, removed in 5.0. Shows an
// event list; the upgrade wizard t3eventsPluginMigration replaces it.
ExtensionUtility::configurePlugin(
    't3events',
    'Events',
    [
        EventController::class => 'list, show',
        PerformanceController::class => 'list, show',
    ],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);

// Register dedicated plugins (replaces switchableControllerActions, removed in TYPO3 v12)
ExtensionUtility::configurePlugin(
    't3events',
    'EventList',
    [EventController::class => 'list, show'],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    't3events',
    'PerformanceList',
    [PerformanceController::class => 'list, show'],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
// Lists with filter and sort form: not cached (USER_INT); pure lists stay cacheable
ExtensionUtility::configurePlugin(
    't3events',
    'EventFilterList',
    [EventController::class => 'filterList'],
    [EventController::class => 'filterList'],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
ExtensionUtility::configurePlugin(
    't3events',
    'PerformanceFilterList',
    [PerformanceController::class => 'filterList'],
    [PerformanceController::class => 'filterList'],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
// The filter form uses GET: its arguments do not identify the cached page
$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'][] = '^tx_t3events_eventfilterlist[';
$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'][] = '^tx_t3events_performancefilterlist[';
// Upgrade wizards are registered with the attribute #[UpgradeWizard] on their classes

$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry']['t3eventsLegendPeriodConstraints'] = [
    'nodeName' => 't3eventsLegendPeriodConstraints',
    'priority' => 40,
    'class' => PeriodConstraintLegendFormElement::class,
];
$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry']['t3eventsNotificationBody'] = [
    'nodeName' => 't3eventsNotificationBody',
    'priority' => 40,
    'class' => NotificationBodyElement::class,
];

// Session interface binding is handled via Configuration/Services.yaml

