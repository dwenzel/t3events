<?php

namespace DWenzel\T3events\Tests\Controller;

use DWenzel\T3events\Controller\FlashMessageTrait;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use TYPO3\CMS\Core\Messaging\AbstractMessage;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Messaging\FlashMessageQueue;
use TYPO3\CMS\Core\Messaging\FlashMessageService;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Service\ExtensionService;
use PHPUnit\Framework\Attributes\Test;

/***************************************************************
 *  Copyright notice
 *  (c) 2016 Dirk Wenzel <dirk.wenzel@cps-it.de>
 *  All rights reserved
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
class FlashMessageTraitTest extends UnitTestCase
{
    /**
     * @var FlashMessageTrait
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            FlashMessageTrait::class
        );
    }

    /**
     * @return ConfigurationManagerInterface|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function mockConfigurationManager()
    {
        $mockConfigurationManager = $this->getMockForAbstractClass(
            ConfigurationManagerInterface::class
        );
        $this->inject(
            $this->subject,
            'configurationManager',
            $mockConfigurationManager
        );

        return $mockConfigurationManager;
    }

    /**
     * @return FlashMessageService|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function mockFlashMessageService()
    {
        $mockFlashMessageService = $this->getMockBuilder(FlashMessageService::class)
            ->onlyMethods(['getMessageQueueByIdentifier'])->getMock();
        $this->inject(
            $this->subject,
            'flashMessageService',
            $mockFlashMessageService
        );

        return $mockFlashMessageService;
    }

    /**
     * @return Request|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function mockRequest()
    {
        $mockRequest = $this->getMockBuilder(Request::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getControllerExtensionName', 'getPluginName'])->getMock();
        $this->inject(
            $this->subject,
            'request',
            $mockRequest
        );

        return $mockRequest;
    }

    /**
     * @return ExtensionService|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function mockExtensionService()
    {
        $mockExtensionService = $this->getMockBuilder(ExtensionService::class)
            ->onlyMethods(['getPluginNamespace'])->getMock();
        $this->inject(
            $this->subject,
            'extensionService',
            $mockExtensionService
        );

        return $mockExtensionService;
    }

    #[Test]
    public function getFlashMessageQueueInstantiatesQueue()
    {
        $namespace = 'fooNamespace';
        $extensionName = 'barExtension';
        $pluginName = 'bazPlugin';
        $this->subject = $this->getMockBuilder(FlashMessageTrait::class)
            ->disableOriginalConstructor()
            ->getMockForTrait();

        $mockExtensionService = $this->mockExtensionService();
        $mockRequest = $this->mockRequest();

        $mockExtensionService->expects($this->once())
            ->method('getPluginNamespace')
            ->with($extensionName, $pluginName)
            ->willReturn($namespace);
        $mockRequest->expects($this->once())
            ->method('getControllerExtensionName')
            ->willReturn($extensionName);
        $mockRequest->expects($this->once())
            ->method('getPluginName')
            ->willReturn($pluginName);

        $mockFlashMessageQueue = $this->getMockFlashMessageQueue();
        $mockFlashMessageService = $this->mockFlashMessageService();
        $mockFlashMessageService->expects($this->once())
            ->method('getMessageQueueByIdentifier')
            ->with('extbase.flashmessages.' . $namespace)
            ->willReturn($mockFlashMessageQueue);

        $this->assertSame(
            $mockFlashMessageQueue,
            $this->subject->getFlashMessageQueue()
        );
    }

    #[Test]
    public function addFlashMessageEnqueuesMessage()
    {
        $messageBody = 'foo';
        $messageTitle = 'bar';
        $severity = ContextualFeedbackSeverity::ERROR;
        $storeInSession = false;
        $expectedMessage = GeneralUtility::makeInstance(
            FlashMessage::class, $messageBody, $messageTitle, $severity, $storeInSession
        );

        $mockMessageQueue = $this->getMockFlashMessageQueue(['enqueue']);
        $this->inject(
            $this->subject,
            'flashMessageQueue',
            $mockMessageQueue
        );

        $mockMessageQueue->expects($this->once())
            ->method('enqueue')
            ->with($this->equalTo($expectedMessage));
        $this->subject->addFlashMessage(
            $messageBody, $messageTitle, $severity, $storeInSession
        );
    }

    /**
     * @param array $methods Methods to mock
     * @return FlashMessageQueue|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function getMockFlashMessageQueue(array $methods = [])
    {
        return $this->getMockBuilder(FlashMessageQueue::class)
            ->disableOriginalConstructor()
            ->onlyMethods($methods)
            ->getMock();
    }
}
