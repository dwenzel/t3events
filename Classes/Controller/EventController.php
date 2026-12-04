<?php

namespace DWenzel\T3events\Controller;

/**
 * This file is part of the TYPO3 CMS project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Exception\NoSuchArgumentException;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use DWenzel\T3events\Domain\Factory\Dto\EventDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\SearchFactory;
use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Repository\CategoryRepository;
use DWenzel\T3events\Domain\Repository\EventRepository;
use DWenzel\T3events\Domain\Repository\EventTypeRepository;
use DWenzel\T3events\Domain\Repository\GenreRepository;
use DWenzel\T3events\Domain\Repository\VenueRepository;
use DWenzel\T3events\Session\SessionInterface;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use DWenzel\T3events\Utility\SettingsUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Property\Exception\TargetNotFoundException;

/**
 * Class EventController
 *
 * @package DWenzel\T3events\Controller
 */
class EventController extends ActionController
{
    use DemandTrait, EntityNotFoundHandlerTrait, FilterableControllerTrait, FilterListTrait,
        OverwriteDemandSessionTrait, SettingsUtilityTrait, SearchTrait, TranslateTrait;

    const EVENT_QUICK_MENU_ACTION = 'quickMenuAction';
    const EVENT_LIST_ACTION = 'listAction';
    const EVENT_SHOW_ACTION = 'showAction';

    public function __construct(protected EventDemandFactory $eventDemandFactory, protected EventRepository $eventRepository, protected EventTypeRepository $eventTypeRepository, protected GenreRepository $genreRepository, SearchFactory $searchFactory, protected SessionInterface $session, SettingsUtility $settingsUtility, protected VenueRepository $venueRepository)
    {
        $this->searchFactory = $searchFactory;
        $this->settingsUtility = $settingsUtility;
    }


    /**
     * initializes all actions
     * @throws NoSuchArgumentException
     */
    public function initializeAction(): void
    {
        $this->settings = $this->mergeSettings();
        $this->initializeOverwriteDemandSession();
    }

    /**
     * action list
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function listAction(?array $overwriteDemand = null, int $currentPage = 1): ResponseInterface
    {
        $overwriteDemand = $this->resolveOverwriteDemand($overwriteDemand);

        $demand = $this->eventDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        $events = $this->eventRepository->findDemanded($demand);

        /** @var QueryResultInterface<int, Event> $events */
        if (!$events->count() && (bool)($this->settings['hideIfEmptyResult'] ?? false)) {
            // option "Hide plugin content if empty result"
            return $this->htmlResponse('');
        }
        if (!$events->count()) {
            $this->addFlashMessage(
                $this->translate('tx_t3events.noEventsForSelectionMessage'),
                $this->translate('tx_t3events.noEventsForSelectionTitle'),
                ContextualFeedbackSeverity::WARNING
            );
        }

        $contentObject = $this->request->getAttribute('currentContentObject');
        $templateVariables = [
            'events' => $events,
            'demand' => $demand,
            SI::SETTINGS => $this->settings,
            SI::OVERWRITE_DEMAND => $overwriteDemand,
            // @phpstan-ignore-next-line nullsafe.neverNull (getAttribute may return null at runtime; nullsafe retained)
            'data' => $contentObject?->data ?? []
        ];

        if (!empty($this->settings['event']['list']['paginate'])) {
            $itemsPerPage = (int)($this->settings['event']['list']['itemsPerPage'] ?? 5);
            $paginator = new QueryResultPaginator($events, $currentPage, $itemsPerPage);
            $templateVariables['paginator'] = $paginator;
            $templateVariables['pagination'] = new SimplePagination($paginator);
        }

        $this->emitSignal(self::class, self::EVENT_LIST_ACTION, $templateVariables);
        $this->view->assignMultiple($templateVariables);
        $this->addPageCacheTags(['tx_t3events_domain_model_event']);
        return $this->htmlResponse();
    }

    protected ?CategoryRepository $categoryRepository = null;

    public function injectCategoryRepository(CategoryRepository $categoryRepository): void
    {
        $this->categoryRepository = $categoryRepository;
    }

    protected function getCategoryRepository(): ?CategoryRepository
    {
        return $this->categoryRepository;
    }

    /**
     * Event list with filter and sort form (plugin "Event list with filter",
     * not cached). The selection comes from the GET form and is kept in the
     * session of the visitor for this content element.
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function filterListAction(?array $overwriteDemand = null, int $currentPage = 1): ResponseInterface
    {
        $overwriteDemand = $this->resolveOverwriteDemand($overwriteDemand);

        $demand = $this->eventDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        $events = $this->eventRepository->findDemanded($demand);

        $itemsPerPage = (int)($this->settings['event']['list']['itemsPerPage'] ?? 5);
        $paginator = new QueryResultPaginator($events, max(1, $currentPage), $itemsPerPage > 0 ? $itemsPerPage : 5);
        $templateVariables = [
            'events' => $events,
            'demand' => $demand,
            SI::SETTINGS => $this->settings,
            SI::OVERWRITE_DEMAND => $overwriteDemand,
            'filterOptions' => $this->getFilterListOptions(),
            'pluginNamespace' => $this->getPluginNamespace(),
            'sortOptions' => [
                'performances.date' => 'tx_t3events.date',
                'headline' => 'tx_t3events_domain_model_event.headline',
            ],
            'paginator' => $paginator,
            'pagination' => new SimplePagination($paginator),
            'data' => $this->getContentElementData(),
        ];

        $this->emitSignal(self::class, self::EVENT_LIST_ACTION, $templateVariables);
        $this->view->assignMultiple($templateVariables);
        return $this->htmlResponse();
    }

    /**
     * action show
     *
     */
    public function showAction(?Event $event = null): ResponseInterface
    {
        if ($event === null && $this->request->hasArgument('event') && $this->request->getArgument('event') !== '') {
            // The argument is optional, so Extbase passes null for a missing
            // or hidden event. Handled by EntityNotFoundHandlerTrait.
            throw new TargetNotFoundException('The requested event could not be found', 1796371201);
        }
        if ($event === null) {
            $listPid = (int)($this->settings['listPid'] ?? 0);
            $routing = $this->request->getAttribute('routing');
            $currentPageId = $routing instanceof PageArguments ? $routing->getPageId() : 0;
            $uri = $this->uriBuilder->reset()
                ->setTargetPageUid($listPid > 0 ? $listPid : $currentPageId)
                ->build();
            return $this->redirectToUri($uri, null, 301);
        }

        $templateVariables = [
            SI::SETTINGS => $this->settings,
            'event' => $event
        ];
        $this->emitSignal(self::class, self::EVENT_SHOW_ACTION, $templateVariables);
        $this->view->assignMultiple($templateVariables);
        $this->addPageCacheTags([
            'tx_t3events_domain_model_event',
            'tx_t3events_domain_model_event_' . $event->getUid(),
        ]);
        return $this->htmlResponse();
    }

    /**
     * @param string[] $tags
     */
    protected function addPageCacheTags(array $tags): void
    {
        $cacheDataCollector = $this->request->getAttribute('frontend.cache.collector');
        if ($cacheDataCollector !== null) {
            // @extensionScannerIgnoreLine
            $cacheDataCollector->addCacheTags(
                ...array_map(static fn(string $tag): CacheTag => new CacheTag($tag), $tags)
            );
        }
    }

    /**
     * action quickMenu
     *
     */
    public function quickMenuAction(): ResponseInterface
    {
        $overwriteDemand = $this->getStoredOverwriteDemand();

        // get filter options from plugin
        $genres = $this->genreRepository->findMultipleByUid($this->settings[SI::GENRES], 'title');
        $venues = $this->venueRepository->findMultipleByUid($this->settings[SI::VENUES], 'title');
        $eventTypes = $this->eventTypeRepository->findMultipleByUid($this->settings[SI::EVENT_TYPES], 'title');

        $templateVariables = [
            SI::GENRES => $genres,
            SI::VENUES => $venues,
            SI::EVENT_TYPES => $eventTypes,
            SI::SETTINGS => $this->settings,
            SI::OVERWRITE_DEMAND => $overwriteDemand
        ];

        $this->emitSignal(self::class, self::EVENT_QUICK_MENU_ACTION, $templateVariables);
        $this->view->assignMultiple(
            $templateVariables
        );
        return $this->htmlResponse();
    }
}
