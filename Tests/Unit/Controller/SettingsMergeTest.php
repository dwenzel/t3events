<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller;

use DWenzel\T3events\Controller\SettingsUtilityTrait;
use DWenzel\T3events\Utility\SettingsUtility;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Settings of the plugins: empty plugin options do not replace the settings
 * from TypoScript (plugin.tx_t3events.settings.* and
 * settings.<controller>.<action>.*).
 */
class SettingsMergeTest extends TestCase
{
    #[Test]
    public function mergeSettingsDoesNotReplaceActionSettingsByEmptyValues(): void
    {
        $settingsUtility = $this->createStub(SettingsUtility::class);
        $settingsUtility->method('getControllerKey')->willReturn('performance');

        $subject = new class ($settingsUtility) {
            use SettingsUtilityTrait;

            /** @var array<string, mixed> */
            public array $settings = [
                'performance' => [
                    'list' => ['order' => 'date|asc', 'maxItems' => '10', 'nested' => ['a' => 'x']],
                ],
                'order' => '',
                'maxItems' => '0',
                'nested' => ['a' => ''],
                'other' => '',
            ];

            public string $actionMethodName = 'listAction';

            public function __construct(SettingsUtility $settingsUtility)
            {
                $this->settingsUtility = $settingsUtility;
            }
        };

        $settings = $subject->mergeSettings();

        self::assertSame('date|asc', $settings['order']);
        // "0" is a value
        self::assertSame('0', $settings['maxItems']);
        self::assertSame('x', $settings['nested']['a']);
        self::assertArrayNotHasKey('other', $settings);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function ignoredEmptyPluginOptionsDataProvider(): array
    {
        return [
            'maxItems' => ['maxItems'],
            'order' => ['order'],
            'statuses' => ['statuses'],
            'period' => ['period'],
            'templateLayout' => ['templateLayout'],
        ];
    }

    #[Test]
    #[DataProvider('ignoredEmptyPluginOptionsDataProvider')]
    public function typoScriptIgnoresEmptyPluginOption(string $setting): void
    {
        $setup = (string)file_get_contents(__DIR__ . '/../../../Configuration/TypoScript/setup.typoscript');
        self::assertSame(1, preg_match('/^\s*ignoreFlexFormSettingsIfEmpty\s*=\s*(.+)$/m', $setup, $matches));

        self::assertContains($setting, array_map(trim(...), explode(',', $matches[1])));
    }
}
