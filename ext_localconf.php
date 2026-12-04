<?php
declare(strict_types=1);

use DWenzel\T3events\Controller\EventController;
use DWenzel\T3events\Controller\PerformanceController;
use DWenzel\T3events\DataProvider\Form\EventPluginFormDataProvider;
use TYPO3\CMS\Backend\Form\FormDataProvider\TcaFlexPrepare;
use TYPO3\CMS\Backend\Form\FormDataProvider\TcaFlexProcess;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use DWenzel\T3events\Configuration\PeriodConstraintLegendFormElement;

defined('TYPO3') || die();

// Configuration of the backend modules as global TypoScript: TYPO3 14 no longer
// reads the TypoScript of "the first" page for backend modules (Breaking #105728)
ExtensionManagementUtility::addTypoScriptSetup(
    "@import 'EXT:t3events/Configuration/TypoScript/Module/setup.typoscript'"
);

// Register combined plugin (replaces ExtensionConfiguration::configurePlugins() from t3extension-tools v3)
ExtensionUtility::configurePlugin(
    't3events',
    'Events',
    [
        EventController::class => 'list, show, quickMenu',
        PerformanceController::class => 'list, show, quickMenu',
    ],
    [
        EventController::class => 'quickMenu',
        PerformanceController::class => 'quickMenu',
    ],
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
// Modify flexform fields via formEngine: Inject a data provider
// between TcaFlexPrepare and TcaFlexProcess
$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['formDataGroup']['tcaDatabaseRecord']
[EventPluginFormDataProvider::class] = [
    'depends' => [
        TcaFlexPrepare::class,
    ],
    'before' => [
        TcaFlexProcess::class,
    ],
];

// Upgrade wizards are registered with the attribute #[UpgradeWizard] on their classes

$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry']['t3eventsLegendPeriodConstraints'] = [
    'nodeName' => 't3eventsLegendPeriodConstraints',
    'priority' => 40,
    'class' => PeriodConstraintLegendFormElement::class,
];

// Session interface binding is handled via Configuration/Services.yaml

