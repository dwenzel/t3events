<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use DWenzel\T3events\Fixture\ShowcaseFixtures;
use PHPUnit\Framework\Attributes\Test;

/**
 * Times of performances (admission, begin, end) are stored as seconds since
 * midnight, as the backend form saves them. They are shown unchanged,
 * independent of the time zone of the server.
 */
class PerformanceTimesTest extends AbstractShowcaseFrontendTestCase
{
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['phpTimeZone' => 'Europe/Berlin'],
    ];

    #[Test]
    public function eventDetailShowsDateAndBeginOfPerformance(): void
    {
        $response = $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event', 'event' => $this->uids[self::EVENT_TABLE]['NEWeventJazz']]
        ));
        $dateInfo = trim((string)$this->xpath($response)->evaluate('string(//*[@data-t3events-performance-date])'));

        // the performance of the showcase is in 14 days
        $date = (new \DateTimeImmutable('today +14 days', new \DateTimeZone('Europe/Berlin')))->format('d.m.Y');
        self::assertStringContainsString($date, $dateInfo);
        self::assertStringContainsString('19:30', $dateInfo);
        self::assertStringNotContainsString('20:30', $dateInfo);
    }

    #[Test]
    public function performanceDetailShowsAdmissionBeginAndEnd(): void
    {
        $response = $this->request($this->pluginUrl(
            'NEWperformancesPage',
            'performances',
            'tx_t3events_performancelist',
            [
                'action' => 'show',
                'controller' => 'Performance',
                'performance' => $this->uids[self::PERFORMANCE_TABLE]['NEWperfJazz'],
            ]
        ));
        $content = (string)$response->getBody();

        self::assertStringContainsString('19:00', $content, 'admission');
        self::assertStringContainsString('19:30', $content, 'begin');
        self::assertStringContainsString('22:00', $content, 'end');
        self::assertStringNotContainsString('70200', $content);
    }
}
