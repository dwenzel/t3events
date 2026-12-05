<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use DWenzel\T3events\Fixture\ShowcaseFixtures;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

/**
 * iCalendar downloads of the detail views: page types 1481289580 (event) and
 * 1481289579 (performance), linked from the detail views if
 * settings.iCalendar.showLinks is set.
 */
class ICalendarDownloadTest extends AbstractShowcaseFrontendTestCase
{
    private function eventDetail(string $event): ResponseInterface
    {
        return $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event', 'event' => $this->uids[self::EVENT_TABLE][$event]]
        ));
    }

    private function download(ResponseInterface $detail, string $type): ResponseInterface
    {
        $links = $this->xpath($detail)->query('//a[@data-t3events-icalendar="' . $type . '"]/@href');
        self::assertGreaterThan(0, $links->length, 'The detail view links to the download');

        return $this->request(self::BASE_URL . $links->item(0)->nodeValue);
    }

    /**
     * @return list<string>
     */
    private function lines(ResponseInterface $response): array
    {
        $body = (string)$response->getBody();
        self::assertStringEndsWith("\r\n", $body);
        self::assertSame(0, preg_match("/(?<!\r)\n/", $body), 'Every line ends with CRLF');

        return explode("\r\n", rtrim($body, "\r\n"));
    }

    #[Test]
    public function detailViewsHaveNoDownloadLinksByDefault(): void
    {
        self::assertSame(0, $this->xpath($this->eventDetail('NEWeventWorkshop'))->query('//a[@data-t3events-icalendar]')->length);
    }

    #[Test]
    public function eventDownloadContainsAllPerformances(): void
    {
        $this->addShowcaseTypoScript('plugin.tx_t3events.settings.iCalendar.showLinks = 1');

        $response = $this->download($this->eventDetail('NEWeventWorkshop'), 'event');

        self::assertSame(200, $response->getStatusCode());
        self::assertStringStartsWith('text/calendar', $response->getHeaderLine('Content-Type'));
        $lines = $this->lines($response);
        self::assertSame('BEGIN:VCALENDAR', $lines[0]);
        self::assertSame('END:VCALENDAR', end($lines));
        $uids = array_values(array_filter($lines, static fn(string $line): bool => str_starts_with($line, 'UID:')));
        $expected = array_map(
            static fn(int $uid): string => 'UID:t3events-performance-' . $uid . '@website.local',
            [
                $this->uids[self::PERFORMANCE_TABLE]['NEWperfWorkshop1'],
                $this->uids[self::PERFORMANCE_TABLE]['NEWperfWorkshop2'],
                $this->uids[self::PERFORMANCE_TABLE]['NEWperfWorkshop3'],
            ]
        );
        sort($expected);
        sort($uids);
        self::assertSame($expected, $uids);
        foreach ($lines as $line) {
            self::assertLessThanOrEqual(75, strlen($line), 'Lines are folded: ' . $line);
            if (str_starts_with($line, 'DTSTART:') || str_starts_with($line, 'DTEND:')) {
                self::assertMatchesRegularExpression('/^DT(START|END):\d{8}T\d{6}Z$/', $line);
            }
        }
    }

    #[Test]
    public function performanceDownloadContainsThePerformance(): void
    {
        $this->addShowcaseTypoScript('plugin.tx_t3events.settings.iCalendar.showLinks = 1');

        $response = $this->download($this->eventDetail('NEWeventJazz'), 'performance');

        self::assertSame(200, $response->getStatusCode());
        $lines = $this->lines($response);
        self::assertSame(1, count(array_keys($lines, 'BEGIN:VEVENT')));
        self::assertContains(
            'UID:t3events-performance-' . $this->uids[self::PERFORMANCE_TABLE]['NEWperfJazz'] . '@website.local',
            $lines
        );
    }
}
