<?php

defined('TYPO3') or die();

// Categories of events (field type "category", replaces makeCategorizable()),
// in the tab "Categories" as before
$GLOBALS['TCA']['tx_t3events_domain_model_event']['columns']['categories'] = [
    'config' => [
        'type' => 'category',
    ],
];
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tx_t3events_domain_model_event',
    '--div--;LLL:EXT:core/Resources/Private/Language/locallang_tca.xlf:sys_category.tabs.category, categories'
);
