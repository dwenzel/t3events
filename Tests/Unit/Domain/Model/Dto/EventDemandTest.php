<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

/***************************************************************
 *  Copyright notice
 *  (c) 2012 Dirk Wenzel <wenzel@webfox01.de>, Agentur Webfox
 *  Michael Kasten <kasten@webfox01.de>, Agentur Webfox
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
use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\EventDemand.
 *
 * @version $Id$
 * @copyright Copyright belongs to the respective authors
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @package TYPO3
 * @subpackage Events
 * @author Dirk Wenzel <wenzel@webfox01.de>
 * @author Michael Kasten <kasten@webfox01.de>
 */
#[CoversClass(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class)]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'getGenre')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'setGenre')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'getVenue')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'setVenue')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'getEventType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'setEventType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'getCategoryConjunction')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\EventDemand::class, 'setCategoryConjunction')]
class EventDemandTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\EventDemand
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = new EventDemand();
    }

    public function tearDown(): void
    {
        unset($this->fixture);
    }

    #[Test]
    public function getGenreReturnsInitialNull()
    {
        $this->assertSame(null, $this->fixture->getGenre());
    }

    #[Test]
    public function setGenreForStringSetsGenre()
    {
        $this->fixture->setGenre('1');
        $this->assertSame('1', $this->fixture->getGenre());
    }

    #[Test]
    public function getVenueReturnsInitialNull()
    {
        $this->assertSame(null, $this->fixture->getVenue());
    }

    #[Test]
    public function setVenueForStringSetsVenue()
    {
        $this->fixture->setVenue('1');
        $this->assertSame('1', $this->fixture->getVenue());
    }

    #[Test]
    public function getEventTypeReturnsInitialNull()
    {
        $this->assertEquals(
            null,
            $this->fixture->getEventType()
        );
    }

    #[Test]
    public function setEventTypeForStringSetsEventType()
    {
        $this->fixture->setEventType('1,2,3');

        $this->assertSame(
            '1,2,3',
            $this->fixture->getEventType()
        );
    }

    #[Test]
    public function getCategoryConjunctionReturnsInitialNull()
    {
        $this->assertEquals(
            null,
            $this->fixture->getCategoryConjunction()
        );
    }

    #[Test]
    public function setCategoryConjunctionForStringSetsCategoryConjunction()
    {
        $this->fixture->setCategoryConjunction('asc');

        $this->assertSame(
            'asc',
            $this->fixture->getCategoryConjunction()
        );
    }

    #[Test]
    public function getStartDateFieldForStringReturnsStartDateFieldConstant()
    {
        $this->assertSame(
            EventDemand::START_DATE_FIELD,
            $this->fixture->getStartDateField()
        );
    }

    #[Test]
    public function getEndDateFieldForStringReturnsEndDateFieldConstant()
    {
        $this->assertSame(
            EventDemand::END_DATE_FIELD,
            $this->fixture->getEndDateField()
        );
    }

    #[Test]
    public function getCategoriesInitiallyReturnsNull()
    {
        $this->assertNull(
            $this->fixture->getCategories()
        );
    }

    #[Test]
    public function categoriesCanBeSet()
    {
        $categories = '1,2,3';
        $this->fixture->setCategories($categories);
        $this->assertSame(
            $categories,
            $this->fixture->getCategories()
        );
    }

    #[Test]
    public function getAudienceFieldReturnsClassConstant()
    {
        $this->assertSame(
            EventDemand::AUDIENCE_FIELD,
            $this->fixture->getAudienceField()
        );
    }

    #[Test]
    public function getStatusFieldReturnsStatusOfPerformances()
    {
        $this->assertSame('performances.status', $this->fixture->getStatusField());
    }
}
