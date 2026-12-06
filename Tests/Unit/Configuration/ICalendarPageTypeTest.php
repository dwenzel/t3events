<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Configuration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\EventDispatcher\NoopEventDispatcher;
use TYPO3\CMS\Core\TypoScript\AST\AstBuilder;
use TYPO3\CMS\Core\TypoScript\AST\Node\RootNode;
use TYPO3\CMS\Core\TypoScript\Tokenizer\LossyTokenizer;

/**
 * Page types for iCalendar downloads: they render the plugins "Event list"
 * and "Performance list" with the format "ical". TYPO3 loads setup.typoscript
 * and setup.txt of the static template, in this order.
 */
class ICalendarPageTypeTest extends TestCase
{
    private const EXTENSION_PATH = __DIR__ . '/../../../';

    /**
     * @return array<string, mixed>
     */
    private function parsedSetup(): array
    {
        $typoScript = '';
        foreach (['setup.typoscript', 'setup.txt'] as $fileName) {
            $typoScript .= file_get_contents(self::EXTENSION_PATH . 'Configuration/TypoScript/' . $fileName) . "\n";
        }
        $ast = (new AstBuilder(new NoopEventDispatcher()))
            ->build((new LossyTokenizer())->tokenize($typoScript), new RootNode());

        return $ast->toArray();
    }

    /**
     * @return array<string, array{string, int, string}>
     */
    public static function pageTypeDataProvider(): array
    {
        return [
            'performance' => ['pagePerformanceICS', 1481289579, 'PerformanceList'],
            'event' => ['pageEventICS', 1481289580, 'EventList'],
        ];
    }

    #[Test]
    #[DataProvider('pageTypeDataProvider')]
    public function pageTypeRendersPluginWithFormatIcal(string $name, int $typeNum, string $pluginName): void
    {
        $setup = $this->parsedSetup();

        self::assertSame('PAGE', $setup[$name] ?? null);
        self::assertSame((string)$typeNum, $setup[$name . '.']['typeNum'] ?? null);
        self::assertSame('EXTBASEPLUGIN', $setup[$name . '.']['10'] ?? null);
        self::assertSame(
            [
                'extensionName' => 'T3events',
                'pluginName' => $pluginName,
                'format' => 'ical',
            ],
            $setup[$name . '.']['10.'] ?? null
        );
    }

    #[Test]
    public function noTypoScriptUsesSwitchableControllerActions(): void
    {
        foreach (['setup.typoscript', 'setup.txt'] as $fileName) {
            self::assertStringNotContainsString(
                'switchableControllerActions',
                (string)file_get_contents(self::EXTENSION_PATH . 'Configuration/TypoScript/' . $fileName),
                $fileName
            );
        }
    }

    /**
     * Fluid looks for "<partial>.ical" and then for "<partial>".
     */
    #[Test]
    public function partialsOfICalendarTemplatesExist(): void
    {
        $templates = glob(self::EXTENSION_PATH . 'Resources/Private/Templates/*/*.ical') ?: [];
        self::assertNotEmpty($templates);
        foreach ($templates as $template) {
            preg_match_all('/partial="([^"]+)"/', (string)file_get_contents($template), $matches);
            foreach ($matches[1] as $partial) {
                $path = self::EXTENSION_PATH . 'Resources/Private/Partials/' . $partial;
                self::assertTrue(
                    is_file($path . '.ical') || is_file($path),
                    sprintf('Partial "%s" of %s not found', $partial, basename(dirname($template)) . '/' . basename($template))
                );
            }
        }
    }
}
