<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Resources;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Labels and descriptions of the plugin form refer to existing labels in
 * the English and German language files.
 */
class FlexFormLabelsTest extends TestCase
{
    private const string PATH = __DIR__ . '/../../../';

    private const string PREFIX = 'LLL:EXT:t3events/Resources/Private/Language/locallang_be.xlf:';

    /**
     * @return array<string, array{string}>
     */
    public static function languageFileDataProvider(): array
    {
        return [
            'English' => ['Resources/Private/Language/locallang_be.xlf'],
            'German' => ['Resources/Private/Language/de.locallang_be.xlf'],
        ];
    }

    #[Test]
    #[DataProvider('languageFileDataProvider')]
    public function labelsOfTheListPluginFormExist(string $languageFile): void
    {
        preg_match_all('/<trans-unit id="([^"]+)"/', (string)file_get_contents(self::PATH . $languageFile), $ids);
        preg_match_all(
            '#<(?:label|description)>' . preg_quote(self::PREFIX, '#') . '([^<]+)</#',
            (string)file_get_contents(self::PATH . 'Configuration/FlexForms/flexform_eventlist.xml'),
            $used
        );

        self::assertSame([], array_values(array_diff(array_unique($used[1]), $ids[1])));
    }

    #[Test]
    public function listPluginFormUsesOnlyXliffFiles(): void
    {
        $flexForm = (string)file_get_contents(self::PATH . 'Configuration/FlexForms/flexform_eventlist.xml');

        self::assertDoesNotMatchRegularExpression('#LLL:EXT:[^<]+\.xml:#', $flexForm);
    }

    #[Test]
    public function detailPageExplainsThatItNeedsAnEventListPlugin(): void
    {
        $flexForm = (string)file_get_contents(self::PATH . 'Configuration/FlexForms/flexform_eventlist.xml');

        self::assertMatchesRegularExpression(
            '#<settings\.detailPid>\s*<label>[^<]+</label>\s*<description>' . preg_quote(self::PREFIX, '#') . 'flexforms_general\.detailPage\.description</description>#',
            $flexForm
        );
    }
}
