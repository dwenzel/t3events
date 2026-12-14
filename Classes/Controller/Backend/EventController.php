<?php

namespace DWenzel\T3events\Controller\Backend;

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
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Backend\Routing\UriBuilder;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Backend\Template\Components\ButtonBar;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Imaging\IconFactory;
use Psr\Http\Message\ResponseInterface;
use DWenzel\T3events\CallStaticTrait;
use DWenzel\T3events\Controller\AbstractBackendController;
use DWenzel\T3events\Controller\AudienceRepositoryTrait;
use DWenzel\T3events\Controller\CategoryRepositoryTrait;
use DWenzel\T3events\Controller\CompanyRepositoryTrait;
use DWenzel\T3events\Controller\DemandTrait;
use DWenzel\T3events\Controller\EventDemandFactoryTrait;
use DWenzel\T3events\Controller\EventRepositoryTrait;
use DWenzel\T3events\Controller\EventTypeRepositoryTrait;
use DWenzel\T3events\Controller\FilterableControllerInterface;
use DWenzel\T3events\Controller\FilterableControllerTrait;
use DWenzel\T3events\Controller\GenreRepositoryTrait;
use DWenzel\T3events\Controller\ModuleDataTrait;
use DWenzel\T3events\Controller\NotificationRepositoryTrait;
use DWenzel\T3events\Controller\NotificationServiceTrait;
use DWenzel\T3events\Controller\PersistenceManagerTrait;
use DWenzel\T3events\Controller\SearchTrait;
use DWenzel\T3events\Controller\SettingsUtilityTrait;
use DWenzel\T3events\Controller\SignalTrait;
use DWenzel\T3events\Controller\TranslateTrait;
use DWenzel\T3events\Controller\VenueRepositoryTrait;
use DWenzel\T3events\Domain\Model\Dto\AbstractDemand;
use DWenzel\T3events\Domain\Model\Dto\ButtonDemand;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Model\Dto\SearchFactory;
use DWenzel\T3events\Service\ModuleDataStorageService;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use DWenzel\T3events\Utility\SettingsUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Class EventController
 */
class EventController extends AbstractBackendController implements FilterableControllerInterface
{
    use
        AudienceRepositoryTrait, BackendViewTrait, CallStaticTrait,
        CategoryRepositoryTrait, CompanyRepositoryTrait, DemandTrait,
        EventDemandFactoryTrait, EventRepositoryTrait, EventTypeRepositoryTrait,
        FilterableControllerTrait, FormTrait, GenreRepositoryTrait,
        ModuleDataTrait, NotificationRepositoryTrait, NotificationServiceTrait,
        PersistenceManagerTrait, SearchTrait, SettingsUtilityTrait, SignalTrait,
        ModuleListTrait, TranslateTrait, VenueRepositoryTrait;

    const LIST_ACTION = 'listAction';
    const EXTENSION_KEY = 't3events';

    /** @var array<int, array<string, mixed>> */
    protected array $buttonConfiguration = [
        [
            ButtonDemand::TABLE_KEY => SI::TABLE_EVENTS,
            ButtonDemand::LABEL_KEY => 'button.newAction.event',
            ButtonDemand::ACTION_KEY => 'new',
            ButtonDemand::ICON_KEY => 'ext-t3events-event',
            ButtonDemand::OVERLAY_KEY => 'overlay-new',
            ButtonDemand::ICON_SIZE_KEY => IconSize::SMALL
        ]
    ];

    public function __construct(SettingsUtility $settingsUtility, ModuleDataStorageService $moduleDataStorageService, private readonly ModuleTemplateFactory $moduleTemplateFactory, SearchFactory $searchFactory, private readonly UriBuilder $backendUriBuilder, private readonly IconFactory $iconFactory)
    {
        $this->moduleDataStorageService = $moduleDataStorageService;
        $this->settingsUtility = $settingsUtility;
        $this->searchFactory = $searchFactory;
    }

    public function initializeNewAction(): void
    {
        $this->pageUid = $this->getNewRecordPid();
    }

    /**
     * action list
     *
     * @param array<string, mixed>|null $overwriteDemand
     */
    public function listAction(?array $overwriteDemand = null, int $currentPage = 1): ResponseInterface
    {
        $overwriteDemand = $this->resolveModuleOverwriteDemand($overwriteDemand);
        $demand = $this->createListDemand($overwriteDemand);
        $events = $this->findListRecords($demand);

        if ($this->getStoragePages() === '') {
            $this->addFlashMessage(
                $this->translate('message.selectPage.text'),
                $this->translate('message.selectPage.title'),
                ContextualFeedbackSeverity::INFO
            );
        } elseif (count($events) === 0) {
            $this->addFlashMessage(
                $this->translate('message.noEventFound.text'),
                $this->translate('message.noEventFound.title'),
                ContextualFeedbackSeverity::WARNING
            );
        }
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        $persistenceConfig = $configuration[SI::PERSISTENCE] ?? [];
        $templateVariables = [
            SI::EVENTS => $events,
            SI::DEMAND => $demand,
            SI::OVERWRITE_DEMAND => $overwriteDemand,
            'filterOptions' => $this->getFilterOptions($this->settings[SI::FILTER] ?? []),
            SI::STORAGE_PID => is_array($persistenceConfig) ? ($persistenceConfig[SI::STORAGE_PID] ?? null) : null,
            SI::SETTINGS => $this->settings,
            SI::MODULE => SI::ROUTE_EVENT_MODULE
        ] + $this->getPaginationVariables($events, $this->settings, $currentPage);

        $this->emitSignal(self::class, self::LIST_ACTION, $templateVariables);
        return $this->renderWithModuleTemplate($templateVariables);
    }

    /**
     * CSV file of all events of the list with the current filter
     */
    public function downloadAction(): ResponseInterface
    {
        $demand = $this->createListDemand($this->resolveModuleOverwriteDemand(null));
        $rows = [];
        foreach ($this->findListRecords($demand) as $event) {
            if (!$event instanceof Event) {
                continue;
            }
            $dates = [];
            foreach ($event->getPerformances() as $performance) {
                $dates[] = $performance->getDate()?->format('Y-m-d');
            }
            $rows[] = [
                $event->getUid(),
                $event->getHeadline(),
                $event->getSubtitle(),
                $event->getEventType()?->getTitle(),
                implode(', ', array_map(static fn($genre): string => (string)$genre->getTitle(), $event->getGenre()->toArray())),
                implode(', ', array_map(static fn($audience): string => (string)$audience->getTitle(), $event->getAudience()->toArray())),
                implode(', ', array_filter($dates)),
            ];
        }

        return $this->createCsvResponse(
            'events_' . date('Y-m-d_H-i') . '.csv',
            [
                'uid',
                $this->translate('label.title'),
                $this->translate('label.subtitle'),
                $this->translate('label.eventType'),
                $this->translate('label.genres'),
                $this->translate('label.audience'),
                $this->translate('label.dates'),
            ],
            $rows
        );
    }

    /**
     * The filter of the request, otherwise the one stored in the module data
     *
     * @param array<string, mixed>|null $overwriteDemand
     * @return array<string, mixed>
     */
    protected function resolveModuleOverwriteDemand(?array $overwriteDemand): array
    {
        if ($overwriteDemand === null) {
            return $this->moduleData->getOverwriteDemand() ?? [];
        }
        $this->moduleData->setOverwriteDemand($overwriteDemand);

        return $overwriteDemand;
    }

    /**
     * Demand of the list and the CSV download
     *
     * @param array<string, mixed> $overwriteDemand
     */
    protected function createListDemand(array $overwriteDemand): DemandInterface
    {
        $demand = $this->eventDemandFactory->createFromSettings($this->settings);
        $this->overwriteDemandObject($demand, $overwriteDemand);
        // Only pages the backend user has access to. The Extbase query settings
        // contain the requested page unchecked, so the demand overrides them.
        if ($demand instanceof AbstractDemand) {
            $demand->setStoragePages($this->getStoragePages());
        }
        $this->moduleData->setDemand($demand);

        return $demand;
    }

    /**
     * Events of the list and the CSV download
     *
     * @return QueryResultInterface<int, \TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface>|array<never>
     */
    protected function findListRecords(DemandInterface $demand): QueryResultInterface|array
    {
        // The demand is restricted to the accessible storage pages (createListDemand())
        if ($this->getStoragePages() === '') {
            return [];
        }

        return $this->eventRepository->findDemanded($demand);
    }

    /**
     * Page for new events: the storage page from the module settings
     * (settings.persistence.storagePid), otherwise the first page of the list
     * (persistence.storagePid or the page selected in the page tree)
     */
    protected function getNewRecordPid(): int
    {
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        $configSettings = $configuration[SI::SETTINGS] ?? [];
        $settingsPersistence = is_array($configSettings) ? ($configSettings[SI::PERSISTENCE] ?? []) : [];
        if (is_array($settingsPersistence) && is_scalar($settingsPersistence[SI::STORAGE_PID] ?? null)) {
            $pid = $this->getFirstPage((string)$settingsPersistence[SI::STORAGE_PID]);
            if ($pid > 0) {
                return $pid;
            }
        }

        return $this->getFirstPage($this->getStoragePages());
    }

    /**
     * @param array<string, mixed> $templateVariables
     */
    protected function renderWithModuleTemplate(array $templateVariables): ResponseInterface
    {
        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);

        // Add "New Event" button to doc header
        $returnUrl = (string)$this->backendUriBuilder->buildUriFromRoute(
            SI::ROUTE_EVENT_MODULE,
            $this->pageUid > 0 ? ['id' => $this->pageUid] : []
        );
        $buttonBar = $moduleTemplate->getDocHeaderComponent()->getButtonBar();
        $newRecordPid = $this->getNewRecordPid();
        if ($newRecordPid > 0) {
            $newUrl = (string)$this->backendUriBuilder->buildUriFromRoute(SI::ROUTE_EDIT_RECORD_MODULE, [
                SI::EDIT => [SI::TABLE_EVENTS => [$newRecordPid => 'new']],
                SI::RETURN_URL => $returnUrl,
            ]);
            $newButton = $buttonBar->makeLinkButton()
                ->setHref($newUrl)
                ->setTitle($this->translate('button.newAction.event'))
                ->setShowLabelText(true)
                ->setIcon($this->iconFactory->getIcon('ext-t3events-event', IconSize::SMALL, 'overlay-new'));
            $buttonBar->addButton($newButton, ButtonBar::BUTTON_POSITION_LEFT, 1);
        }
        if (!empty($templateVariables[SI::EVENTS])) {
            $downloadButton = $buttonBar->makeLinkButton()
                ->setHref((string)$this->uriBuilder->reset()->uriFor('download'))
                ->setTitle($this->translate('button.downloadCsv'))
                ->setShowLabelText(true)
                ->setIcon($this->iconFactory->getIcon('actions-download', IconSize::SMALL));
            $buttonBar->addButton($downloadButton, ButtonBar::BUTTON_POSITION_LEFT, 2);
        }

        $this->patchModuleTemplateView($moduleTemplate);
        $moduleTemplate->assignMultiple($templateVariables);
        return $moduleTemplate->renderResponse('Event/List');
    }

    /**
     * Redirect to new record form
     */
    public function newAction(): ResponseInterface
    {
        return $this->redirectToCreateNewRecord(SI::TABLE_EVENTS);
    }

    public function getModuleKey(): string
    {
        return 'events_m1';
    }

    public function getConfigurationManager(): ConfigurationManagerInterface
    {
        return $this->configurationManager;
    }
}
