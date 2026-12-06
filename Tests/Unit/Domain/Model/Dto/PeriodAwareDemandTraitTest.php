<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

/***************************************************************
     *  Copyright notice
     *  (c) 2012 Dirk Wenzel <wenzel@webfox01.de>, Agentur Webfox
     *            Michael Kasten <kasten@webfox01.de>, Agentur Webfox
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
use DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait.
 *
 * @version $Id$
 * @copyright Copyright belongs to the respective authors
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @package TYPO3
 * @subpackage Events
 * @author Dirk Wenzel <wenzel@webfox01.de>
 * @author Michael Kasten <kasten@webfox01.de>
 */
#[CoversTrait(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class)]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getPeriod')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setPeriod')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getPeriodType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setPeriodType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getPeriodStart')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setPeriodStart')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setPeriodDuration')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getPeriodDuration')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getStartDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setStartDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'getEndDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait::class, 'setEndDate')]
class PeriodAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandTrait
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = $this->getMockForTrait(
            PeriodAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->fixture);
    }

    #[Test]
    public function getPeriodReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getPeriod());
    }

    #[Test]
    public function setPeriodForStringSetsDefaultEmptyString()
    {
        $this->fixture->setPeriod('');
        $this->assertSame(
            '',
            $this->fixture->getPeriod()
        );
    }

    #[Test]
    public function setPeriodForStringSetsPeriod()
    {
        $this->fixture->setPeriod('foo');
        $this->assertSame(
            'foo',
            $this->fixture->getPeriod()
        );
    }

    #[Test]
    public function getPeriodTypeReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getPeriodType());
    }

    #[Test]
    public function setPeriodTypeForStringSetsPeriodType()
    {
        $type = 'aType';
        $this->fixture->setPeriodType($type);
        $this->assertSame($type, $this->fixture->getPeriodType());
    }

    #[Test]
    public function getPeriodStartReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getPeriodStart());
    }

    #[Test]
    public function setPeriodStartForIntegerSetsPeriodStart()
    {
        $this->fixture->setPeriodStart(-5);
        $this->assertSame(-5, $this->fixture->getPeriodStart());
    }

    #[Test]
    public function setPeriodDurationForIntegerSetsPeriodDuration()
    {
        $this->fixture->setPeriodDuration(-5);
        $this->assertSame(-5, $this->fixture->getPeriodDuration());
    }

    #[Test]
    public function getPeriodDurationReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getPeriodDuration());
    }

    #[Test]
    public function getStartDateReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getStartDate());
    }

    #[Test]
    public function setStartDateForDateTimeSetsStartDate()
    {
        $date = new \DateTime();
        $this->fixture->setStartDate($date);
        $this->assertSame($date, $this->fixture->getStartDate());
    }

    #[Test]
    public function getEndDateReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getEndDate());
    }

    #[Test]
    public function setEndDateForDateTimeSetsEndDate()
    {
        $date = new \DateTime();
        $this->fixture->setEndDate($date);
        $this->assertSame($date, $this->fixture->getEndDate());
    }

    #[Test]
    public function isRespectEndDateInitiallyReturnsFalse()
    {
        $this->assertFalse(
            $this->fixture->isRespectEndDate()
        );
    }

    #[Test]
    public function isRespectEndDateForBooleanCanBeSet()
    {
        $this->fixture->setRespectEndDate(true);
        $this->assertTrue(
            $this->fixture->isRespectEndDate()
        );
    }
}
