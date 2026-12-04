<?php

declare(strict_types=1);

namespace DWenzel\T3events\Updates;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\DatabaseUpdatedPrerequisite;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

/**
 * Migrates the plugins of t3events to the current content element types:
 *
 * - combined plugin "Events" (t3events_events) by its former mode
 *   (switchableControllerActions): list and detail to "Event list" or
 *   "Performance list", quick menu to "Event list with filter" or
 *   "Performance list with filter", no mode to "Event list";
 * - "Event list" and "Performance list" with the option "Don't cache plugin
 *   contents" to the plugins with filter (the option is removed).
 *
 * Content elements are found as plugins (CType "list" with list_type) and as
 * content elements (CType), so the wizard works before and after the
 * migration of the core (dwenzelT3eventsCTypeMigration). Backend user groups
 * that may use a list plugin may also use its variant with filter.
 * Elements with an unknown mode are not changed.
 */
#[UpgradeWizard(PluginMigrationUpdater::IDENTIFIER)]
class PluginMigrationUpdater implements UpgradeWizardInterface
{
    public const IDENTIFIER = 't3eventsPluginMigration';

    private const string COMBINED = 't3events_events';
    private const string EVENT_LIST = 't3events_eventlist';
    private const string PERFORMANCE_LIST = 't3events_performancelist';
    private const string EVENT_FILTER_LIST = 't3events_eventfilterlist';
    private const string PERFORMANCE_FILTER_LIST = 't3events_performancefilterlist';

    private const array SOURCE_TYPES = [self::COMBINED, self::EVENT_LIST, self::PERFORMANCE_LIST];

    /** switchableControllerActions of the combined plugin => content element type */
    private const array MODES = [
        'Event->list;Event->show' => self::EVENT_LIST,
        'Event->show' => self::EVENT_LIST,
        'Event->list' => self::EVENT_LIST,
        'Event->quickMenu' => self::EVENT_FILTER_LIST,
        'Performance->list;Performance->show' => self::PERFORMANCE_LIST,
        'Performance->show' => self::PERFORMANCE_LIST,
        'Performance->list' => self::PERFORMANCE_LIST,
        'Performance->quickMenu' => self::PERFORMANCE_FILTER_LIST,
    ];

    /** list plugin => variant with filter */
    private const array FILTER_VARIANTS = [
        self::EVENT_LIST => self::EVENT_FILTER_LIST,
        self::PERFORMANCE_LIST => self::PERFORMANCE_FILTER_LIST,
    ];

    public function __construct(private readonly ConnectionPool $connectionPool)
    {
    }

    public function getIdentifier(): string
    {
        return self::IDENTIFIER;
    }

    public function getTitle(): string
    {
        return 'EXT:t3events — Migrate the plugins to the current content element types';
    }

    public function getDescription(): string
    {
        return 'Migrates the combined plugin "Events" by its former mode (list, detail, quick menu) and the lists with '
            . 'the option "Don\'t cache plugin contents" to "Event list", "Performance list" or the lists with filter. '
            . 'Backend user groups that may use a list plugin may also use its variant with filter.';
    }

    public function getPrerequisites(): array
    {
        return [DatabaseUpdatedPrerequisite::class];
    }

    public function updateNecessary(): bool
    {
        return $this->getContentElementUpdates() !== [] || $this->getBackendUserGroupUpdates() !== [];
    }

    public function executeUpdate(): bool
    {
        $connection = $this->connectionPool->getConnectionForTable('tt_content');
        foreach ($this->getContentElementUpdates() as $uid => $fields) {
            $connection->update('tt_content', $fields, ['uid' => $uid], ['uid' => Connection::PARAM_INT]);
        }
        $connection = $this->connectionPool->getConnectionForTable('be_groups');
        foreach ($this->getBackendUserGroupUpdates() as $uid => $explicitAllowDeny) {
            $connection->update('be_groups', ['explicit_allowdeny' => $explicitAllowDeny], ['uid' => $uid], ['uid' => Connection::PARAM_INT]);
        }

        return true;
    }

    /**
     * @return array<int, array<string, string>> uid => fields
     */
    private function getContentElementUpdates(): array
    {
        $hasListType = $this->hasListTypeColumn();
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()->removeAll()->add(GeneralUtility::makeInstance(DeletedRestriction::class));
        $constraint = $queryBuilder->expr()->in(
            'CType',
            $queryBuilder->createNamedParameter(self::SOURCE_TYPES, Connection::PARAM_STR_ARRAY)
        );
        if ($hasListType) {
            // plugins of type "list" (TYPO3 13; the column was removed in TYPO3 14)
            $constraint = $queryBuilder->expr()->or(
                $constraint,
                $queryBuilder->expr()->and(
                    $queryBuilder->expr()->eq('CType', $queryBuilder->createNamedParameter('list')),
                    $queryBuilder->expr()->in(
                        'list_type',
                        $queryBuilder->createNamedParameter(self::SOURCE_TYPES, Connection::PARAM_STR_ARRAY)
                    )
                )
            );
        }
        $records = $queryBuilder
            ->select(...($hasListType ? ['uid', 'CType', 'list_type', 'pi_flexform'] : ['uid', 'CType', 'pi_flexform']))
            ->from('tt_content')
            ->where($constraint)
            ->executeQuery()
            ->fetchAllAssociative();

        $updates = [];
        foreach ($records as $record) {
            $update = $this->migrateContentElement($record, $hasListType);
            if ($update !== null) {
                $updates[(int)$record['uid']] = $update;
            }
        }

        return $updates;
    }

    /**
     * @param array<string, mixed> $record
     * @return array<string, string>|null fields to update, null if nothing to change
     */
    private function migrateContentElement(array $record, bool $hasListType): ?array
    {
        $source = $record['CType'] === 'list' ? (string)($record['list_type'] ?? '') : (string)$record['CType'];
        $flexForm = GeneralUtility::xml2array((string)($record['pi_flexform'] ?? ''));
        $flexForm = is_array($flexForm) ? $flexForm : [];
        $changed = $record['CType'] === 'list';

        $target = $source;
        $mode = trim((string)($flexForm['data']['sDEF']['lDEF']['switchableControllerActions']['vDEF'] ?? ''));
        if ($source === self::COMBINED) {
            if ($mode !== '' && !isset(self::MODES[$mode])) {
                // unknown mode: leave the element unchanged
                return null;
            }
            $target = $mode === '' ? self::EVENT_LIST : self::MODES[$mode];
            $changed = true;
        }
        if (isset($flexForm['data']['sDEF']['lDEF']['switchableControllerActions'])) {
            unset($flexForm['data']['sDEF']['lDEF']['switchableControllerActions']);
            $changed = true;
        }

        $notCacheable = (string)($flexForm['data']['sDEF']['lDEF']['settings.cache.notCacheable']['vDEF'] ?? '');
        if ($notCacheable === '1') {
            $target = self::FILTER_VARIANTS[$target] ?? $target;
            unset($flexForm['data']['sDEF']['lDEF']['settings.cache.notCacheable']);
            $changed = true;
        }

        if (!$changed) {
            return null;
        }

        $fields = [
            'CType' => $target,
            'pi_flexform' => $flexForm === [] ? (string)($record['pi_flexform'] ?? '') : $this->array2xml($flexForm),
        ];
        if ($hasListType) {
            $fields['list_type'] = '';
        }

        return $fields;
    }

    private function hasListTypeColumn(): bool
    {
        $schemaManager = $this->connectionPool->getConnectionForTable('tt_content')->createSchemaManager();

        return isset($schemaManager->listTableColumns('tt_content')['list_type']);
    }

    /**
     * Permissions (explicit_allowdeny) of backend user groups: entries of the
     * former plugins (tt_content:list_type:…) become content element types,
     * and a group that may use a list plugin (or the combined plugin) may also
     * use its variant with filter.
     *
     * @return array<int, string> uid => explicit_allowdeny
     */
    private function getBackendUserGroupUpdates(): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('be_groups');
        $queryBuilder->getRestrictions()->removeAll()->add(GeneralUtility::makeInstance(DeletedRestriction::class));
        $records = $queryBuilder
            ->select('uid', 'explicit_allowdeny')
            ->from('be_groups')
            ->where($queryBuilder->expr()->like(
                'explicit_allowdeny',
                $queryBuilder->createNamedParameter('%' . $queryBuilder->escapeLikeWildcards(':t3events_') . '%')
            ))
            ->executeQuery()
            ->fetchAllAssociative();

        $updates = [];
        foreach ($records as $record) {
            $original = GeneralUtility::trimExplode(',', (string)$record['explicit_allowdeny'], true);
            $fields = [];
            foreach ($original as $field) {
                foreach (self::SOURCE_TYPES as $type) {
                    if ($field === 'tt_content:list_type:' . $type) {
                        $field = 'tt_content:CType:' . $type;
                    }
                }
                $fields[] = $field;
            }
            foreach (self::FILTER_VARIANTS as $list => $filterList) {
                if (in_array('tt_content:CType:' . $list, $fields, true)
                    || in_array('tt_content:CType:' . self::COMBINED, $fields, true)
                ) {
                    $fields[] = 'tt_content:CType:' . $filterList;
                }
            }
            $fields = array_values(array_unique($fields));
            if ($fields !== $original) {
                $updates[(int)$record['uid']] = implode(',', $fields);
            }
        }

        return $updates;
    }

    /** @param array<string, mixed> $input */
    private function array2xml(array $input): string
    {
        $options = [
            'parentTagMap' => [
                'data' => 'sheet',
                'sheet' => 'language',
                'language' => 'field',
                'el' => 'field',
                'field' => 'value',
                'field:el' => 'el',
                'el:_IS_NUM' => 'section',
                'section' => 'itemType',
            ],
            'disableTypeAttrib' => 2,
        ];
        $output = GeneralUtility::array2xml($input, '', 0, 'T3FlexForms', 4, $options);

        return '<?xml version="1.0" encoding="utf-8" standalone="yes" ?>' . LF . $output;
    }
}
