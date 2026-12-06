<?php

namespace DWenzel\T3events\Tests\ViewHelpers\Location;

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

use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Model\EventLocation;
use DWenzel\T3events\Domain\Model\Performance;
use DWenzel\T3events\ViewHelpers\Location\CountViewHelper;
use Nimut\TestingFramework\MockObject\AccessibleMockObjectInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub\ConsecutiveCalls;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Class CountTest
 * @package DWenzel\T3events\Tests\ViewHelpers\Location
 */
class CountViewHelperTest extends UnitTestCase
{
    /**
     * @var CountViewHelper|MockObject|AccessibleMockObjectInterface
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            CountViewHelper::class, ['registerArgument']
        );
    }

    /**
     * data provider for events with different unique location count
     */
    public static function eventDataProvider()
    {
        $dataSets = [];
        $cases = [
            // zero locations
            [
                'uids' => [],
                'uniqueCount' => 0
            ],
            // one location
            [
                'uids' => [1],
                'uniqueCount' => 1
            ],
            // one location
            [
                'uids' => [1, 1],
                'uniqueCount' => 1
            ],
            // three locations
            [
                'uids' => [2, 3, 4],
                'uniqueCount' => 3
            ]
        ];
        foreach ($cases as $case) {
            $locationCount = \count($case['uids']);
            /** @var EventLocation|MockObject $eventLocation */
            $eventLocation = self::createStub(EventLocation::class);
            $eventLocation->method('getUid')->willReturnOnConsecutiveCalls(...$case['uids']);
            $event = self::createStub(Event::class);
            $objectStorage = new ObjectStorage();
            foreach ($case['uids'] as $uid) {
                $performance = self::createStub(Performance::class);
                $performance->method('getEventLocation')->willReturn($eventLocation);
                $objectStorage->attach($performance);
            }
            $event->method('getPerformances')->willReturn($objectStorage);
            $expectedResult = $case['uniqueCount'];
            $dataSets[] = [$event, $expectedResult];
        }

        return $dataSets;
    }

    #[Test]
    public function initializeArgumentsRegistersArgumentEvent()
    {
        $this->subject->expects($this->once())
            ->method('registerArgument')
            ->with('event', Event::class, CountViewHelper::ARGUMENT_EVENT_DESCRIPTION, true);
        $this->subject->initializeArguments();
    }

    #[Test]
    public function renderInitiallyReturnsZero()
    {
        $this->assertSame(
            0,
            $this->subject->render()
        );
    }

    #[DataProvider('eventDataProvider')]
    #[Test]
    public function renderReturnsCorrectLocationCount($event, $expectedResult)
    {
        $this->subject->setArguments(['event' => $event]);
        $this->assertSame(
            $expectedResult,
            $this->subject->render()
        );
    }
}
