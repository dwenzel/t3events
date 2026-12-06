<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Plugin options and TypoScript settings: an empty plugin option does not
 * replace the TypoScript value, and "Hide plugin content if empty result".
 */
class PluginSettingsTest extends AbstractShowcaseFrontendTestCase
{
    /**
     * "Concerts only" lists the future concerts by date: Cancelled, Theatre, Jazz.
     */
    #[Test]
    public function emptySortOptionKeepsOrderOfListTypoScript(): void
    {
        $this->addTypoScriptToTemplateRecord(1, 'plugin.tx_t3events.settings.event.list.order = headline|asc');
        $this->configurePlugin('NEWcontentConcerts', ['sDEF' => ['settings.order' => '']]);

        $response = $this->request(self::SHOWCASE_URL . 'concerts');

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled']),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    /**
     * Settings directly below plugin.tx_t3events.settings are merged with the
     * plugin options by Extbase (ignoreFlexFormSettingsIfEmpty).
     */
    #[Test]
    public function emptySortOptionKeepsOrderOfPluginTypoScript(): void
    {
        $this->addTypoScriptToTemplateRecord(1, 'plugin.tx_t3events.settings.order = headline|asc');
        $this->configurePlugin('NEWcontentConcerts', ['sDEF' => ['settings.order' => '']]);

        $response = $this->request(self::SHOWCASE_URL . 'concerts');

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled']),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    #[Test]
    public function pluginOptionOverridesTypoScript(): void
    {
        $this->addTypoScriptToTemplateRecord(1, 'plugin.tx_t3events.settings.event.list.order = headline|asc');
        $this->configurePlugin('NEWcontentConcerts', ['sDEF' => ['settings.order' => 'headline|desc']]);

        $response = $this->request(self::SHOWCASE_URL . 'concerts');

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventCancelled', 'NEWeventJazz', 'NEWeventTheatre']),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function hideIfEmptyResultDataProvider(): array
    {
        return [
            'event list' => ['NEWcontentConcerts', 'concerts', 'tx-t3events-event-list'],
            'performance list' => ['NEWcontentPerformances', 'performances', 'tx-t3events-performance-list'],
        ];
    }

    #[Test]
    #[DataProvider('hideIfEmptyResultDataProvider')]
    public function hideIfEmptyResultRendersNothingForEmptyList(string $contentElement, string $slug, string $listClass): void
    {
        // no record matches this genre
        $this->configurePlugin($contentElement, [
            'template' => ['settings.hideIfEmptyResult' => '1'],
            'constraints' => ['settings.genres' => '999999'],
        ]);

        $html = (string)$this->request(self::SHOWCASE_URL . $slug)->getBody();

        self::assertStringNotContainsString($listClass, $html);
        self::assertStringNotContainsString('typo3-messages', $html);
    }

    #[Test]
    #[DataProvider('hideIfEmptyResultDataProvider')]
    public function emptyListIsRenderedWithoutHideIfEmptyResult(string $contentElement, string $slug, string $listClass): void
    {
        $this->configurePlugin($contentElement, ['constraints' => ['settings.genres' => '999999']]);

        $html = (string)$this->request(self::SHOWCASE_URL . $slug)->getBody();

        self::assertStringContainsString($listClass, $html);
    }
}
