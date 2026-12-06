<?php

namespace DWenzel\T3events\Controller\Backend;

use DWenzel\T3events\Controller\ModuleDataTrait;
use DWenzel\T3events\Controller\PerformanceController;
use DWenzel\T3events\Controller\SettingsUtilityTrait;
use DWenzel\T3events\Domain\Model\Dto\AbstractDemand;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Performance;
use DWenzel\T3events\Domain\Model\Dto\SearchFactory;
use DWenzel\T3events\Domain\Repository\CategoryRepository;
use DWenzel\T3events\Domain\Repository\EventTypeRepository;
use DWenzel\T3events\Domain\Repository\GenreRepository;
use DWenzel\T3events\Domain\Repository\PerformanceRepository;
use DWenzel\T3events\Domain\Repository\VenueRepository;
use DWenzel\T3events\Service\ModuleDataStorageService;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use DWenzel\T3events\Utility\SettingsUtility;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\Components\ButtonBar;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Class ScheduleController
 */
class ScheduleController extends PerformanceController
{
    use ModuleDataTrait, FormTrait, SettingsUtilityTrait, BackendModuleViewTrait, ModuleListTrait;

    public function __construct(ModuleDataStorageService $moduleDataStorageService, CategoryRepository $categoryRepository, PerformanceRepository $performanceRepository, GenreRepository $genreRepository, VenueRepository $venueRepository, EventTypeRepository $eventTypeRepository, SearchFactory $searchFactory, SettingsUtility $settingsUtility, private readonly ModuleTemplateFactory $moduleTemplateFactory, private readonly IconFactory $iconFactory)
    {
        $this->moduleDataStorageService = $moduleDataStorageService;
        parent::__construct($categoryRepository, $performanceRepository, $genreRepository, $venueRepository, $eventTypeRepository, $searchFactory, $settingsUtility);
    }

    /**
     * @throws \Exception
     */
    public function processRequest(RequestInterface $request): ResponseInterface
    {
        $this->moduleData = $this->moduleDataStorageService->loadModuleData($this->getModuleKey());

        $response = parent::processRequest($request);
        $this->moduleDataStorageService->persistModuleData($this->moduleData, $this->getModuleKey());
        return $response;
    }

    public function getModuleKey(): string
    {
        return 'events_m2';
    }

    /**
     * action list
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function listAction(?array $overwriteDemand = null, int $currentPage = 1): ResponseInterface
    {
        $filterSettings = $this->settings['filter'] ?? [];
        $filterOptions = $this->getFilterOptions($filterSettings);

        if ($overwriteDemand === null) {
            $overwriteDemand = $this->moduleData->getOverwriteDemand() ?? [];
        } else {
            $this->moduleData->setOverwriteDemand($overwriteDemand);
        }

        $demand = $this->createListDemand($overwriteDemand);
        $performances = $this->findListRecords($demand);
        if ($this->getStoragePages() === '') {
            $this->addFlashMessage(
                $this->translate('message.selectPage.text'),
                $this->translate('message.selectPage.title'),
                ContextualFeedbackSeverity::INFO
            );
        }

        $templateVariables = [
            'performances' => $performances,
            SI::OVERWRITE_DEMAND => $overwriteDemand,
            'demand' => $demand,
            SI::SETTINGS => $this->settings,
            'filterOptions' => $filterOptions,
            SI::MODULE => SI::ROUTE_SCHEDULE_MODULE
        ] + $this->getPaginationVariables($performances, $this->settings, $currentPage);

        $this->emitSignal(self::class, self::PERFORMANCE_LIST_ACTION, $templateVariables);

        return $this->renderWithModuleTemplate($templateVariables, 'Schedule/List');
    }

    /**
     * CSV file of all performances of the list with the current filter
     */
    public function downloadAction(): ResponseInterface
    {
        $demand = $this->createListDemand($this->moduleData->getOverwriteDemand() ?? []);
        $rows = [];
        foreach ($this->findListRecords($demand) as $performance) {
            if (!$performance instanceof Performance) {
                continue;
            }
            $begin = $performance->getBegin();
            $rows[] = [
                $performance->getUid(),
                $performance->getDate()?->format('Y-m-d'),
                $begin !== null && $begin > 0 ? gmdate('H:i', $begin) : '',
                $performance->getEvent()?->getHeadline(),
                $performance->getEventLocation()?->getName(),
                $performance->getEvent()?->getEventType()?->getTitle(),
                $performance->getStatus()?->getTitle(),
            ];
        }

        return $this->createCsvResponse(
            'schedules_' . date('Y-m-d_H-i') . '.csv',
            [
                'uid',
                $this->translate('label.date'),
                $this->translate('label.begin'),
                $this->translate('label.event'),
                $this->translate('label.eventLocation'),
                $this->translate('label.eventType'),
                $this->translate('label.status'),
            ],
            $rows
        );
    }

    /**
     * Demand of the list and the CSV download
     *
     * @param array<string, mixed> $overwriteDemand
     */
    protected function createListDemand(array $overwriteDemand): DemandInterface
    {
        $demand = $this->performanceDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        // Performances ignore the storage page by default (extension configuration)
        if ($demand instanceof AbstractDemand) {
            $demand->setStoragePages($this->getStoragePages());
        }

        return $demand;
    }

    /**
     * Performances of the list and the CSV download
     *
     * @return QueryResultInterface<int, \TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface>|array<never>
     */
    protected function findListRecords(DemandInterface $demand): QueryResultInterface|array
    {
        if ($this->getStoragePages() === '') {
            return [];
        }

        return $this->performanceRepository->findDemanded($demand);
    }

    /**
     * @param array<string, mixed> $templateVariables
     */
    protected function renderWithModuleTemplate(array $templateVariables, string $template): ResponseInterface
    {
        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        if (!empty($templateVariables['performances'])) {
            $buttonBar = $moduleTemplate->getDocHeaderComponent()->getButtonBar();
            $downloadButton = $buttonBar->makeLinkButton()
                ->setHref((string)$this->uriBuilder->reset()->uriFor('download'))
                ->setTitle($this->translate('button.downloadCsv'))
                ->setShowLabelText(true)
                ->setIcon($this->iconFactory->getIcon('actions-download', IconSize::SMALL));
            $buttonBar->addButton($downloadButton, ButtonBar::BUTTON_POSITION_LEFT, 1);
        }
        $this->patchModuleTemplateView($moduleTemplate);
        $moduleTemplate->assignMultiple($templateVariables);
        return $moduleTemplate->renderResponse($template);
    }
}
