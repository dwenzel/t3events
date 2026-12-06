<?php

declare(strict_types=1);

namespace DWenzel\T3events\Fixture;

/**
 * This file is part of the "Events" project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

/**
 * Showcase of t3events: a page tree with a storage folder, event records and
 * pages with plugins in typical configurations.
 *
 * The result is a DataHandler data map. Records reference each other by
 * NEW ids; dates are relative to the given day, so "upcoming" and "past"
 * stay true whenever the fixtures are seeded.
 *
 * Integrators can use the plugin configurations below as examples: each
 * content element lists its settings in the subheader.
 */
class ShowcaseFixtures
{
    public const ROOT_PAGE = 'NEWshowcaseRoot';
    public const STORAGE_FOLDER = 'NEWstorageFolder';
    public const EVENT_DETAIL_PAGE = 'NEWeventDetailPage';

    public const ROOT_PAGE_TITLE = 't3events showcase';

    protected const ORDER_DATE_ASC = 'performances.date|asc,performances.begin|asc';
    protected const ORDER_DATE_DESC = 'performances.date|desc,performances.begin|desc';

    protected const DOKTYPE_PAGE = 1;
    protected const DOKTYPE_FOLDER = 254;

    /**
     * Pages below the showcase root, in menu order.
     * NEW id => [title, slug segment, hidden in menu]
     */
    protected const SUBPAGES = [
        'NEWupcomingPage' => ['Upcoming events', 'upcoming-events', false],
        'NEWpastPage' => ['Past events', 'past-events', false],
        'NEWconcertsPage' => ['Concerts only', 'concerts', false],
        'NEWperformancesPage' => ['Performances', 'performances', false],
        'NEWeventFilterPage' => ['Events with filter', 'events-with-filter', false],
        'NEWperformanceFilterPage' => ['Performances with filter', 'performances-with-filter', false],
        self::EVENT_DETAIL_PAGE => ['Event detail', 'event', true],
        self::STORAGE_FOLDER => ['Event records', 'event-records', true],
    ];

    /**
     * @return array<string, array<string, array<string, mixed>>> DataHandler data map
     */
    public function dataMap(int $parentPageUid, \DateTimeImmutable $today): array
    {
        return [
            'pages' => $this->pages($parentPageUid),
            'sys_template' => $this->templates(),
            'sys_category' => [
                'NEWcategoryOutdoor' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Outdoor'],
            ],
            'tx_t3events_domain_model_eventtype' => [
                'NEWtypeConcert' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Concert', 'link' => 'https://example.org/concerts'],
                'NEWtypeWorkshop' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Workshop'],
                'NEWtypeFestival' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Festival'],
            ],
            'tx_t3events_domain_model_genre' => [
                'NEWgenreJazz' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Jazz', 'link' => 'https://example.org/jazz'],
                'NEWgenreClassical' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Classical'],
                'NEWgenreTheatre' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Theatre'],
            ],
            'tx_t3events_domain_model_audience' => [
                'NEWaudienceAdults' => [
                    'pid' => self::STORAGE_FOLDER,
                    'title' => 'Adults',
                    'description' => 'Visitors from 18 years',
                    'link' => 'https://example.org/adults',
                ],
                'NEWaudienceChildren' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Children'],
            ],
            'tx_t3events_domain_model_venue' => [
                'NEWvenueHall' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Main hall', 'link' => 'https://example.org/main-hall'],
                'NEWvenueStudio' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Studio'],
            ],
            'tx_t3events_domain_model_organizer' => [
                'NEWorganizer' => ['pid' => self::STORAGE_FOLDER, 'name' => 'Showcase cultural centre', 'link' => 'https://example.org'],
            ],
            'tx_t3events_domain_model_performancestatus' => [
                'NEWstatusSoldOut' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Sold out', 'css_class' => 'sold-out', 'priority' => 10],
                'NEWstatusCancelled' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Cancelled', 'css_class' => 'cancelled', 'priority' => 20],
            ],
            'tx_t3events_domain_model_eventlocation' => [
                'NEWlocationCentre' => [
                    'pid' => self::STORAGE_FOLDER,
                    'name' => 'Cultural centre',
                    'address' => 'Example street 1',
                    'zip' => '12345',
                    'place' => 'Example town',
                    'country' => 'Germany',
                    'details' => 'Entrance on the courtyard side, step-free access.',
                    'www' => 'https://example.org/cultural-centre',
                    'latitude' => '50.1109',
                    'longitude' => '8.6821',
                ],
            ],
            'tx_t3events_domain_model_event' => $this->events($today),
            'tx_t3events_domain_model_performance' => $this->performances($today),
            'tx_t3events_domain_model_ticketclass' => $this->ticketClasses(),
            'tx_t3events_domain_model_notification' => $this->notifications($today),
            'tt_content' => $this->contentElements(),
        ];
    }

    /**
     * Titles of the pages a tester visits, by NEW id.
     *
     * @return array<string, string>
     */
    public function frontendPages(): array
    {
        $pages = [self::ROOT_PAGE => self::ROOT_PAGE_TITLE];
        foreach (self::SUBPAGES as $id => [$title, , $hiddenInMenu]) {
            if (!$hiddenInMenu) {
                $pages[$id] = $title;
            }
        }

        return $pages;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function pages(int $parentPageUid): array
    {
        $pages = [
            self::ROOT_PAGE => [
                'pid' => $parentPageUid,
                'title' => self::ROOT_PAGE_TITLE,
                'slug' => '/t3events-showcase',
                'doktype' => self::DOKTYPE_PAGE,
                'hidden' => 0,
            ],
        ];
        // DataHandler inserts a page with a positive pid as first child:
        // insert in reverse order to get the menu order of SUBPAGES.
        foreach (array_reverse(self::SUBPAGES, true) as $id => [$title, $slug, $hiddenInMenu]) {
            $pages[$id] = [
                'pid' => self::ROOT_PAGE,
                'title' => $title,
                'slug' => '/t3events-showcase/' . $slug,
                'doktype' => $id === self::STORAGE_FOLDER ? self::DOKTYPE_FOLDER : self::DOKTYPE_PAGE,
                'nav_hide' => $hiddenInMenu ? 1 : 0,
                'hidden' => 0,
            ];
        }

        return $pages;
    }

    /**
     * Extension template on the showcase root: renders the content of the
     * showcase pages and a menu, includes the static TypoScript of t3events.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function templates(): array
    {
        return [
            'NEWtemplate' => [
                'pid' => self::ROOT_PAGE,
                'title' => 't3events showcase',
                'root' => 0,
                'clear' => 0,
                'include_static_file' => 'EXT:t3events/Configuration/TypoScript',
                'constants' => 'plugin.tx_t3events.persistence.storagePid = ',
                'config' => <<<'TYPOSCRIPT'
                    page >
                    page = PAGE
                    page {
                        includeCSS.t3eventsBasic = EXT:t3events/Resources/Public/Css/t3eventsBasic.css
                        10 = HMENU
                        10 {
                            special = directory
                            special.value.data = leveluid : 1
                            wrap = <nav><ul>|</ul></nav>
                            1 = TMENU
                            1.NO.wrapItemAndSub = <li>|</li>
                            1.CUR = 1
                            1.CUR.wrapItemAndSub = <li><strong>|</strong></li>
                        }
                        20 = TEXT
                        20.data = page:title
                        20.wrap = <h1>|</h1>
                        30 < styles.content.get
                    }
                    TYPOSCRIPT,
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function events(\DateTimeImmutable $today): array
    {
        $event = static fn(array $values): array => $values + [
            'pid' => self::STORAGE_FOLDER,
            'organizer' => 'NEWorganizer',
            'hidden' => 0,
        ];

        return [
            'NEWeventJazz' => $event([
                'headline' => 'Jazz evening',
                'subtitle' => 'Single performance',
                'teaser' => 'An event with exactly one upcoming performance.',
                'description' => '<p>Shows the most common case: one event, one date.</p>',
                'event_type' => 'NEWtypeConcert',
                'genre' => 'NEWgenreJazz',
                'venue' => 'NEWvenueHall',
                'audience' => 'NEWaudienceAdults',
                'keywords' => 'jazz, evening, concert',
                'related' => 'NEWeventFestival',
                'related_schedules' => 'NEWperfWorkshop1',
                'performances' => 'NEWperfJazz',
            ]),
            'NEWeventWorkshop' => $event([
                'headline' => 'Photography workshop',
                'subtitle' => 'Several performances',
                'teaser' => 'An event with three upcoming dates.',
                'description' => '<p>The list shows the event once, the performance list shows every date.</p>',
                'event_type' => 'NEWtypeWorkshop',
                'venue' => 'NEWvenueStudio',
                'audience' => 'NEWaudienceAdults',
                'performances' => 'NEWperfWorkshop1,NEWperfWorkshop2,NEWperfWorkshop3',
            ]),
            'NEWeventFestival' => $event([
                'headline' => 'Summer festival',
                'subtitle' => 'Running now',
                'teaser' => 'One performance that started yesterday and ends in two days.',
                'description' => '<p>Visible in "upcoming" lists only if the end date is respected.</p>',
                'event_type' => 'NEWtypeFestival',
                'genre' => 'NEWgenreJazz,NEWgenreClassical',
                'venue' => 'NEWvenueHall',
                'audience' => 'NEWaudienceAdults,NEWaudienceChildren',
                'categories' => 'NEWcategoryOutdoor',
                'new_until' => $today->modify('+7 days')->getTimestamp(),
                'archive_date' => $today->modify('+30 days')->getTimestamp(),
                'performances' => 'NEWperfFestival',
            ]),
            'NEWeventMatinee' => $event([
                'headline' => 'Chamber music matinee',
                'subtitle' => 'Past event',
                'teaser' => 'An event whose only performance was a month ago.',
                'description' => '<p>Appears in lists for past events only.</p>',
                'event_type' => 'NEWtypeConcert',
                'genre' => 'NEWgenreClassical',
                'venue' => 'NEWvenueHall',
                'audience' => 'NEWaudienceAdults',
                'performances' => 'NEWperfMatinee',
            ]),
            'NEWeventTheatre' => $event([
                'headline' => 'Children\'s theatre',
                'subtitle' => 'Sold out',
                'teaser' => 'An upcoming performance with the status "Sold out".',
                'description' => '<p>Shows how a performance status is rendered.</p>',
                'event_type' => 'NEWtypeConcert',
                'genre' => 'NEWgenreTheatre',
                'venue' => 'NEWvenueStudio',
                'audience' => 'NEWaudienceChildren',
                'performances' => 'NEWperfTheatre',
            ]),
            'NEWeventCancelled' => $event([
                'headline' => 'Open air concert',
                'subtitle' => 'Cancelled',
                'teaser' => 'An upcoming performance with the status "Cancelled".',
                'description' => '<p>The performance list on "Performances" excludes cancelled performances.</p>',
                'event_type' => 'NEWtypeConcert',
                'genre' => 'NEWgenreClassical',
                'venue' => 'NEWvenueHall',
                'audience' => 'NEWaudienceAdults',
                'performances' => 'NEWperfCancelled',
            ]),
            'NEWeventHidden' => $event([
                'headline' => 'Hidden event',
                'subtitle' => 'Not visible',
                'teaser' => 'A hidden record. It must not appear in the frontend.',
                'event_type' => 'NEWtypeConcert',
                'venue' => 'NEWvenueHall',
                'performances' => 'NEWperfHidden',
                'hidden' => 1,
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function performances(\DateTimeImmutable $today): array
    {
        $performance = static fn(string $dayOffset, int $begin, int $end, array $values = []): array => $values + [
            'pid' => self::STORAGE_FOLDER,
            'date' => $today->modify($dayOffset)->getTimestamp(),
            'admission' => $begin - 1800,
            'begin' => $begin,
            'end' => $end,
            'event_location' => 'NEWlocationCentre',
        ];

        return [
            'NEWperfJazz' => $performance('+14 days', self::time(19, 30), self::time(22, 0), [
                'status_info' => 'Few tickets left at the box office.',
                'price_notice' => 'Reduced prices for students and pensioners.',
                'provider_type' => 1,
                'external_provider_link' => 'https://tickets.example.org/jazz-evening',
                'additional_link' => 'https://example.org/jazz-evening-programme',
                'ticket_class' => 'NEWticketJazzNormal,NEWticketJazzReduced',
            ]),
            'NEWperfWorkshop1' => $performance('+7 days', self::time(10, 0), self::time(16, 0), [
                'no_handling_fee' => 1,
                'ticket_class' => 'NEWticketWorkshop',
            ]),
            'NEWperfWorkshop2' => $performance('+14 days', self::time(10, 0), self::time(16, 0)),
            'NEWperfWorkshop3' => $performance('+21 days', self::time(10, 0), self::time(16, 0), [
                'status' => 'NEWstatusSoldOut',
            ]),
            'NEWperfFestival' => $performance('-1 day', self::time(12, 0), self::time(23, 0), [
                'end_date' => $today->modify('+2 days')->getTimestamp(),
            ]),
            'NEWperfMatinee' => $performance('-30 days', self::time(11, 0), self::time(13, 0)),
            'NEWperfTheatre' => $performance('+10 days', self::time(15, 0), self::time(16, 30), [
                'status' => 'NEWstatusSoldOut',
            ]),
            'NEWperfCancelled' => $performance('+5 days', self::time(20, 0), self::time(22, 30), [
                'status' => 'NEWstatusCancelled',
            ]),
            'NEWperfHidden' => $performance('+3 days', self::time(18, 0), self::time(20, 0)),
        ];
    }

    /**
     * Ticket classes of the performances; type 0 normal, 1 reduced, 2 special.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function ticketClasses(): array
    {
        return [
            'NEWticketJazzNormal' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Stalls', 'color' => '#1f77b4', 'price' => '25.00', 'type' => 0],
            'NEWticketJazzReduced' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Stalls', 'color' => '#1f77b4', 'price' => '15.00', 'type' => 1],
            'NEWticketWorkshop' => ['pid' => self::STORAGE_FOLDER, 'title' => 'Participation', 'color' => '#2ca02c', 'price' => '80.00', 'type' => 2],
        ];
    }

    /**
     * Sent notifications as extensions based on t3events store them: one in
     * HTML (with formatting and a script, which the backend must not run) and
     * one in plain text.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function notifications(\DateTimeImmutable $today): array
    {
        $notification = static fn(array $values): array => $values + [
            'pid' => self::STORAGE_FOLDER,
            'recipient' => 'visitor@example.org',
            'sender' => 'events@example.org',
            'sender_email' => 'events@example.org',
            'sender_name' => 'Showcase cultural centre',
            'sent_at' => $today->modify('-1 day')->getTimestamp(),
        ];

        return [
            'NEWnotificationHtml' => $notification([
                'subject' => 'Booking confirmation (HTML)',
                'format' => 'html',
                'bodytext' => implode(LF, [
                    '<h1 style="color: #b00;">Booking confirmed</h1>',
                    '<p>Dear visitor,</p>',
                    '<p>thank you for your <strong>booking</strong> for <em>Jazz evening</em>.</p>',
                    '<ul><li>2 tickets</li><li>Total: 48.00 EUR</li></ul>',
                    '<p><a href="https://example.org">Your booking</a></p>',
                    '<script>document.body.textContent = "The script was run.";</script>',
                ]),
            ]),
            'NEWnotificationPlain' => $notification([
                'subject' => 'Booking confirmation (plain text)',
                'format' => 'plain',
                'bodytext' => implode(LF, [
                    'Dear visitor,',
                    '',
                    'thank you for your booking for Jazz evening.',
                    '',
                    '- 2 tickets',
                    '- Total: 48.00 EUR',
                ]),
            ]),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    protected function contentElements(): array
    {
        return [
            'NEWcontentJazz' => [
                'pid' => self::STORAGE_FOLDER,
                'CType' => 'text',
                'header' => 'Programme',
                'bodytext' => '<p>A content element of the event "Jazz evening", shown in its detail view.</p>',
                // inline child of the event (field content_elements); tt_content is written in the second pass
                'tx_t3events_event' => 'NEWeventJazz',
            ],
            'NEWcontentUpcoming' => $this->plugin(
                'NEWupcomingPage',
                't3events_eventlist',
                'Upcoming events',
                'Event list: period future only, respecting end dates, ordered by date ascending, details on "Event detail".',
                [
                    'sDEF' => [
                        'settings.order' => self::ORDER_DATE_ASC,
                        'settings.maxItems' => '20',
                    ],
                    'constraints' => ['settings.period' => 'futureOnly', 'settings.respectEndDate' => '1'],
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentPast' => $this->plugin(
                'NEWpastPage',
                't3events_eventlist',
                'Past events',
                'Event list: period past only, ordered by date descending.',
                [
                    'sDEF' => ['settings.order' => self::ORDER_DATE_DESC],
                    'constraints' => ['settings.period' => 'pastOnly'],
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentConcerts' => $this->plugin(
                'NEWconcertsPage',
                't3events_eventlist',
                'Upcoming concerts',
                'Event list: period future only, event type "Concert".',
                [
                    'sDEF' => ['settings.order' => self::ORDER_DATE_ASC],
                    'constraints' => [
                        'settings.period' => 'futureOnly',
                        'settings.eventTypes' => 'NEWtypeConcert',
                    ],
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentPerformances' => $this->plugin(
                'NEWperformancesPage',
                't3events_performancelist',
                'Upcoming performances',
                'Performance list: one entry per date, period future only, cancelled performances excluded, ordered by date ascending.',
                [
                    'sDEF' => ['settings.order' => self::ORDER_DATE_ASC],
                    'constraints' => [
                        'settings.period' => 'futureOnly',
                        'settings.statuses' => 'NEWstatusCancelled',
                        'settings.excludeSelectedStatuses' => '1',
                    ],
                    // the performance list links to the detail view of the event
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentEventFilter' => $this->plugin(
                'NEWeventFilterPage',
                't3events_eventfilterlist',
                'Events with filter',
                'Event list with filter: visitors filter by search term, genre, venue and event type and sort the list.'
                . ' Period future only, respecting end dates. Not cached.',
                [
                    'sDEF' => ['settings.order' => self::ORDER_DATE_ASC],
                    'constraints' => ['settings.period' => 'futureOnly', 'settings.respectEndDate' => '1'],
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentPerformanceFilter' => $this->plugin(
                'NEWperformanceFilterPage',
                't3events_performancefilterlist',
                'Performances with filter',
                'Performance list with filter: one entry per date, visitors filter and sort the list.'
                . ' Period future only, cancelled performances excluded. Not cached.',
                [
                    'sDEF' => ['settings.order' => self::ORDER_DATE_ASC],
                    'constraints' => [
                        'settings.period' => 'futureOnly',
                        'settings.statuses' => 'NEWstatusCancelled',
                        'settings.excludeSelectedStatuses' => '1',
                    ],
                    'pages' => ['settings.detailPid' => self::EVENT_DETAIL_PAGE],
                ]
            ),
            'NEWcontentEventDetail' => $this->plugin(
                self::EVENT_DETAIL_PAGE,
                't3events_eventlist',
                'Event detail',
                'Event list plugin on the detail page: renders the event selected in an event or performance list.',
                ['pages' => ['settings.listPid' => 'NEWupcomingPage']]
            ),
        ];
    }

    /**
     * @param array<string, array<string, string>> $settingsBySheet sheet => [field => value]
     * @return array<string, mixed>
     */
    protected function plugin(string $page, string $contentType, string $header, string $description, array $settingsBySheet): array
    {
        $sheets = [];
        foreach ($settingsBySheet as $sheet => $fields) {
            foreach ($fields as $field => $value) {
                $sheets[$sheet]['lDEF'][$field]['vDEF'] = $value;
            }
        }

        return [
            'pid' => $page,
            'CType' => $contentType,
            'header' => $header,
            'subheader' => $description,
            'pages' => self::STORAGE_FOLDER,
            'pi_flexform' => ['data' => $sheets],
        ];
    }

    protected static function time(int $hours, int $minutes): int
    {
        return $hours * 3600 + $minutes * 60;
    }
}
