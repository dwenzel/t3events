<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use DWenzel\T3events\Fixture\ShowcaseFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

/**
 * The example templates render the fields of the showcase records with
 * their labels (images, files and seating plans are not part of the
 * fixtures).
 */
class ShowcaseFieldsTest extends AbstractShowcaseFrontendTestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function jazzEventDetailDataProvider(): array
    {
        return [
            'teaser' => ['An event with exactly one upcoming performance.'],
            'keywords' => ['jazz, evening, concert'],
            'event type label' => ['Event type'],
            'audience description' => ['Visitors from 18 years'],
            'event location country' => ['Germany'],
            'event location details' => ['Entrance on the courtyard side, step-free access.'],
            'event location coordinates' => ['50.1109, 8.6821'],
            'status info' => ['Few tickets left at the box office.'],
            'price notice' => ['Reduced prices for students and pensioners.'],
            'provider type' => ['external'],
            'ticket class type' => ['reduced'],
            'related event' => ['Summer festival'],
            'related performance' => ['Photography workshop'],
            'advance booking fee hint' => ['*Prices include the advance booking fee.'],
            'content element' => ['A content element of the event "Jazz evening", shown in its detail view.'],
        ];
    }

    #[Test]
    #[DataProvider('jazzEventDetailDataProvider')]
    public function eventDetailRendersField(string $text): void
    {
        self::assertStringContainsString($text, $this->plainText($this->eventDetail('NEWeventJazz')));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function jazzEventDetailLinkDataProvider(): array
    {
        return [
            'event type' => ['https://example.org/concerts'],
            'genre' => ['https://example.org/jazz'],
            'venue' => ['https://example.org/main-hall'],
            'audience' => ['https://example.org/adults'],
            'organizer' => ['https://example.org'],
            'event location website' => ['https://example.org/cultural-centre'],
            'external provider' => ['https://tickets.example.org/jazz-evening'],
            'additional link' => ['https://example.org/jazz-evening-programme'],
        ];
    }

    #[Test]
    #[DataProvider('jazzEventDetailLinkDataProvider')]
    public function eventDetailLinksField(string $url): void
    {
        $links = $this->xpath($this->eventDetail('NEWeventJazz'))->query('//a[@href="' . $url . '"]');

        self::assertGreaterThan(0, $links->length);
    }

    #[Test]
    public function eventDetailRendersTicketClassesWithColorAndPrice(): void
    {
        $xpath = $this->xpath($this->eventDetail('NEWeventJazz'));
        $rows = $xpath->query('//table[@data-t3events-ticket-classes]/tbody/tr');

        self::assertSame(2, $rows->length);
        self::assertSame(2, $xpath->query('//table[@data-t3events-ticket-classes]//svg/rect[@fill="#1f77b4"]')->length);
        $text = $this->plainText($this->eventDetail('NEWeventJazz'));
        self::assertStringContainsString('25,00', $text);
        self::assertStringContainsString('15,00', $text);
    }

    #[Test]
    public function templatesHaveNoInlineStyles(): void
    {
        $xpath = $this->xpath($this->eventDetail('NEWeventJazz'));

        self::assertSame(0, $xpath->query('//*[contains(@class, "tx-t3events")]//*[@style]')->length);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function festivalEventDetailDataProvider(): array
    {
        return [
            'category' => ['Outdoor'],
            'categories label' => ['Categories'],
            'new until label' => ['New until'],
            'archive date label' => ['Archive date'],
            'end date label' => ['End date'],
        ];
    }

    #[Test]
    #[DataProvider('festivalEventDetailDataProvider')]
    public function festivalEventDetailRendersField(string $text): void
    {
        self::assertStringContainsString($text, $this->plainText($this->eventDetail('NEWeventFestival')));
    }

    #[Test]
    public function performanceWithoutHandlingFeeShowsHint(): void
    {
        $response = $this->request($this->pluginUrl(
            'NEWperformancesPage',
            'performances',
            'tx_t3events_performancelist',
            [
                'action' => 'show',
                'controller' => 'Performance',
                'performance' => $this->uids[self::PERFORMANCE_TABLE]['NEWperfWorkshop1'],
            ]
        ));

        self::assertStringContainsString('*Prices without advance booking fee.', $this->plainText($response));
    }

    #[Test]
    public function performanceListLinksToPerformanceDetail(): void
    {
        $links = $this->xpath($this->request(self::SHOWCASE_URL . 'performances'))
            ->query('//a[contains(@href, "tx_t3events_performancelist%5Bperformance%5D=")]/@href');
        self::assertGreaterThan(0, $links->length);

        $response = $this->request(self::BASE_URL . $links->item(0)->nodeValue);

        self::assertSame(200, $response->getStatusCode());
        self::assertCount(1, $this->attributeValues($response, 'data-t3events-performance-detail'));
    }

    private function eventDetail(string $event): ResponseInterface
    {
        return $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event', 'event' => $this->uids[self::EVENT_TABLE][$event]]
        ));
    }

    private function plainText(ResponseInterface $response): string
    {
        return (string)preg_replace('/\s+/', ' ', (string)$this->xpath($response)->evaluate('string(//body)'));
    }
}
