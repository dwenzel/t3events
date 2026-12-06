<?php

namespace DWenzel\T3events\Tests\Unit\Domain\Repository;

/***************************************************************
 *  Copyright notice
 *  (c) 2015 Dirk Wenzel <dirk.wenzel@cps-it.de>
 *  All rights reserved
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Domain\Model\Dto\Search;
use DWenzel\T3events\Domain\Repository\EventRepository;
use Nimut\TestingFramework\MockObject\AccessibleMockObjectInterface;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Extbase\Persistence\Generic\Qom\ConstraintInterface;
use DWenzel\T3events\Utility\SettingsInterface as SI;


/**
 * Test case for class \DWenzel\T3events\Domain\Repository\EventRepository.
 *
 * @copyright Copyright belongs to the respective authors
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @package TYPO3
 * @subpackage Events
 * @author Dirk Wenzel <dirk.wenzel@cps-it.de>
 * @coversDefaultClass \DWenzel\T3events\Domain\Repository\EventRepository
 */
class EventRepositoryTest extends UnitTestCase
{
    use MockQueryTrait;

    /**
     * @var \DWenzel\T3events\Domain\Repository\EventRepository|MockObject|AccessibleMockObjectInterface
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = $this->getAccessibleMock(EventRepository::class,
            [], [], '', false);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandInitiallyReturnsEmptyArray()
    {
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->assertEquals(
            [],
            $this->fixture->createConstraintsFromDemand($query, $demand)
        );
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCallsCreatePeriodConstraints()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createPeriodConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->fixture->expects($this->once())
            ->method('createPeriodConstraints')
            ->with($query, $demand);
        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCallsCreateCategoryConstraints()
    {
        $this->fixture = $this->getAccessibleMock(EventRepository::class,
            ['createCategoryConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->fixture->expects($this->once())
            ->method('createCategoryConstraints')
            ->with($query, $demand);
        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCallsCreateSearchConstraints()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createSearchConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->fixture->expects($this->once())
            ->method('createSearchConstraints')
            ->with($query, $demand);
        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCallsCreateLocationConstraints()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createLocationConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->fixture->expects($this->once())
            ->method('createLocationConstraints')
            ->with($query, $demand);
        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCallsCreateAudienceConstraints()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createAudienceConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->fixture->expects($this->once())
            ->method('createAudienceConstraints')
            ->with($query, $demand);
        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesSearchConstraintsLogicalOr()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createSearchConstraints', 'combineConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $constraints = [];
        $query = $this->getMockQuery();
        $mockSearchConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createSearchConstraints')
            ->with($query, $demand)
            ->willReturn($mockSearchConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockSearchConstraints, 'OR');

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesLocationConstraintsLogicalAnd()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createLocationConstraints', 'combineConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $constraints = [];
        $query = $this->getMockQuery();
        $mockLocationConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createLocationConstraints')
            ->with($query, $demand)
            ->willReturn($mockLocationConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockLocationConstraints, 'AND');

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesAudienceConstraintsLogicalAnd()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createAudienceConstraints', 'combineConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $constraints = [];
        $query = $this->getMockQuery();
        $mockAudienceConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createAudienceConstraints')
            ->with($query, $demand)
            ->willReturn($mockAudienceConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockAudienceConstraints, 'AND');

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesCategoryConstraints()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createCategoryConstraints', 'combineConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $constraints = [];
        $query = $this->getMockQuery();
        $mockCategoryConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createCategoryConstraints')
            ->with($query, $demand)
            ->willReturn($mockCategoryConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockCategoryConstraints, null);

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesPeriodConstraintsLogicalAnd()
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createPeriodConstraints', 'combineConstraints'], [], '', false);
        $demand = $this->getMockEventDemand();
        $constraints = [];
        $query = $this->getMockQuery();
        $mockPeriodConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createPeriodConstraints')
            ->with($query, $demand)
            ->willReturn($mockPeriodConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockPeriodConstraints, 'AND');

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createSearchConstraints
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createSearchConstraintsInitiallyReturnsEmptyArray()
    {
        $demand = $this->getMockEventDemand();
        $query = $this->getMockQuery();

        $this->assertEquals(
            [],
            $this->fixture->createSearchConstraints($query, $demand)
        );
    }

    /**
     * @test
     * @covers ::createSearchConstraints
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createSearchConstraintsReturnsEmptyArrayForEmptySubject()
    {
        $demand = $this->getMockEventDemand(['getSearch']);
        $mockSearch = $this->getMockSearch(['getSubject']);
        $query = $this->getMockQuery();

        $demand->expects($this->once())
            ->method('getSearch')
            ->willReturn($mockSearch);
        $mockSearch->expects($this->once())
            ->method('getSubject')
            ->willReturn('');

        $this->assertEquals(
            [],
            $this->fixture->createSearchConstraints($query, $demand)
        );
    }

    /**
     * @test
     * @covers ::createSearchConstraints
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createSearchConstraintsThrowsExceptionForMissingSearchFields()
    {
        $this->expectException(\UnexpectedValueException::class);
        $demand = $this->getMockEventDemand(['getSearch']);
        $mockSearch = $this->getMockSearch(['getSubject', 'getFields']);
        $query = $this->getMockQuery();

        $demand->expects($this->once())
            ->method('getSearch')
            ->willReturn($mockSearch);
        $mockSearch->expects($this->once())
            ->method('getSubject')
            ->willReturn('foo');
        $mockSearch->expects($this->once())
            ->method('getFields')
            ->willReturn('');

        $this->fixture->createSearchConstraints($query, $demand);
    }

    /**
     * @test
     * @covers ::createSearchConstraints
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createSearchConstraintsCreatesConstraints()
    {
        $demand = $this->getMockEventDemand(['getSearch']);
        $mockSearch = $this->getMockSearch(['getSubject', 'getFields']);
        $subject = 'foo';
        $searchFields = 'bar,baz';

        $query = $this->getMockQuery(['like']);

        $demand->expects($this->once())
            ->method('getSearch')
            ->willReturn($mockSearch);
        $mockSearch->expects($this->once())
            ->method('getSubject')
            ->willReturn($subject);
        $mockSearch->expects($this->once())
            ->method('getFields')
            ->willReturn($searchFields);
        $expectedLikeArgs = [['bar', '%' . $subject . '%'], ['baz', '%' . $subject . '%']];
        $likeCallIndex = 0;
        $query->expects($this->exactly(2))
            ->method('like')
            ->willReturnCallback(function() use (&$likeCallIndex, $expectedLikeArgs, $query) {
                $this->assertSame($expectedLikeArgs[$likeCallIndex], func_get_args());
                $likeCallIndex++;
                return $query;
            });

        $expectedResult = [$query, $query];
        $this->assertEquals(
            $expectedResult,
            $this->fixture->createSearchConstraints($query, $demand)
        );
    }

    /**
     * @test
     */
    public function createCategoryConstraintsInitiallyReturnsEmptyArray()
    {
        $query = $this->getMockQuery();
        $demand = $this->getMockEventDemand();
        $this->assertSame(
            [],
            $this->fixture->createConstraintsFromDemand($query, $demand)
        );
    }

    /**
     * @test
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createCategoryConstraintsCreatesGenreConstraints()
    {
        $genreList = '1,2';
        $query = $this->getMockQuery(['contains']);
        $demand = $this->getMockEventDemand();
        $mockConstraint = 'fooConstraint';

        $demand->expects($this->any())
            ->method('getGenre')
            ->willReturn($genreList);
        $expectedGenreArgs = [[SI::LEGACY_KEY_GENRE, 1], [SI::LEGACY_KEY_GENRE, 2]];
        $genreCallIndex = 0;
        $query->expects($this->exactly(2))
            ->method('contains')
            ->willReturnCallback(function() use (&$genreCallIndex, $expectedGenreArgs, $mockConstraint) {
                $this->assertSame($expectedGenreArgs[$genreCallIndex], func_get_args());
                $genreCallIndex++;
                return $mockConstraint;
            });
        $this->assertSame(
            [$mockConstraint, $mockConstraint],
            $this->fixture->createCategoryConstraints($query, $demand)
        );
    }

    /**
     * @test
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createCategoryConstraintsCreatesVenueConstraints()
    {
        $venueList = '1,2';
        $query = $this->getMockQuery(['contains']);
        $demand = $this->getMockEventDemand();
        $mockConstraint = 'fooConstraint';

        $demand->expects($this->any())
            ->method('getVenue')
            ->willReturn($venueList);
        $expectedVenueArgs = [['venue', 1], ['venue', 2]];
        $venueCallIndex = 0;
        $query->expects($this->exactly(2))
            ->method('contains')
            ->willReturnCallback(function() use (&$venueCallIndex, $expectedVenueArgs, $mockConstraint) {
                $this->assertSame($expectedVenueArgs[$venueCallIndex], func_get_args());
                $venueCallIndex++;
                return $mockConstraint;
            });
        $this->assertSame(
            [$mockConstraint, $mockConstraint],
            $this->fixture->createCategoryConstraints($query, $demand)
        );
    }

    /**
     * @test
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createCategoryConstraintsCreatesEventTypeConstraints()
    {
        $eventTypeList = '1,2';
        $query = $this->getMockQuery(['equals']);
        $demand = $this->getMockEventDemand();
        $mockConstraint = 'fooConstraint';

        $demand->expects($this->any())
            ->method('getEventType')
            ->willReturn($eventTypeList);
        $expectedEventTypeArgs = [['eventType.uid', 1, true], ['eventType.uid', 2, true]];
        $eventTypeCallIndex = 0;
        $query->expects($this->exactly(2))
            ->method('equals')
            ->willReturnCallback(function() use (&$eventTypeCallIndex, $expectedEventTypeArgs, $mockConstraint) {
                $this->assertSame($expectedEventTypeArgs[$eventTypeCallIndex], func_get_args());
                $eventTypeCallIndex++;
                return $mockConstraint;
            });
        $this->assertSame(
            [$mockConstraint, $mockConstraint],
            $this->fixture->createCategoryConstraints($query, $demand)
        );
    }

    /**
     * @test
     * @throws \TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException
     */
    public function createCategoryConstraintsCreatesCategoryConstraints()
    {
        $categoryList = '1,2';
        $query = $this->getMockQuery(['contains']);
        $demand = $this->getMockEventDemand();
        $mockConstraint = 'fooConstraint';

        $demand->expects($this->any())
            ->method('getCategories')
            ->willReturn($categoryList);
        $expectedCategoryArgs = [['categories', 1], ['categories', 2]];
        $categoryCallIndex = 0;
        $query->expects($this->exactly(2))
            ->method('contains')
            ->willReturnCallback(function() use (&$categoryCallIndex, $expectedCategoryArgs, $mockConstraint) {
                $this->assertSame($expectedCategoryArgs[$categoryCallIndex], func_get_args());
                $categoryCallIndex++;
                return $mockConstraint;
            });
        $this->assertSame(
            [$mockConstraint, $mockConstraint],
            $this->fixture->createCategoryConstraints($query, $demand)
        );
    }

    /**
     * excludeSelectedStatuses, expected conjunction
     */
    public static function statusConjunctionDataProvider(): array
    {
        return [
            'selected statuses' => [false, 'OR'],
            'excluded statuses' => [true, 'NOTOR'],
        ];
    }

    /**
     * @test
     * @dataProvider statusConjunctionDataProvider
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCombinesStatusConstraints(bool $exclude, string $expectedConjunction)
    {
        $this->fixture = $this->getAccessibleMock(
            EventRepository::class,
            ['createStatusConstraints', 'combineConstraints'], [], '', false);
        $demand = new EventDemand();
        $demand->setStatuses('1,2');
        $demand->setExcludeSelectedStatuses($exclude);
        $constraints = [];
        $query = $this->getMockQuery();
        $mockStatusConstraints = ['foo'];

        $this->fixture->expects($this->once())
            ->method('createStatusConstraints')
            ->with($query, $demand)
            ->willReturn($mockStatusConstraints);
        $this->fixture->expects($this->once())
            ->method('combineConstraints')
            ->with($query, $constraints, $mockStatusConstraints, $expectedConjunction);

        $this->fixture->createConstraintsFromDemand($query, $demand);
    }

    /**
     * @test
     * @covers ::createConstraintsFromDemand
     */
    public function createConstraintsFromDemandCreatesStatusConstraintOnPerformances()
    {
        $demand = new EventDemand();
        $demand->setStatuses('1,2');
        $query = $this->getMockQuery(['in']);
        $mockConstraint = $this->createStub(ConstraintInterface::class);
        $query->expects($this->once())
            ->method('in')
            ->with('performances.status', [1, 2])
            ->willReturn($mockConstraint);

        $this->assertNotEmpty($this->fixture->createConstraintsFromDemand($query, $demand));
    }

    /**
     * @param array $methods
     * @return EventDemand|MockObject
     */
    protected function getMockEventDemand(array $methods = [])
    {
        $builder = $this->getMockBuilder(EventDemand::class);
        if (!empty($methods)) {
            $builder->onlyMethods($methods);
        }
        return $builder->getMock();
    }

    /**
     * @param array $methods Methods to mock
     * @return Search|MockObject
     */
    protected function getMockSearch(array $methods = [])
    {
        $builder = $this->getMockBuilder(Search::class);
        if (!empty($methods)) {
            $builder->onlyMethods($methods);
        }
        return $builder->getMock();
    }
}
