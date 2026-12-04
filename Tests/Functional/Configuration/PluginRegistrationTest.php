<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The plugins have an icon and a description in the new content element
 * wizard and in the type selector of the content element.
 */
class PluginRegistrationTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    /**
     * @return array<string, array{string, string}>
     */
    public static function pluginDataProvider(): array
    {
        return [
            'event list' => ['t3events_eventlist', 'ext-t3events-event'],
            'performance list' => ['t3events_performancelist', 'ext-t3events-performance'],
            'combined plugin' => ['t3events_events', 'ext-t3events-main'],
        ];
    }

    #[Test]
    #[DataProvider('pluginDataProvider')]
    public function pluginHasIconAndDescription(string $cType, string $icon): void
    {
        $item = null;
        foreach ($GLOBALS['TCA']['tt_content']['columns']['CType']['config']['items'] as $candidate) {
            if (($candidate['value'] ?? null) === $cType) {
                $item = $candidate;
            }
        }

        self::assertIsArray($item, $cType . ' is registered');
        self::assertSame($icon, $item['icon'] ?? null);
        self::assertStringStartsWith('LLL:EXT:t3events/', (string)($item['description'] ?? ''));
        self::assertSame($icon, $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$cType] ?? null);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function listPluginDataProvider(): array
    {
        return [
            'event list' => ['t3events_eventlist'],
            'performance list' => ['t3events_performancelist'],
        ];
    }

    /**
     * Field "Record storage page" (tt_content.pages) and its recursion level.
     */
    #[Test]
    #[DataProvider('listPluginDataProvider')]
    public function pluginFormContainsRecordStoragePage(string $cType): void
    {
        $fields = array_map(
            static fn(string $item): string => trim(explode(';', $item)[0]),
            explode(',', (string)$GLOBALS['TCA']['tt_content']['types'][$cType]['showitem'])
        );

        self::assertContains('pages', $fields);
        self::assertContains('recursive', $fields);
    }
}

