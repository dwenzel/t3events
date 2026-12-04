<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Updates;

use DWenzel\T3events\Updates\PluginMigrationUpdater;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class PluginMigrationUpdaterTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    private PluginMigrationUpdater $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->get(PluginMigrationUpdater::class);
    }

    /**
     * @param array<string, string> $settings sDEF field => value
     */
    private function flexForm(array $settings): string
    {
        $fields = '';
        foreach ($settings as $field => $value) {
            $fields .= '<field index="' . $field . '"><value index="vDEF">' . $value . '</value></field>';
        }

        return '<?xml version="1.0" encoding="utf-8" standalone="yes" ?><T3FlexForms><data><sheet index="sDEF">'
            . '<language index="lDEF">' . $fields . '</language></sheet></data></T3FlexForms>';
    }

    /**
     * @param array<string, string> $settings
     */
    private function insertContentElement(int $uid, string $cType, string $listType, array $settings): void
    {
        if ($cType === 'list' && !$this->hasListTypeColumn()) {
            self::markTestSkipped('Plugins of type "list" exist up to TYPO3 13');
        }
        $record = [
            'uid' => $uid,
            'pid' => 1,
            'CType' => $cType,
            'pi_flexform' => $settings === [] ? '' : $this->flexForm($settings),
        ];
        if ($this->hasListTypeColumn()) {
            $record['list_type'] = $listType;
        }
        $this->getConnectionPool()->getConnectionForTable('tt_content')->insert('tt_content', $record);
    }

    private function hasListTypeColumn(): bool
    {
        $schemaManager = $this->getConnectionPool()->getConnectionForTable('tt_content')->createSchemaManager();

        return isset($schemaManager->listTableColumns('tt_content')['list_type']);
    }

    /**
     * @return array<string, mixed>
     */
    private function contentElement(int $uid): array
    {
        $record = $this->getConnectionPool()->getConnectionForTable('tt_content')
            ->select(['*'], 'tt_content', ['uid' => $uid])
            ->fetchAssociative();
        $flexForm = GeneralUtility::xml2array((string)$record['pi_flexform']);
        $record['settings'] = is_array($flexForm) ? array_map(
            static fn(array $field): string => (string)$field['vDEF'],
            $flexForm['data']['sDEF']['lDEF'] ?? []
        ) : [];

        return $record;
    }

    /**
     * CType, list_type, sDEF settings, expected CType
     *
     * @return array<string, array{string, string, array<string, string>, string}>
     */
    public static function contentElementDataProvider(): array
    {
        return [
            'combined plugin, event list' => ['list', 't3events_events', ['switchableControllerActions' => 'Event->list;Event->show'], 't3events_eventlist'],
            'combined plugin, event detail' => ['list', 't3events_events', ['switchableControllerActions' => 'Event->show'], 't3events_eventlist'],
            'combined plugin, performance list' => ['list', 't3events_events', ['switchableControllerActions' => 'Performance->list;Performance->show'], 't3events_performancelist'],
            'combined plugin, event quick menu' => ['list', 't3events_events', ['switchableControllerActions' => 'Event->quickMenu'], 't3events_eventfilterlist'],
            'combined plugin, performance quick menu' => ['list', 't3events_events', ['switchableControllerActions' => 'Performance->quickMenu'], 't3events_performancefilterlist'],
            'combined plugin already migrated to CType, quick menu' => ['t3events_events', '', ['switchableControllerActions' => 'Event->quickMenu'], 't3events_eventfilterlist'],
            'combined plugin without mode' => ['t3events_events', '', [], 't3events_eventlist'],
            'event list plugin' => ['list', 't3events_eventlist', ['settings.order' => 'sorting|asc'], 't3events_eventlist'],
            'event list, not cached' => ['t3events_eventlist', '', ['settings.cache.notCacheable' => '1'], 't3events_eventfilterlist'],
            'performance list plugin, not cached' => ['list', 't3events_performancelist', ['settings.cache.notCacheable' => '1'], 't3events_performancefilterlist'],
            'combined plugin, event list, not cached' => ['list', 't3events_events', ['switchableControllerActions' => 'Event->list', 'settings.cache.notCacheable' => '1'], 't3events_eventfilterlist'],
        ];
    }

    /**
     * @param array<string, string> $settings
     */
    #[Test]
    #[DataProvider('contentElementDataProvider')]
    public function contentElementIsMigrated(string $cType, string $listType, array $settings, string $expectedCType): void
    {
        $this->insertContentElement(10, $cType, $listType, $settings + ['settings.detailPid' => '5']);

        self::assertTrue($this->subject->updateNecessary());
        $this->subject->executeUpdate();

        $record = $this->contentElement(10);
        self::assertSame($expectedCType, $record['CType']);
        self::assertSame('', $record['list_type'] ?? '');
        self::assertArrayNotHasKey('switchableControllerActions', $record['settings']);
        self::assertArrayNotHasKey('settings.cache.notCacheable', $record['settings']);
        self::assertSame('5', $record['settings']['settings.detailPid'], 'other options are kept');
        self::assertFalse($this->subject->updateNecessary(), 'nothing left to do');
    }

    #[Test]
    public function currentContentElementsAreNotChanged(): void
    {
        $this->insertContentElement(10, 't3events_eventlist', '', ['settings.cache.notCacheable' => '0']);
        $this->insertContentElement(11, 't3events_performancelist', '', []);

        self::assertFalse($this->subject->updateNecessary());
    }

    #[Test]
    public function unknownModeIsNotChanged(): void
    {
        $this->insertContentElement(10, 'list', 't3events_events', ['switchableControllerActions' => 'Event->calendar']);

        self::assertFalse($this->subject->updateNecessary());
        $this->subject->executeUpdate();

        self::assertSame('list', $this->contentElement(10)['CType']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function backendUserGroupDataProvider(): array
    {
        return [
            'event list' => [
                'tt_content:CType:text,tt_content:CType:t3events_eventlist',
                'tt_content:CType:text,tt_content:CType:t3events_eventlist,tt_content:CType:t3events_eventfilterlist',
            ],
            'performance list as former plugin' => [
                'tt_content:list_type:t3events_performancelist',
                'tt_content:CType:t3events_performancelist,tt_content:CType:t3events_performancefilterlist',
            ],
            'combined plugin' => [
                'tt_content:CType:t3events_events',
                'tt_content:CType:t3events_events,tt_content:CType:t3events_eventfilterlist,tt_content:CType:t3events_performancefilterlist',
            ],
        ];
    }

    #[Test]
    #[DataProvider('backendUserGroupDataProvider')]
    public function backendUserGroupsMayUseTheListsWithFilter(string $explicitAllowDeny, string $expected): void
    {
        $connection = $this->getConnectionPool()->getConnectionForTable('be_groups');
        $connection->insert('be_groups', ['uid' => 3, 'pid' => 0, 'title' => 'Editors', 'explicit_allowdeny' => $explicitAllowDeny]);

        self::assertTrue($this->subject->updateNecessary());
        $this->subject->executeUpdate();

        self::assertSame($expected, $connection->select(['explicit_allowdeny'], 'be_groups', ['uid' => 3])->fetchOne());
        self::assertFalse($this->subject->updateNecessary());
    }
}
