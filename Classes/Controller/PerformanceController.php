<?php

namespace DWenzel\T3events\Controller;

/**
 * This file is part of the "Events" project.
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
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Mvc\Exception\NoSuchArgumentException;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Factory\Dto\PerformanceDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\SearchFactory;
use DWenzel\T3events\Domain\Model\Performance;
use DWenzel\T3events\Domain\Repository\CategoryRepository;
use DWenzel\T3events\Domain\Repository\EventTypeRepository;
use DWenzel\T3events\Domain\Repository\GenreRepository;
use DWenzel\T3events\Domain\Repository\PerformanceRepository;
use DWenzel\T3events\Domain\Repository\VenueRepository;
use DWenzel\T3events\Events\PerformanceListActionEvent;
use DWenzel\T3events\Utility\SettingsUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;


/**
 * Class PerformanceController
 *
 * @package DWenzel\T3events\Controller
 */
class PerformanceController
    extends ActionController
    implements FilterableControllerInterface
{
    use
        DemandTrait, EntityNotFoundHandlerTrait, FilterableControllerTrait, FilterListTrait,
        OverwriteDemandSessionTrait, SearchTrait, SessionTrait,
        SettingsUtilityTrait, TranslateTrait;

    const PERFORMANCE_LIST_ACTION = 'listAction';
    const PERFORMANCE_QUICK_MENU_ACTION = 'quickMenuAction';
    const PERFORMANCE_SHOW_ACTION = 'showAction';
    const SESSION_NAME_SPACE = 'performanceController';
    protected ?ContentObjectRenderer $contentObject = null;
    protected PerformanceDemandFactory $performanceDemandFactory;



    /**
     * Constructor
     */
    public function __construct(protected CategoryRepository $categoryRepository, protected PerformanceRepository $performanceRepository, protected GenreRepository $genreRepository, protected VenueRepository $venueRepository, protected EventTypeRepository $eventTypeRepository, SearchFactory $searchFactory, SettingsUtility $settingsUtility)
    {
        $this->performanceDemandFactory = GeneralUtility::makeInstance(PerformanceDemandFactory::class);
        $this->settingsUtility = $settingsUtility;
        $this->searchFactory = $searchFactory;
        $this->namespace = static::class;
    }

    /**
     * initializes all actions
     * @throws NoSuchArgumentException
     */
    public function initializeAction(): void
    {
        $this->settings = $this->mergeSettings();
        $contentObject = $this->request->getAttribute('currentContentObject');
        $this->contentObject = $contentObject instanceof ContentObjectRenderer ? $contentObject : null;
        $this->initializeOverwriteDemandSession();
    }

    /**
     * action list
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function listAction(?array $overwriteDemand = null): ResponseInterface
    {
        $overwriteDemand = $this->resolveOverwriteDemand($overwriteDemand);

        $demand = $this->performanceDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        $performances = $this->performanceRepository->findDemanded($demand);
        if (!$performances->count() && (bool)($this->settings['hideIfEmptyResult'] ?? false)) {
            // option "Hide plugin content if empty result"
            return $this->htmlResponse('');
        }

        /** @var \TYPO3\CMS\Extbase\Persistence\QueryResultInterface<int, \TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface> $performances */
        /** @var PerformanceListActionEvent $event */
        // @phpstan-ignore-next-line nullsafe.neverNull (contentObject may be null at runtime; nullsafe retained)
        $event = $this->eventDispatcher->dispatch(new PerformanceListActionEvent($performances, $this->settings, $demand, $this->contentObject?->data ?? [], $overwriteDemand));
        $this->view->assignMultiple($event->toArray());
        if (!empty($this->settings['performance']['list']['paginate'])) {
            $itemsPerPage = (int)($this->settings['performance']['list']['itemsPerPage'] ?? 10);
            // read from the request: the backend ScheduleController extends this action
            $currentPage = $this->request->hasArgument('currentPage')
                ? max(1, (int)$this->request->getArgument('currentPage'))
                : 1;
            $paginator = new QueryResultPaginator($performances, $currentPage, $itemsPerPage > 0 ? $itemsPerPage : 10);
            $this->view->assignMultiple([
                'paginator' => $paginator,
                'pagination' => new SimplePagination($paginator),
            ]);
        }
        $this->addPageCacheTags(['tx_t3events_domain_model_performance']);
        return $this->htmlResponse();
    }

    protected function getCategoryRepository(): ?CategoryRepository
    {
        return $this->categoryRepository;
    }

    /**
     * Performance list with filter and sort form (plugin "Performance list
     * with filter", not cached). The selection comes from the GET form and is
     * kept in the session of the visitor for this content element.
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function filterListAction(?array $overwriteDemand = null, int $currentPage = 1): ResponseInterface
    {
        $overwriteDemand = $this->resolveOverwriteDemand($overwriteDemand);

        $demand = $this->performanceDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        $performances = $this->performanceRepository->findDemanded($demand);

        $itemsPerPage = (int)($this->settings['performance']['list']['itemsPerPage'] ?? 10);
        $paginator = new QueryResultPaginator($performances, max(1, $currentPage), $itemsPerPage > 0 ? $itemsPerPage : 10);
        $this->view->assignMultiple([
            'performances' => $performances,
            'demand' => $demand,
            SI::SETTINGS => $this->settings,
            SI::OVERWRITE_DEMAND => $overwriteDemand,
            'filterOptions' => $this->getFilterListOptions(),
            'pluginNamespace' => $this->getPluginNamespace(),
            'sortOptions' => [
                'date' => 'tx_t3events.date',
                'event.headline' => 'tx_t3events_domain_model_event.headline',
            ],
            'paginator' => $paginator,
            'pagination' => new SimplePagination($paginator),
            'data' => $this->getContentElementData(),
        ]);
        return $this->htmlResponse();
    }

    /**
     * action show
     *
     */
    public function showAction(Performance $performance): ResponseInterface
    {
        $templateVariables = [
            SI::SETTINGS => $this->settings,
            'performance' => $performance
        ];

        $this->emitSignal(self::class, self::PERFORMANCE_SHOW_ACTION, $templateVariables);
        $this->view->assignMultiple($templateVariables);
        $this->addPageCacheTags([
            'tx_t3events_domain_model_performance',
            'tx_t3events_domain_model_performance_' . $performance->getUid(),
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
        $filterConfiguration = [
            SI::LEGACY_KEY_GENRE => $this->settings[SI::GENRES] ?? null,
            'venue' => $this->settings[SI::VENUES] ?? null,
            'eventType' => $this->settings[SI::EVENT_TYPES] ?? null,
            'category' => $this->settings['categories'] ?? null,
        ];
        $filterOptions = $this->getFilterOptions($filterConfiguration);

        $templateVariables = [
            'filterOptions' => $filterOptions,
            SI::GENRES => $filterOptions[SI::GENRES],
            SI::VENUES => $filterOptions[SI::VENUES],
            SI::EVENT_TYPES => $filterOptions[SI::EVENT_TYPES],
            SI::SETTINGS => $this->settings,
            SI::OVERWRITE_DEMAND => $overwriteDemand
        ];
        $this->emitSignal(self::class, self::PERFORMANCE_QUICK_MENU_ACTION, $templateVariables);
        $this->view->assignMultiple(
            $templateVariables
        );
        return $this->htmlResponse();
    }

    /**
     * Create Demand from Settings
     * This method is kept for backwards compatibility only.
     *
     * @param array<string, mixed> $settings
     * @deprecated Use demand factory instead
     */
    protected function createDemandFromSettings(array $settings): DemandInterface
    {
        return $this->performanceDemandFactory->createFromSettings($settings);
    }
}
