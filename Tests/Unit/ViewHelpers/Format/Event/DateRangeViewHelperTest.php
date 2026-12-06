<?php

namespace DWenzel\T3events\Tests\ViewHelpers\Location;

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

use DWenzel\T3events\Domain\Model\Event;
use DWenzel\T3events\Domain\Model\Performance;
use DWenzel\T3events\ViewHelpers\Format\Event\DateRangeViewHelper;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Class DateRangeViewHelperTest
 */
class DateRangeViewHelperTest extends UnitTestCase
{
    /**
     * @var DateRangeViewHelper|\PHPUnit_Framework_MockObject_MockObject|\TYPO3\CMS\Core\Tests\AccessibleObjectInterface
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            DateRangeViewHelper::class, ['initialize']
        );
    }

    /**
     * arguments data provider
     */
    public static function argumentsDataProvider()
    {
        $yesterdaysDate = new \DateTime('yesterday');
        $todaysDate = new \DateTime('today');
        $tomorrowsDate = new \DateTime('tomorrow');

        $performanceYesterday = new Performance();
        $performanceToday = new Performance();
        $performanceTomorrow = new Performance();
        $performanceYesterday->setDate($yesterdaysDate);
        $performanceToday->setDate($todaysDate);
        $performanceTomorrow->setDate($tomorrowsDate);

        $eventWithOnePerformance = new Event();
        $eventWithOnePerformance->addPerformance($performanceYesterday);

        $eventWithTwoPerformances = new Event();
        $eventWithTwoPerformances->addPerformance($performanceYesterday);
        $eventWithTwoPerformances->addPerformance($performanceToday);

        $eventWithThreePerformances = new Event();
        $eventWithThreePerformances->addPerformance($performanceYesterday);
        $eventWithThreePerformances->addPerformance($performanceToday);

        $customGlue = ' till ';
        $customFormat = 'l j F Y';
        return [
            // single performance, default date format and glue
            [
                // arguments
                [
                    'event' => $eventWithOnePerformance
                ],
                // expected
                $yesterdaysDate->format(DateRangeViewHelper::DEFAULT_DATE_FORMAT)
            ],
            // two performances, default date format and custom glue
            [
                // arguments
                [
                    'event' => $eventWithTwoPerformances,
                    'glue' => $customGlue,
                ],
                // expected
                $yesterdaysDate->format(DateRangeViewHelper::DEFAULT_DATE_FORMAT)
                . $customGlue
                . $todaysDate->format(DateRangeViewHelper::DEFAULT_DATE_FORMAT)
            ],
            // three performances, custom date format and custom glue
            [
                // arguments
                [
                    'event' => $eventWithThreePerformances,
                    'format' => $customFormat,
                    'glue' => $customGlue,
                ],
                // expected
                date($customFormat, $yesterdaysDate->getTimestamp())
                . $customGlue
                . date($customFormat, $todaysDate->getTimestamp())
            ],
            // two performances, strftime format (rendered by the TYPO3 DateFormatter)
            [
                // arguments
                [
                    'event' => $eventWithTwoPerformances,
                    'format' => '%d.%m.%Y',
                ],
                // expected
                $yesterdaysDate->format('d.m.Y')
                . DateRangeViewHelper::DEFAULT_GLUE
                . $todaysDate->format('d.m.Y')
            ]
        ];
    }

    #[Test]
    public function initializeArgumentsRegistersArguments()
    {
        $this->subject = $this->getMockBuilder(DateRangeViewHelper::class)
            ->onlyMethods(['registerArgument'])->getMock();

        $expectedRegisterArgs = [
            ['event', Event::class, DateRangeViewHelper::ARGUMENT_EVENT_DESCRIPTION, true, null, null],
            ['format', 'string', DateRangeViewHelper::ARGUMENT_FORMAT_DESCRIPTION, false, 'd.m.Y', null],
            ['startFormat', 'string', DateRangeViewHelper::ARGUMENT_STARTFORMAT_DESCRIPTION, false, 'd.m.Y', null],
            ['endFormat', 'string', DateRangeViewHelper::ARGUMENT_ENDFORMAT_DESCRIPTION, false, 'd.m.Y', null],
            ['glue', 'string', DateRangeViewHelper::ARGUMENT_GLUE_DESCRIPTION, false, ' - ', null]
        ];
        $registerCallIndex = 0;
        $this->subject->expects($this->exactly(5))
            ->method('registerArgument')
            ->willReturnCallback(function() use (&$registerCallIndex, $expectedRegisterArgs) {
                $this->assertSame($expectedRegisterArgs[$registerCallIndex], func_get_args());
                $registerCallIndex++;
                return $this->subject;
            });
        $this->subject->initializeArguments();
    }

    /**
     * @param array $arguments
     * @param $expected
     */
    #[DataProvider('argumentsDataProvider')]
    #[Test]
    public function renderReturnsExpectedString($arguments, $expected)
    {
        $this->subject->setArguments($arguments);
        $this->subject->expects($this->once())->method('initialize');

        $this->assertSame(
            $expected,
            $this->subject->render()
        );
    }
}
