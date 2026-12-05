<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The plugins use the plugin form of the list (flexform_eventlist.xml):
 * TYPO3 14 by columnsOverrides of the content element type, TYPO3 13 by the
 * data structure of pi_flexform.
 */
class PluginFlexFormTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    /**
     * @return array<string, array{string}>
     */
    public static function contentElementTypeDataProvider(): array
    {
        return [
            'event list' => ['t3events_eventlist'],
            'performance list' => ['t3events_performancelist'],
            'event list with filter' => ['t3events_eventfilterlist'],
            'performance list with filter' => ['t3events_performancefilterlist'],
        ];
    }

    #[Test]
    #[DataProvider('contentElementTypeDataProvider')]
    public function pluginHasThePluginForm(string $cType): void
    {
        $expected = 'FILE:EXT:t3events/Configuration/FlexForms/flexform_eventlist.xml';

        if ((new Typo3Version())->getMajorVersion() >= 14) {
            self::assertSame(
                $expected,
                $GLOBALS['TCA']['tt_content']['types'][$cType]['columnsOverrides']['pi_flexform']['config']['ds'] ?? null
            );
            return;
        }
        self::assertSame(
            $expected,
            $GLOBALS['TCA']['tt_content']['columns']['pi_flexform']['config']['ds']['*,' . $cType] ?? null
        );
    }
}
