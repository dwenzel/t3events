<?php

namespace DWenzel\T3events\Tests\Unit\Domain\Factory\Dto;

use DWenzel\T3events\Domain\Factory\Dto\EventDemandFactory;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/***************************************************************
 *
 *  Copyright notice
 *
 *  (c) 2016 Dirk Wenzel <dirk.wenzel@cps-it.de>
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
class EventDemandFactoryTest extends UnitTestCase
{
    /**
     * @var EventDemandFactory
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            EventDemandFactory::class, [], [], '', false
        );
    }

    #[Test]
    public function createFromSettingsReturnsEventDemand()
    {
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);

        $this->assertSame(
            $mockDemand,
            $this->subject->createFromSettings([])
        );
    }

    /**
     * @return array
     */
    public static function settablePropertiesDataProvider()
    {
        /** propertyName, $settingsValue, $expectedValue */
        return [
            [SI::LEGACY_KEY_GENRE, '1,2', '1,2'],
            ['venue', '3,4', '3,4'],
            ['eventType', '5,6', '5,6'],
            ['categories', '7,8', '7,8'],
            ['categoryConjunction', 'and', 'and'],
            ['limit', '50', 50],
            ['offset', '10', 10],
            ['uidList', '7,8,9', '7,8,9'],
            ['storagePages', '7,8,9', '7,8,9'],
            ['order', 'foo|bar,baz|asc', 'foo|bar,baz|asc'],
            // FlexForm option "manual sorting"
            ['order', 'sorting|asc', 'sorting|asc'],
            // FlexForm option "Title" (shared with the performance list)
            ['order', 'event.headline|asc', 'headline|asc'],
            ['order', 'performances.date|asc, event.headline|desc', 'performances.date|asc,headline|desc'],
            ['statuses', '1,2', '1,2'],
            ['excludeSelectedStatuses', true, true],
        ];
    }

    /**
     * @param string $propertyName
     * @param string|int $settingsValue
     * @param mixed $expectedValue
     */
    #[DataProvider('settablePropertiesDataProvider')]
    #[Test]
    public function createFromSettingsSetsSettableProperties($propertyName, $settingsValue, $expectedValue)
    {
        $settings = [
            $propertyName => $settingsValue
        ];
        /** @var EventDemand|\PHPUnit_Framework_MockObject_MockObject $mockDemand */
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);
        $this->assertAttributeSame(
            $expectedValue,
            $propertyName,
            $createdDemand
        );
    }

    /**
     * @return array
     */
    public static function mappedPropertiesDataProvider()
    {
        /** settingsKey, propertyName, $settingsValue, $expectedValue */
        return [
            [SI::GENRES, SI::LEGACY_KEY_GENRE, '1,2', '1,2'],
            [SI::VENUES, 'venue', '3,4', '3,4'],
            ['eventType', 'eventType', '5,6', '5,6'],
            ['maxItems', 'limit', '50', 50],
        ];
    }

    /**
     * @param string $settingsKey
     * @param string $propertyName
     * @param string|int $settingsValue
     * @param mixed $expectedValue
     */
    #[DataProvider('mappedPropertiesDataProvider')]
    #[Test]
    public function createFromSettingsSetsMappedProperties($settingsKey, $propertyName, $settingsValue, $expectedValue)
    {
        $settings = [
            $settingsKey => $settingsValue
        ];
        /** @var EventDemand|\PHPUnit_Framework_MockObject_MockObject $mockDemand */
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);
        $this->assertAttributeSame(
            $expectedValue,
            $propertyName,
            $createdDemand
        );
    }

    /**
     * @return array
     */
    public static function skippedPropertiesDataProvider()
    {
        return [
            ['foo'],
            ['periodType', 'bar'],
            ['periodStart', 'bar'],
            ['periodDuration', 'bar'],
            ['search', 'bar']
        ];
    }

    /**
     * @param $propertyName
     * @param $propertyValue
     */
    #[DataProvider('skippedPropertiesDataProvider')]
    #[Test]
    public function createFromSettingsDoesNotSetSkippedValues($propertyName, $propertyValue = null)
    {
        $settings = [
            $propertyName => $propertyValue
        ];
        /** @var EventDemand|\PHPUnit_Framework_MockObject_MockObject $mockDemand */
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);

        $this->assertEquals(
            $createdDemand,
            $mockDemand
        );
    }

    #[Test]
    public function createFromSettingsSetsPeriodTypeForSpecificPeriod()
    {
        $periodType = 'foo';
        $settings = [
            'period' => SI::SPECIFIC,
            'periodType' => $periodType
        ];
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);

        $this->assertAttributeSame(
            $periodType,
            'periodType',
            $createdDemand
        );
    }

    #[Test]
    public function createFromSettingsSetsPeriodStartAndDurationIfPeriodTypeIsNotByDate()
    {
        $periodType = 'fooPeriodType-notByDate';
        $periodStart = '30';
        $periodDuration = '20';
        $settings = [
            'periodType' => $periodType,
            'periodStart' => $periodStart,
            'periodDuration' => $periodDuration
        ];
        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);

        $this->assertAttributeSame(
            (int)$periodStart,
            'periodStart',
            $createdDemand
        );

        $this->assertAttributeSame(
            (int)$periodDuration,
            'periodDuration',
            $createdDemand
        );
    }

    #[Test]
    public function createFromSettingsSetsStartDateForPeriodTypeByDate()
    {
        $periodType = 'byDate';
        $startDate = '2012-10-10';
        $settings = [
            'periodType' => $periodType,
            'periodStartDate' => $startDate
        ];

        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);

        $timeZone = new \DateTimeZone(date_default_timezone_get());
        $expectedStartDate = new \DateTime($startDate, $timeZone);

        $this->assertAttributeEquals(
            $expectedStartDate,
            SI::START_DATE,
            $createdDemand
        );
    }

    #[Test]
    public function createFromSettingsSetsEndDateForPeriodTypeByDate()
    {
        $periodType = 'byDate';
        $endDate = '2012-10-10';
        $settings = [
            'periodType' => $periodType,
            'periodEndDate' => $endDate
        ];

        $mockDemand = $this->getMockEventDemand();
        GeneralUtility::addInstance(EventDemand::class, $mockDemand);
        $createdDemand = $this->subject->createFromSettings($settings);

        $timeZone = new \DateTimeZone(date_default_timezone_get());
        $expectedStartDate = new \DateTime($endDate, $timeZone);

        $this->assertAttributeEquals(
            $expectedStartDate,
            SI::END_DATE,
            $createdDemand
        );
    }

    /**
     * @return EventDemand|\PHPUnit_Framework_MockObject_MockObject
     */
    protected function getMockEventDemand()
    {
        // Use onlyMethods([]) so all methods call through to the real implementation,
        // allowing property setters to store values for assertion.
        return $this->getMockBuilder(EventDemand::class)
            ->onlyMethods([])
            ->getMock();
    }
}
