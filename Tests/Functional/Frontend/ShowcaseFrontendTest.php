<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use DWenzel\T3events\Fixture\ShowcaseFixtures;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\CMS\Core\Information\Typo3Version;

/**
 * End-to-end tests of the list and detail views with plain URLs (no route
 * configuration in the site).
 */
class ShowcaseFrontendTest extends AbstractShowcaseFrontendTestCase
{
    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function eventListDataProvider(): array
    {
        return [
            'upcoming events: future, end dates respected, by date ascending' => [
                'upcoming-events',
                ['NEWeventFestival', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventTheatre', 'NEWeventJazz'],
            ],
            'past events: by date descending' => [
                'past-events',
                ['NEWeventFestival', 'NEWeventMatinee'],
            ],
            'concerts only: filtered by event type' => [
                'concerts',
                ['NEWeventCancelled', 'NEWeventTheatre', 'NEWeventJazz'],
            ],
        ];
    }

    /**
     * Hidden events and events outside the filter are absent, because the
     * list contains exactly the expected events.
     *
     * @param list<string> $expectedEvents
     */
    #[Test]
    #[DataProvider('eventListDataProvider')]
    public function eventListShowsExpectedEventsInOrder(string $page, array $expectedEvents): void
    {
        $response = $this->request(self::SHOWCASE_URL . $page);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, $expectedEvents),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    #[Test]
    public function performanceListShowsOneEntryPerDateWithoutCancelled(): void
    {
        $response = $this->request(self::SHOWCASE_URL . 'performances');

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::PERFORMANCE_TABLE, [
                'NEWperfWorkshop1', 'NEWperfTheatre', 'NEWperfWorkshop2', 'NEWperfJazz', 'NEWperfWorkshop3',
            ]),
            $this->attributeValues($response, 'data-t3events-performance')
        );
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, [
                'NEWeventWorkshop', 'NEWeventTheatre', 'NEWeventWorkshop', 'NEWeventJazz', 'NEWeventWorkshop',
            ]),
            $this->attributeValues($response, 'data-t3events-performance-event')
        );
    }

    /**
     * @return array<string, array{array<string, string>, list<string>}>
     */
    public static function sortFormDataProvider(): array
    {
        return [
            'title descending' => [
                ['sortBy' => 'headline', 'sortDirection' => 'desc'],
                ['NEWeventFestival', 'NEWeventWorkshop', 'NEWeventCancelled', 'NEWeventJazz', 'NEWeventTheatre'],
            ],
            'title ascending' => [
                ['sortBy' => 'headline', 'sortDirection' => 'asc'],
                ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventFestival'],
            ],
            'date descending' => [
                ['sortBy' => 'performances.date', 'sortDirection' => 'desc'],
                ['NEWeventJazz', 'NEWeventTheatre', 'NEWeventWorkshop', 'NEWeventCancelled', 'NEWeventFestival'],
            ],
        ];
    }

    /**
     * The "Upcoming events" plugin is not cached, so the values of the sort form are applied.
     *
     * @param array<string, string> $overwriteDemand
     * @param list<string> $expectedEvents
     */
    #[Test]
    #[DataProvider('sortFormDataProvider')]
    public function sortFormChangesOrderOfUncachedList(array $overwriteDemand, array $expectedEvents): void
    {
        $response = $this->postForm(
            self::SHOWCASE_URL . 'upcoming-events',
            ['tx_t3events_eventlist' => ['overwriteDemand' => $overwriteDemand]]
        );

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, $expectedEvents),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    /**
     * The uncached list keeps the sort selection in the frontend session of the visitor.
     */
    #[Test]
    public function sortSelectionOfUncachedListIsKeptInTheSession(): void
    {
        $sorted = $this->postForm(
            self::SHOWCASE_URL . 'upcoming-events',
            ['tx_t3events_eventlist' => ['overwriteDemand' => ['sortBy' => 'headline', 'sortDirection' => 'asc']]]
        );
        $cookie = $this->sessionCookie($sorted);
        self::assertNotSame([], $cookie, 'The frontend session is started');

        $expected = $this->uidsOf(
            self::EVENT_TABLE,
            ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventFestival']
        );
        $again = $this->executeFrontendSubRequest(
            (new InternalRequest(self::SHOWCASE_URL . 'upcoming-events'))->withCookieParams($cookie)
        );
        self::assertSame($expected, $this->attributeValues($again, 'data-t3events-event'));

        $otherVisitor = $this->request(self::SHOWCASE_URL . 'upcoming-events');
        self::assertNotSame($expected, $this->attributeValues($otherVisitor, 'data-t3events-event'));
    }

    /**
     * @return array<string, string>
     */
    private function sessionCookie(ResponseInterface $response): array
    {
        foreach ($response->getHeader('Set-Cookie') as $header) {
            if (preg_match('/^([^=;]+)=([^;]*)/', $header, $matches) === 1) {
                return [$matches[1] => urldecode($matches[2])];
            }
        }

        return [];
    }

    #[Test]
    public function sortFormIsShownWithConfiguredOrderOnlyForUncachedList(): void
    {
        $uncached = $this->xpath($this->request(self::SHOWCASE_URL . 'upcoming-events'));
        $cached = $this->xpath($this->request(self::SHOWCASE_URL . 'past-events'));

        self::assertSame(1, $uncached->query('//form[@data-t3events-sort-form]')->length);
        self::assertSame(1, $uncached->query('//form[@data-t3events-sort-form]//input[@value="performances.date"][@checked]')->length);
        self::assertSame(1, $uncached->query('//form[@data-t3events-sort-form]//input[@value="asc"][@checked]')->length);
        self::assertSame(0, $cached->query('//form[@data-t3events-sort-form]')->length);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function detailLinkDataProvider(): array
    {
        return [
            'from event list' => ['upcoming-events', 'NEWeventFestival'],
            'from performance list' => ['performances', 'NEWeventWorkshop'],
        ];
    }

    /**
     * Follows the first detail link of a list, as a visitor would.
     */
    #[Test]
    #[DataProvider('detailLinkDataProvider')]
    public function detailLinkOfListShowsEvent(string $listPage, string $expectedEvent): void
    {
        $links = $this->xpath($this->request(self::SHOWCASE_URL . $listPage))
            ->query('//a[contains(@href, "tx_t3events_eventlist%5Bevent%5D=")]/@href');
        self::assertGreaterThan(0, $links->length);

        $response = $this->request(self::BASE_URL . $links->item(0)->nodeValue);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, [$expectedEvent]),
            $this->attributeValues($response, 'data-t3events-event-detail')
        );
    }

    /**
     * @return array<string, array{string, int, list<string>}>
     */
    public static function eventDetailDataProvider(): array
    {
        return [
            'visible event' => ['NEWeventJazz', 200, ['NEWeventJazz']],
            'past event' => ['NEWeventMatinee', 200, ['NEWeventMatinee']],
            // settings.event.detail.errorHandling = pageNotFoundHandler
            'hidden event' => ['NEWeventHidden', 404, []],
        ];
    }

    /**
     * @param list<string> $expectedEvents
     */
    #[Test]
    #[DataProvider('eventDetailDataProvider')]
    public function eventDetailView(string $event, int $expectedStatus, array $expectedEvents): void
    {
        $response = $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event', 'event' => $this->uids[self::EVENT_TABLE][$event]]
        ));

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, $expectedEvents),
            $this->attributeValues($response, 'data-t3events-event-detail')
        );
        if ($expectedStatus === 301 && (new Typo3Version())->getMajorVersion() < 14) {
            // TYPO3 13 sends the status of a plugin redirect with header(),
            // which has no effect in a sub request on the CLI.
            return;
        }
        self::assertSame($expectedStatus, $response->getStatusCode());
        if ($expectedStatus === 301) {
            self::assertStringEndsWith('/t3events-showcase/upcoming-events', $response->getHeaderLine('location'));
        }
    }

    #[Test]
    public function eventDetailViewOfUnknownEventIsNotFound(): void
    {
        $response = $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event', 'event' => 999999]
        ));

        self::assertSame(404, $response->getStatusCode());
    }

    /**
     * Without an event the detail view redirects to the list page (settings.listPid).
     */
    #[Test]
    public function eventDetailViewWithoutEventRedirectsToList(): void
    {
        $response = $this->request($this->pluginUrl(
            ShowcaseFixtures::EVENT_DETAIL_PAGE,
            'event',
            'tx_t3events_eventlist',
            ['action' => 'show', 'controller' => 'Event']
        ));

        self::assertSame([], $this->attributeValues($response, 'data-t3events-event-detail'));
        if ((new Typo3Version())->getMajorVersion() < 14) {
            // TYPO3 13 sends the status of a plugin redirect with header(),
            // which has no effect in a sub request on the CLI.
            return;
        }
        self::assertSame(301, $response->getStatusCode());
        self::assertStringEndsWith('/t3events-showcase/upcoming-events', $response->getHeaderLine('location'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function performanceDetailDataProvider(): array
    {
        return [
            'single performance' => ['NEWperfJazz'],
            'sold out' => ['NEWperfTheatre'],
            'running since yesterday' => ['NEWperfFestival'],
        ];
    }

    #[Test]
    #[DataProvider('performanceDetailDataProvider')]
    public function performanceDetailView(string $performance): void
    {
        $response = $this->request($this->pluginUrl(
            'NEWperformancesPage',
            'performances',
            'tx_t3events_performancelist',
            [
                'action' => 'show',
                'controller' => 'Performance',
                'performance' => $this->uids[self::PERFORMANCE_TABLE][$performance],
            ]
        ));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::PERFORMANCE_TABLE, [$performance]),
            $this->attributeValues($response, 'data-t3events-performance-detail')
        );
    }

    /**
     * settings.performance.show has no errorHandling; it falls back to
     * settings.performance.detail.errorHandling = pageNotFoundHandler.
     */
    #[Test]
    public function performanceDetailViewOfUnknownPerformanceIsNotFound(): void
    {
        $response = $this->request($this->pluginUrl(
            'NEWperformancesPage',
            'performances',
            'tx_t3events_performancelist',
            ['action' => 'show', 'controller' => 'Performance', 'performance' => 999999]
        ));

        self::assertSame(404, $response->getStatusCode());
        self::assertSame([], $this->attributeValues($response, 'data-t3events-performance-detail'));
    }

    /**
     * @return array<string, array{array<string, array<string, string>>, list<string>}>
     */
    public static function eventListPluginOptionsDataProvider(): array
    {
        return [
            'statuses excluded: events with only cancelled performances are absent' => [
                ['constraints' => ['settings.statuses' => 'NEWstatusCancelled', 'settings.excludeSelectedStatuses' => '1']],
                ['NEWeventTheatre', 'NEWeventJazz'],
            ],
            'statuses selected: only events with a cancelled performance' => [
                ['constraints' => ['settings.statuses' => 'NEWstatusCancelled', 'settings.excludeSelectedStatuses' => '0']],
                ['NEWeventCancelled'],
            ],
            'sort option "Title" of the plugin form' => [
                ['sDEF' => ['settings.order' => 'event.headline|asc']],
                ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled'],
            ],
        ];
    }

    /**
     * Options of the plugin form on the list "Concerts only" (future concerts,
     * by date: Cancelled, Theatre, Jazz).
     *
     * @param array<string, array<string, string>> $settingsBySheet
     * @param list<string> $expectedEvents
     */
    #[Test]
    #[DataProvider('eventListPluginOptionsDataProvider')]
    public function eventListAppliesPluginOptions(array $settingsBySheet, array $expectedEvents): void
    {
        $this->configurePlugin('NEWcontentConcerts', $settingsBySheet);

        $response = $this->request(self::SHOWCASE_URL . 'concerts');

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, $expectedEvents),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    /**
     * Upcoming events by date: Festival (Jazz, Classical; Main hall), Cancelled
     * (Classical; Main hall), Workshop (Studio), Theatre (Theatre; Studio),
     * Jazz (Jazz; Main hall).
     *
     * @return array<string, array{array<string, string>, list<string>}>
     */
    public static function conjunctionDataProvider(): array
    {
        return [
            'OR within genres, AND with venues' => [
                [
                    'settings.categoryConjunction' => 'OR',
                    'settings.genres' => 'NEWgenreJazz,NEWgenreTheatre',
                    'settings.venues' => 'NEWvenueStudio',
                ],
                ['NEWeventTheatre'],
            ],
            'OR within genres only' => [
                ['settings.categoryConjunction' => 'OR', 'settings.genres' => 'NEWgenreJazz,NEWgenreTheatre'],
                ['NEWeventFestival', 'NEWeventTheatre', 'NEWeventJazz'],
            ],
            'OR within venues, AND with event types' => [
                [
                    'settings.categoryConjunction' => 'OR',
                    'settings.venues' => 'NEWvenueHall,NEWvenueStudio',
                    'settings.eventTypes' => 'NEWtypeWorkshop,NEWtypeFestival',
                ],
                ['NEWeventFestival', 'NEWeventWorkshop'],
            ],
            'AND: all selected genres' => [
                ['settings.categoryConjunction' => 'AND', 'settings.genres' => 'NEWgenreJazz,NEWgenreClassical'],
                ['NEWeventFestival'],
            ],
            'AND across groups' => [
                [
                    'settings.categoryConjunction' => 'AND',
                    'settings.genres' => 'NEWgenreClassical',
                    'settings.venues' => 'NEWvenueHall',
                ],
                ['NEWeventFestival', 'NEWeventCancelled'],
            ],
        ];
    }

    /**
     * The conjunction applies within each group (genres, venues, event types,
     * categories); the groups are combined with AND, as in performance lists.
     *
     * @param array<string, string> $constraints
     * @param list<string> $expectedEvents
     */
    #[Test]
    #[DataProvider('conjunctionDataProvider')]
    public function eventListAppliesConjunctionWithinEachGroup(array $constraints, array $expectedEvents): void
    {
        $this->configurePlugin('NEWcontentUpcoming', ['constraints' => $constraints]);

        $response = $this->request(self::SHOWCASE_URL . 'upcoming-events');

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, $expectedEvents),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }
}
