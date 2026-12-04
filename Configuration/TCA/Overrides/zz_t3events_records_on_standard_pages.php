<?php

declare(strict_types=1);

use DWenzel\T3events\Utility\EmConfigurationUtility;
use DWenzel\T3events\Utility\SettingsInterface as SI;

defined('TYPO3') or die();

// Extension setting "allowRecordsOnStandardPages": the records of t3events may
// also be stored on standard pages, not only in folders (the tables that 3.x
// allowed on standard pages).
(static function (): void {
    if (!EmConfigurationUtility::getSettings()->isAllowRecordsOnStandardPages()) {
        return;
    }
    $tables = [
        SI::TABLE_AUDIENCE,
        SI::TABLE_COMPANY,
        SI::TABLE_EVENTS,
        SI::TABLE_EVENT_LOCATION,
        SI::TABLE_EVENT_TYPE,
        SI::TABLE_GENRE,
        SI::TABLE_NOTIFICATION,
        SI::TABLE_ORGANIZER,
        SI::TABLE_PERFORMANCE_STATUS,
        SI::TABLE_SCHEDULES,
        SI::TABLE_TASK,
        SI::TABLE_VENUE,
        SI::TABLE_TICKET_CLASS,
    ];
    foreach ($tables as $table) {
        if (isset($GLOBALS['TCA'][$table])) {
            $GLOBALS['TCA'][$table]['ctrl']['security']['ignorePageTypeRestriction'] = true;
        }
    }
})();
