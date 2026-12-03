<?php

namespace DWenzel\T3events\Tests\Unit\Controller\Backend;

use DWenzel\T3events\Controller\Backend\ScheduleController;
use DWenzel\T3events\Domain\Factory\Dto\PerformanceDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Dto\ModuleData;
use DWenzel\T3events\Domain\Model\Dto\PerformanceDemand;
use DWenzel\T3events\Domain\Repository\PerformanceRepository;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use Nimut\TestingFramework\MockObject\AccessibleMockObjectInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Mvc\View\ViewInterface;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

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
class ScheduleControllerTest extends UnitTestCase
{

    /**
     * @var ScheduleController|\PHPUnit_Framework_MockObject_MockObject|AccessibleMockObjectInterface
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
     * @var PerformanceDemandFactory|\PHPUnit_Framework_MockObject_MockObject
     */
    protected $performanceDemandFactory;

    /**
     * @var array
     */
    protected $settings = [];

    /**
     * set up
     */
    /**
     * @var bool
     */
    protected $hasAccessiblePages = true;

    /**
     * @var PerformanceRepository|MockObject
     */
    protected $performanceRepository;

    protected function setUp(): void
    {
        $this->subject = $this->getMockBuilder(ScheduleController::class)
            ->setMethods(
                [
                    'createDemandFromSettings',
                    'emitSignal',
                    'getFilterOptions',
                    'overwriteDemandObject',
                    'restrictDemandToAccessiblePages',
                    'addFlashMessage',
                    'translate',
                ])
            ->disableOriginalConstructor()
            ->getMock();
        $this->subject->method('restrictDemandToAccessiblePages')
            ->willReturnCallback(function (): bool {
                return $this->hasAccessiblePages;
            });
        $this->view = $this->getMockForAbstractClass(
            ViewInterface::class
        );
        $this->moduleData = $this->getMockBuilder(ModuleData::class)->getMock();
        /** @var PerformanceRepository|\PHPUnit_Framework_MockObject_MockObject $mockPerformanceRepository */
        $mockPerformanceRepository = $this->getMockBuilder(PerformanceRepository::class)
            ->disableOriginalConstructor()->getMock();
        $query = $this->createMock(QueryInterface::class);
        $query->method('setLimit')->willReturnSelf();
        $query->method('setOffset')->willReturnSelf();
        $query->method('execute')->willReturn([]);
        $queryResult = $this->createMock(QueryResultInterface::class);
        $queryResult->method('getQuery')->willReturn($query);
        $mockPerformanceRepository->method('findDemanded')->willReturn($queryResult);
        $this->inject(
            $this->subject,
            'view',
            $this->view
        );
        $this->inject(
            $this->subject,
            'moduleData',
            $this->moduleData
        );
        $this->subject->injectPerformanceRepository($mockPerformanceRepository);
        $this->performanceRepository = $mockPerformanceRepository;
        /** @var PerformanceDemandFactory|\PHPUnit_Framework_MockObject_MockObject performanceDemandFactory */
        $this->performanceDemandFactory = $this->getMockBuilder(PerformanceDemandFactory::class)
            ->setMethods(['createFromSettings'])->getMock();
        /** @var PerformanceDemand|\PHPUnit_Framework_MockObject_MockObject $mockDemand */
        $mockDemand = $this->getMockBuilder(PerformanceDemand::class)->getMock();
        $this->performanceDemandFactory->method('createFromSettings')->will($this->returnValue($mockDemand));
        $this->subject->injectPerformanceDemandFactory($this->performanceDemandFactory);
        $this->inject($this->subject, SI::SETTINGS, $this->settings);
        $request = $this->createMock(Request::class);
        $request->method('hasArgument')->willReturn(false);
        $this->inject($this->subject, 'request', $request);
    }

    /**
     * @test
     */
    public function listActionCreatesDemandFromSettings()
    {
        $settings = [
            'filter' => []
        ];

        $this->inject(
            $this->subject,
            SI::SETTINGS,
            $settings
        );

        $this->performanceDemandFactory->expects($this->once())
            ->method('createFromSettings')
            ->with($settings);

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
        $mockDemand = $this->getMockBuilder(PerformanceDemand::class)->getMock();

        $this->performanceDemandFactory->expects($this->once())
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
    public function listActionAssignsVariablesToView()
    {
        // can not match expectedTemplateVariables as soon as method 'emitSignal' is called.
        $this->view->expects($this->once())
            ->method('assignMultiple');
        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionFindsPerformancesWithAccessibleStoragePages()
    {
        $this->subject->expects($this->once())
            ->method('restrictDemandToAccessiblePages');
        $this->performanceRepository->expects($this->once())
            ->method('findDemanded');

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function listActionDoesNotFindPerformancesWithoutAccessibleStoragePages()
    {
        $this->hasAccessiblePages = false;
        $this->performanceRepository->expects($this->never())
            ->method('findDemanded');
        $this->subject->method('translate')->willReturnArgument(0);
        $this->subject->expects($this->once())
            ->method('addFlashMessage')
            ->with('message.noPageAccess.text', 'message.noPageAccess.title', FlashMessage::INFO);

        $this->subject->listAction();
    }
}
