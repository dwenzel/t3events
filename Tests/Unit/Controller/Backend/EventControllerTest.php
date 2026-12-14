<?php

namespace DWenzel\T3events\Tests\Unit\Controller\Backend;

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

use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use DWenzel\T3events\Controller\Backend\EventController;
use DWenzel\T3events\Domain\Factory\Dto\EventDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Domain\Model\Dto\ModuleData;
use DWenzel\T3events\Domain\Repository\EventRepository;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use Nimut\TestingFramework\MockObject\AccessibleMockObjectInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Routing\UriBuilder;
use TYPO3\CMS\Core\Http\RedirectResponse;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3Fluid\Fluid\View\ViewInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;


/**
 * Class EventControllerTest
 */
class EventControllerTest extends UnitTestCase
{

    /**
     * @var EventController|\PHPUnit_Framework_MockObject_MockObject|AccessibleMockObjectInterface
     */
    protected $subject;

    /**
     * @var ModuleData | \PHPUnit_Framework_MockObject_MockObject
     */
    protected $moduleData;

    /**
     * @var ViewInterface | \PHPUnit_Framework_MockObject_MockObject
     */
    protected $view;

    /**
     * @var EventDemandFactory|\PHPUnit_Framework_MockObject_MockObject
     */
    protected $eventDemandFactory;

    /** @var EventDemand|\PHPUnit_Framework_MockObject_MockObject */
    protected $eventDemand;

    /**
     * @var QueryResultInterface|MockObject
     */
    protected $queryResult;

    /**
     * @var ConfigurationManagerInterface|MockObject
     */
    protected $configurationManager;

    /**
     * @var UriBuilder|MockObject
     */
    protected $uriBuilder;

    /**
     * set up
     */
    protected bool $hasAccessiblePages = true;

    public function setUp(): void
    {
        parent::setUp();
        $mockResponse = $this->getMockBuilder(ResponseInterface::class)->getMockForAbstractClass();
        $this->subject = $this->getAccessibleMock(
            EventController::class,
            ['emitSignal', 'getFilterOptions', 'overwriteDemandObject', 'addFlashMessage', 'translate', 'callStatic', 'renderWithModuleTemplate', 'restrictDemandToAccessiblePages'],
            [], '', false
        );
        $this->subject->method('renderWithModuleTemplate')->willReturn($mockResponse);
        $this->subject->method('restrictDemandToAccessiblePages')
            ->willReturnCallback(fn(): bool => $this->hasAccessiblePages);
        $this->view = $this->getMockForAbstractClass(
            ViewInterface::class
        );
        $this->queryResult = $this->getMockBuilder(QueryResultInterface::class)->getMockForAbstractClass();
        $this->moduleData = $this->getMockBuilder(ModuleData::class)->getMock();
        /** @var EventRepository|\PHPUnit_Framework_MockObject_MockObject $mockEventRepository */
        $mockEventRepository = $this->getMockBuilder(EventRepository::class)
            ->disableOriginalConstructor()->getMock();
        $mockEventRepository->method('findDemanded')->willReturn($this->queryResult);
        /** @var ConfigurationManagerInterface|\PHPUnit_Framework_MockObject_MockObject $mockConfigurationManager */
        $this->configurationManager = $this->getMockForAbstractClass(ConfigurationManagerInterface::class);
        /** @var EventDemandFactory|\PHPUnit_Framework_MockObject_MockObject $mockDemandFactory */
        $this->eventDemandFactory = $this->getMockBuilder(EventDemandFactory::class)
            ->onlyMethods(['createFromSettings'])->getMock();
        $this->subject->_set("eventDemandFactory", $this->eventDemandFactory);
        $this->subject->injectConfigurationManager($this->configurationManager);
        $this->inject(
            $this->subject,
            'view',
            $this->view
        );
        $this->inject(
            $this->subject,
            SI::SETTINGS,
            []
        );
        $this->subject->setModuleData($this->moduleData);
        $this->subject->_set("eventRepository", $mockEventRepository);
        $this->eventDemand = $this->getMockBuilder(EventDemand::class)
            ->getMock();

        $this->uriBuilder = $this->getMockBuilder(UriBuilder::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['buildUriFromRoute'])->getMock();
    }

    /**
     * @test
     */
    public function listActionCreatesDemandFromSettings()
    {
        $settings = [
            'filter' => []
        ];
        $mockDemand = $this->getMockForAbstractClass(
            DemandInterface::class
        );

        $this->inject(
            $this->subject,
            SI::SETTINGS,
            $settings
        );

        /** @var EventDemandFactory| \PHPUnit_Framework_MockObject_MockObject $demandFactory */
        $demandFactory = $this->subject->_get('eventDemandFactory');
        $demandFactory->expects($this->once())
            ->method('createFromSettings')
            ->with($settings)
            ->will($this->returnValue($mockDemand));

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionGetsOverwriteDemandFromModuleData()
    {
        $this->mockCreateDemandFromSettings();
        $this->moduleData->expects($this->once())
            ->method('getOverwriteDemand');
        $this->subject->listAction();
    }

    /**
     * @return DemandInterface |\PHPUnit_Framework_MockObject_MockObject
     */
    protected function mockCreateDemandFromSettings()
    {
        $mockDemand = $this->getMockForAbstractClass(
            DemandInterface::class
        );

        /** @var EventDemandFactory| \PHPUnit_Framework_MockObject_MockObject $demandFactory */
        $demandFactory = $this->subject->_get('eventDemandFactory');
        $demandFactory->expects($this->once())
            ->method('createFromSettings')
            ->will($this->returnValue($mockDemand));

        return $mockDemand;
    }

    /**
     * @test
     */
    public function listActionSetsOverwriteDemandOnModuleData()
    {
        $overwriteDemand = ['foo'];
        $this->mockCreateDemandFromSettings();
        $this->moduleData->expects($this->once())
            ->method('setOverwriteDemand')
            ->with($overwriteDemand);

        $this->subject->listAction($overwriteDemand);
    }

    /**
     * @test
     */
    public function listActionOverwritesDemandObject()
    {
        $mockDemandObject = $this->mockCreateDemandFromSettings();
        $overwriteDemand = ['foo'];
        $this->subject->expects($this->once())
            ->method('overwriteDemandObject')
            ->with($mockDemandObject, $overwriteDemand);

        $this->subject->listAction($overwriteDemand);
    }

    /**
     * @test
     */
    public function listActionEmitsSignal()
    {
        $this->mockCreateDemandFromSettings();

        // can not match expectedTemplateVariables - always got an array containing all arguments as third argument.
        $this->subject->expects($this->once())
            ->method('emitSignal');

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionRendersTemplateVariablesWithModuleTemplate()
    {
        $this->eventDemandFactory->expects($this->once())
            ->method('createFromSettings')
            ->will($this->returnValue($this->eventDemand));
        $this->subject->expects($this->once())
            ->method('renderWithModuleTemplate')
            ->with(
                $this->callback(
                    fn (array $variables): bool => $variables[SI::EVENTS] === $this->queryResult
                        && $variables[SI::DEMAND] === $this->eventDemand
                        && $variables[SI::MODULE] === SI::ROUTE_EVENT_MODULE
                )
            );
        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function newActionRedirectsToModuleEditRecord()
    {
        $tableName = 'tx_t3events_domain_model_event';
        $pageId = '14';
        $returnUrl = 'bazBar.html';
        $this->inject(
            $this->subject,
            'pageUid',
            $pageId
        );

        $expectedUriBuilderParameters = [
            SI::ROUTE_EDIT_RECORD_MODULE,
            [
                SI::EDIT => [
                    $tableName => [
                        $pageId => 'new'
                    ]
                ],
                SI::RETURN_URL => $returnUrl
            ]
        ];
        $redirectUrl = 'fakeUrl';

        $this->resetSingletonInstances = true;
        GeneralUtility::setSingletonInstance(UriBuilder::class, $this->uriBuilder);

        $expectedUriBuilderCalls = [
            [SI::ROUTE_EVENT_MODULE],
            $expectedUriBuilderParameters
        ];
        $uriBuilderReturns = [$returnUrl, $redirectUrl];
        $uriBuilderIndex = 0;
        $this->uriBuilder->expects($this->exactly(2))
            ->method('buildUriFromRoute')
            ->willReturnCallback(function() use (&$uriBuilderIndex, $expectedUriBuilderCalls, $uriBuilderReturns) {
                $expected = $expectedUriBuilderCalls[$uriBuilderIndex];
                $this->assertSame($expected, array_slice(func_get_args(), 0, count($expected)));
                return $uriBuilderReturns[$uriBuilderIndex++];
            });

        $response = $this->subject->newAction();

        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame($redirectUrl, $response->getHeaderLine('Location'));
    }

    /**
     * @test
     */
    public function initializeNewActionSetsPageUidFromFrameworkConfiguration()
    {
        $pageIdFromFrameWorkConfiguration = 678;

        $configuration = [
            'persistence' => [
                'storagePid' => $pageIdFromFrameWorkConfiguration
            ]
        ];

        $this->configurationManager->expects($this->once())
            ->method('getConfiguration')
            ->with(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK)
            ->will($this->returnValue($configuration));
        $this->subject->initializeNewAction();
        $this->assertAttributeEquals(
            $pageIdFromFrameWorkConfiguration,
            'pageUid',
            $this->subject
        );
    }

    /**
     * @test
     */
    public function initializeNewActionSetPageUidFromModuleSettings()
    {
        $pageIdFromFrameWorkConfiguration = 678;
        $pageIdFromModuleSettings = 888;
        $configuration = [
            // framework setting
            SI::PERSISTENCE => [
                SI::STORAGE_PID => $pageIdFromFrameWorkConfiguration
            ],
            // module settings
            SI::SETTINGS => [
                SI::PERSISTENCE => [
                    SI::STORAGE_PID => $pageIdFromModuleSettings
                ]
            ]
        ];

        $this->configurationManager->expects($this->once())
            ->method('getConfiguration')
            ->with(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK)
            ->will($this->returnValue($configuration));
        $this->subject->initializeNewAction();
        $this->assertAttributeEquals(
            $pageIdFromModuleSettings,
            'pageUid',
            $this->subject
        );
    }

    /**
     * @test
     */
    public function getConfigurationManagerReturnsConfigurationManager()
    {
        $this->assertEquals(
            $this->configurationManager,
            $this->subject->getConfigurationManager()
        );
    }

    /**
     * @test
     */
    public function listActionFindsEventsWithAccessibleStoragePages()
    {
        $this->mockCreateDemandFromSettings();
        $this->subject->expects($this->once())
            ->method('restrictDemandToAccessiblePages');
        $this->subject->_get('eventRepository')->expects($this->once())
            ->method('findDemanded');

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionDoesNotFindEventsWithoutAccessibleStoragePages()
    {
        $this->hasAccessiblePages = false;
        $this->mockCreateDemandFromSettings();
        $this->subject->_get('eventRepository')->expects($this->never())
            ->method('findDemanded');
        $this->subject->method('translate')->willReturnArgument(0);
        $this->subject->expects($this->once())
            ->method('addFlashMessage')
            ->with('message.noPageAccess.text', 'message.noPageAccess.title', ContextualFeedbackSeverity::INFO);

        $this->subject->listAction();
    }
}
