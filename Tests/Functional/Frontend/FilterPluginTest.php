<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Frontend;

use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Cache\Backend\TransientMemoryBackend;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;

/**
 * Plugins "Event list with filter" and "Performance list with filter": a GET
 * form on an uncached plugin. The arguments are excluded from the cHash, so
 * filter URLs need no cHash, even with enforced cHash validation.
 *
 * "Events with filter" lists the upcoming events by date: Festival (Jazz,
 * Classical; Main hall), Cancelled (Classical; Main hall), Workshop (Studio),
 * Theatre (Theatre; Studio), Jazz (Jazz; Main hall).
 */
class FilterPluginTest extends AbstractShowcaseFrontendTestCase
{
    protected array $configurationToUseInTestInstance = [
        'FE' => ['cacheHash' => ['enforceValidation' => true]],
        // Class schemas are not kept between the tests of this class. On
        // TYPO3 13 / PHP 8.3 the class schema cache written by one test could
        // not be read by a later one (unserialize() warning in
        // AuthenticatedMessageDeserializer); the cache of a site is not affected.
        'SYS' => [
            'caching' => [
                'cacheConfigurations' => [
                    'extbase' => ['backend' => TransientMemoryBackend::class],
                ],
            ],
        ],
    ];

    private const string EVENT_FILTER_URL = self::SHOWCASE_URL . 'events-with-filter';
    private const string PERFORMANCE_FILTER_URL = self::SHOWCASE_URL . 'performances-with-filter';

    /**
     * @param array<string, mixed> $overwriteDemand
     */
    private function filterUrl(string $url, string $namespace, array $overwriteDemand): string
    {
        return $url . '?' . http_build_query([$namespace => ['overwriteDemand' => $overwriteDemand]]);
    }

    #[Test]
    public function eventFilterListShowsFormAndAllEventsWithoutSelection(): void
    {
        $response = $this->request(self::EVENT_FILTER_URL);
        $xpath = $this->xpath($response);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(1, $xpath->query('//form[@data-t3events-filter-form][@method="get"]')->length);
        // all genres of the storage folder are offered
        self::assertSame(3 + 1, $xpath->query('//select[@name="tx_t3events_eventfilterlist[overwriteDemand][genre]"]/option')->length);
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventFestival', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventTheatre', 'NEWeventJazz']),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    #[Test]
    public function eventFilterListAppliesGenreFromGetRequestWithoutCacheHash(): void
    {
        $response = $this->request($this->filterUrl(
            self::EVENT_FILTER_URL,
            'tx_t3events_eventfilterlist',
            ['genre' => (string)$this->uids['tx_t3events_domain_model_genre']['NEWgenreJazz']]
        ));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventFestival', 'NEWeventJazz']),
            $this->attributeValues($response, 'data-t3events-event')
        );
        $selected = $this->xpath($response)->query('//select[@name="tx_t3events_eventfilterlist[overwriteDemand][genre]"]/option[@selected]/@value');
        self::assertSame((string)$this->uids['tx_t3events_domain_model_genre']['NEWgenreJazz'], $selected->item(0)?->nodeValue);
    }

    /**
     * The plugin is not cached: requests with different filters on the same
     * (cached) page give different lists.
     */
    #[Test]
    public function eventFilterListIsRenderedForEachRequest(): void
    {
        $studio = $this->request($this->filterUrl(
            self::EVENT_FILTER_URL,
            'tx_t3events_eventfilterlist',
            ['venue' => (string)$this->uids['tx_t3events_domain_model_venue']['NEWvenueStudio']]
        ));
        $hall = $this->request($this->filterUrl(
            self::EVENT_FILTER_URL,
            'tx_t3events_eventfilterlist',
            ['venue' => (string)$this->uids['tx_t3events_domain_model_venue']['NEWvenueHall']]
        ));

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventWorkshop', 'NEWeventTheatre']),
            $this->attributeValues($studio, 'data-t3events-event')
        );
        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventFestival', 'NEWeventCancelled', 'NEWeventJazz']),
            $this->attributeValues($hall, 'data-t3events-event')
        );
    }

    #[Test]
    public function eventFilterListSortsByTitle(): void
    {
        $response = $this->request($this->filterUrl(
            self::EVENT_FILTER_URL,
            'tx_t3events_eventfilterlist',
            ['sortBy' => 'headline', 'sortDirection' => 'asc']
        ));

        self::assertSame(
            $this->uidsOf(self::EVENT_TABLE, ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventFestival']),
            $this->attributeValues($response, 'data-t3events-event')
        );
    }

    /**
     * The selection is kept in the frontend session of the visitor.
     */
    #[Test]
    public function eventFilterListKeepsTheSelectionInTheSession(): void
    {
        $sorted = $this->request($this->filterUrl(
            self::EVENT_FILTER_URL,
            'tx_t3events_eventfilterlist',
            ['sortBy' => 'headline', 'sortDirection' => 'asc']
        ));
        $cookie = $this->sessionCookie($sorted);
        self::assertNotSame([], $cookie, 'The frontend session is started');

        $expected = $this->uidsOf(
            self::EVENT_TABLE,
            ['NEWeventTheatre', 'NEWeventJazz', 'NEWeventCancelled', 'NEWeventWorkshop', 'NEWeventFestival']
        );
        $again = $this->executeFrontendSubRequest(
            (new InternalRequest(self::EVENT_FILTER_URL))->withCookieParams($cookie)
        );
        self::assertSame($expected, $this->attributeValues($again, 'data-t3events-event'));

        $otherVisitor = $this->request(self::EVENT_FILTER_URL);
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
    public function eventFilterListLinksToTheDetailViewOfTheEventList(): void
    {
        $response = $this->request(self::EVENT_FILTER_URL);
        $links = $this->xpath($response)->query('//*[@data-t3events-event]//a/@href');

        self::assertGreaterThan(0, $links->length);
        foreach ($links as $link) {
            self::assertStringContainsString('tx_t3events_eventlist%5Bevent%5D', (string)$link->nodeValue);
            self::assertStringNotContainsString('eventfilterlist', (string)$link->nodeValue);
        }
    }

    #[Test]
    public function performanceFilterListAppliesVenue(): void
    {
        $response = $this->request($this->filterUrl(
            self::PERFORMANCE_FILTER_URL,
            'tx_t3events_performancefilterlist',
            ['venue' => (string)$this->uids['tx_t3events_domain_model_venue']['NEWvenueStudio']]
        ));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            $this->uidsOf(self::PERFORMANCE_TABLE, ['NEWperfWorkshop1', 'NEWperfTheatre', 'NEWperfWorkshop2', 'NEWperfWorkshop3']),
            $this->attributeValues($response, 'data-t3events-performance')
        );
    }

    #[Test]
    public function paginationOfFilterListKeepsTheFilter(): void
    {
        $this->addShowcaseTypoScript('plugin.tx_t3events.settings.performance.list.itemsPerPage = 2');
        $studio = (string)$this->uids['tx_t3events_domain_model_venue']['NEWvenueStudio'];

        $firstPage = $this->request($this->filterUrl(self::PERFORMANCE_FILTER_URL, 'tx_t3events_performancefilterlist', ['venue' => $studio]));
        $nextLink = (string)$this->xpath($firstPage)->query('//li[@class="next"]/a/@href')->item(0)?->nodeValue;
        $secondPage = $this->request(str_starts_with($nextLink, 'http') ? $nextLink : self::BASE_URL . $nextLink);

        self::assertStringContainsString('tx_t3events_performancefilterlist%5BoverwriteDemand%5D%5Bvenue%5D=' . $studio, $nextLink);
        self::assertSame(
            $this->uidsOf(self::PERFORMANCE_TABLE, ['NEWperfWorkshop2', 'NEWperfWorkshop3']),
            $this->attributeValues($secondPage, 'data-t3events-performance')
        );
    }
}
