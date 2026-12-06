<?php

namespace DWenzel\T3events\Tests\Controller;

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

use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use DWenzel\T3events\Controller\EventController;
use DWenzel\T3events\Domain\Factory\Dto\EventDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Repository\EventRepository;
use DWenzel\T3events\Session\SessionInterface;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use DWenzel\T3events\Utility\SettingsUtility;
use Nimut\TestingFramework\MockObject\AccessibleMockObjectInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\Persistence\Generic\Query;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Test case for class \DWenzel\T3events\Controller\EventController.
 *
 * @coversDefaultClass \DWenzel\T3events\Controller\EventController
 */
class EventControllerTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Controller\EventController|\PHPUnit_Framework_MockObject_MockObject|AccessibleMockObjectInterface
     */
    protected $subject;

    /**
     * @var array
     */
    protected $settings = [];

    /**
     * @var ViewInterface|\PHPUnit_Framework_MockObject_MockObject
     */
    protected $view;

    /**
     * @var EventDemandFactory|\PHPUnit_Framework_MockObject_MockObject
     */
    protected $eventDemandFactory;

    /**
     * @var EventRepository|\PHPUnit_Framework_MockObject_MockObject
     */
    protected $eventRepository;


    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            EventController::class,
            ['overwriteDemandObject', 'emitSignal', 'addFlashMessage', 'translate', 'htmlResponse', 'addPageCacheTags'], [], '', false
        );
        $this->eventDemandFactory = $this->getMockBuilder(EventDemandFactory::class)
            ->onlyMethods(['createFromSettings'])
            ->getMock();
        $mockDemand = $this->getMockEventDemand();
        $this->eventDemandFactory->method('createFromSettings')->willReturn($mockDemand);
        $this->subject->_set("eventDemandFactory", $this->eventDemandFactory);
        $mockResult = $this->getMockBuilder(QueryResultInterface::class)->getMock();
        $this->eventRepository = $this->getMockBuilder(EventRepository::class)
            ->onlyMethods(['findDemanded'])
            ->disableOriginalConstructor()
            ->getMock();
        $this->eventRepository->method('findDemanded')->willReturn($mockResult);
        $this->subject->_set("eventRepository", $this->eventRepository);
        /** @var SessionInterface|\PHPUnit_Framework_MockObject_MockObject $mockSession */
        $mockSession = $this->getMockBuilder(SessionInterface::class)
            ->onlyMethods(['has', 'get', 'clean', 'set', 'setNamespace'])
            ->getMock();
        $this->view = $this->getMockBuilder(ViewInterface::class)
            ->getMockForAbstractClass();
        $mockRequest = $this->getMockBuilder(Request::class)->disableOriginalConstructor()->getMock();
        $this->subject->_set('view', $this->view);
        $this->subject->_set('session', $mockSession);
        $this->subject->_set('request', $mockRequest);

        /** @var ConfigurationManagerInterface|\PHPUnit_Framework_MockObject_MockObject $mockConfigurationManager */
        $mockConfigurationManager = $this->getMockBuilder(ConfigurationManagerInterface::class)
            ->getMockForAbstractClass();
        $this->subject->injectConfigurationManager($mockConfigurationManager);
        $this->subject->_set(SI::SETTINGS, $this->settings);
    }

    /**
     * @return EventDemand|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function getMockEventDemand(array $methods = [])
    {
        return $this->getMockBuilder(EventDemand::class)
            ->onlyMethods($methods)
            ->getMock();
    }

    /**
     * mocks getting an EventDemandObject from ObjectManager
     * @return \PHPUnit_Framework_MockObject_MockObject|EventDemand
     */
    public function mockGetEventDemandFromFactory()
    {
        $this->eventDemandFactory = $this->getMockBuilder(EventDemandFactory::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['createFromSettings'])->getMock();
        $mockEventDemand = $this->getMockEventDemand();
        $this->eventDemandFactory->expects($this->once())
            ->method('createFromSettings')
            ->willReturn($mockEventDemand);
        $this->subject->_set("eventDemandFactory", $this->eventDemandFactory);
        return $mockEventDemand;
    }

    /**
     * @test
     */
    public function initializeActionSetsOverwriteDemandInSession()
    {
        $this->subject->_set(SI::SETTINGS, []);
        $this->mockSettingsUtility();
        $overwriteDemand = ['foo'];
        $mockSession = $this->subject->_get('session');
        $mockRequest = $this->subject->_get('request');
        $mockRequest->expects($this->exactly(2))
            ->method('hasArgument')
            ->willReturnCallback(fn(string $name) => $name === SI::OVERWRITE_DEMAND);
        $mockRequest->expects($this->once())
            ->method('getArgument')
            ->willReturn($overwriteDemand);

        $mockSession->expects($this->once())
            ->method('set')
            ->with('tx_t3events_overwriteDemand', serialize($overwriteDemand));

        $this->subject->initializeAction();
    }

    /**
     * mocks the SettingsUtility
     */
    protected function mockSettingsUtility()
    {
        /** @var SettingsUtility|\PHPUnit_Framework_MockObject_MockObject $mockSettingsUtility */
        $mockSettingsUtility = $this->getMockBuilder(SettingsUtility::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getControllerKey'])->getMock();
        $this->subject->_set('settingsUtility', $mockSettingsUtility);
        $mockSettingsUtility->expects($this->any())
            ->method('getControllerKey')
            ->willReturn('performance');
    }

    /**
     * @test
     */
    public function showActionAssignsVariablesToView()
    {
        $mockEvent = $this->getMockEvent();

        $this->view->expects($this->once())
            ->method('assignMultiple');
        $this->subject->showAction($mockEvent);
    }

    /**
     * @return mixed
     */
    protected function getMockEvent()
    {
        return $this->getMockBuilder(Event::class)->getMock();
    }

    /**
     * @test
     */
    public function showActionEmitsSignal()
    {
        $mockEvent = $this->getMockEvent();

        $this->subject->expects($this->once())
            ->method('emitSignal')
            ->with(
                EventController::class,
                EventController::EVENT_SHOW_ACTION
            );
        $this->subject->showAction($mockEvent);
    }

    /**
     * @test
     */
    public function listActionGetsEventDemandFromFactory()
    {
        $mockDemand = $this->getMockEventDemand();
        $this->eventDemandFactory->expects($this->once())
            ->method('createFromSettings')
            ->with($this->settings)
            ->willReturn($mockDemand);

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionOverwritesDemandObject()
    {
        $mockDemand = $this->getMockEventDemand();
        $this->eventDemandFactory->method('createFromSettings')
            ->willReturn($mockDemand);
        $this->subject->expects($this->once())
            ->method('overwriteDemandObject')
            ->with($mockDemand);

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionGetsEventsFromRepository()
    {
        $this->eventRepository->expects($this->once())
            ->method('findDemanded')
            ->with($this->isInstanceOf(EventDemand::class));

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionAddsFlashMessageForEmptyResult()
    {
        $title = 'foo';
        $message = 'bar';
        $expectedTranslateArgs = [
            ['tx_t3events.noEventsForSelectionMessage', 't3events', null],
            ['tx_t3events.noEventsForSelectionTitle', 't3events', null]
        ];
        $translateReturns = [$message, $title];
        $translateCallIndex = 0;
        $this->subject->expects($this->exactly(2))
            ->method('translate')
            ->willReturnCallback(function() use (&$translateCallIndex, $expectedTranslateArgs, $translateReturns) {
                $this->assertSame($expectedTranslateArgs[$translateCallIndex], func_get_args());
                return $translateReturns[$translateCallIndex++];
            });
        $this->subject->expects($this->once())
            ->method('addFlashMessage')
            ->with($message, $title, ContextualFeedbackSeverity::WARNING);

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionEmitsSignal()
    {
        $this->subject->expects($this->once())
            ->method('emitSignal')
            ->with(EventController::class, EventController::EVENT_LIST_ACTION);
        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionAssignsVariablesToView()
    {
        $this->view->expects($this->once())
            ->method('assignMultiple');

        $this->subject->listAction();
    }

    /**
     * maxItems, expected calls of unsetLimit
     */
    public static function paginatedListLimitDataProvider(): array
    {
        return [
            'without maximum' => ['', 1],
            'with maximum' => ['20', 0],
        ];
    }

    /**
     * @test
     * @dataProvider paginatedListLimitDataProvider
     */
    public function listActionLimitsPaginatedListOnlyByMaximum(string $maxItems, int $expectedUnsetLimitCalls)
    {
        $this->subject->_set(SI::SETTINGS, [
            'maxItems' => $maxItems,
            'event' => ['list' => ['paginate' => '1', 'itemsPerPage' => '5']],
        ]);
        // query of the pages of the paginator
        $pageQuery = $this->getMockBuilder(QueryInterface::class)->getMockForAbstractClass();
        $pageQuery->method('setLimit')->willReturnSelf();
        $pageQuery->method('setOffset')->willReturnSelf();
        $pageQuery->method('execute')->willReturn($this->getMockBuilder(QueryResultInterface::class)->getMock());
        $unlimitedResult = $this->getMockBuilder(QueryResultInterface::class)->getMock();
        $unlimitedResult->method('getQuery')->willReturn($pageQuery);
        $query = $this->getMockBuilder(Query::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getLimit', 'unsetLimit', 'execute'])
            ->getMock();
        $query->method('getLimit')->willReturn(100);
        $query->expects($this->exactly($expectedUnsetLimitCalls))->method('unsetLimit');
        $query->method('execute')->willReturn($unlimitedResult);
        $limitedResult = $this->getMockBuilder(QueryResultInterface::class)->getMock();
        $limitedResult->method('getQuery')->willReturn($query);
        $limitedResult->method('toArray')->willReturn([]);
        $this->eventRepository = $this->getMockBuilder(EventRepository::class)
            ->onlyMethods(['findDemanded'])
            ->disableOriginalConstructor()
            ->getMock();
        $this->eventRepository->method('findDemanded')->willReturn($limitedResult);
        $this->subject->_set('eventRepository', $this->eventRepository);
        $expectedEvents = $expectedUnsetLimitCalls > 0 ? $unlimitedResult : $limitedResult;

        $this->view->expects($this->once())
            ->method('assignMultiple')
            ->with($this->callback(fn(array $variables) => $variables['events'] === $expectedEvents
                // with a maximum the limited result is paginated, the query paginator would replace its limit
                && $variables['paginator'] instanceof ($expectedUnsetLimitCalls > 0 ? QueryResultPaginator::class : ArrayPaginator::class)));

        $this->subject->listAction();
    }
}
