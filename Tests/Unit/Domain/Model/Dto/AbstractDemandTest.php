<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;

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
/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\AbstractDemand.
 *
 * @version $Id$
 * @copyright Copyright belongs to the respective authors
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @package TYPO3
 * @subpackage Events
 * @author Dirk Wenzel <wenzel@webfox01.de>
 * @author Michael Kasten <kasten@webfox01.de>
 */
#[CoversClass(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class)]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getLimit')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setLimit')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getOffset')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setOffset')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getSortDirection')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setSortDirection')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getSortBy')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setSortBy')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getStoragePages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setStoragePages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getUidList')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setUidList')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getCategoryConjunction')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setCategoryConjunction')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getConstraintsConjunction')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setConstraintsConjunction')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'getOrder')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Dto\AbstractDemand::class, 'setOrder')]
class AbstractDemandTest extends \Nimut\TestingFramework\TestCase\UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\AbstractDemand
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = new \DWenzel\T3events\Domain\Model\Dto\AbstractDemand();
    }

    public function tearDown(): void
    {
        unset($this->fixture);
    }

    #[Test]
    public function getLimitReturnsInitialValueForInteger()
    {
        $this->assertSame(1000, $this->fixture->getLimit());
    }

    #[Test]
    public function setLimitForIntegerSetsLimit()
    {
        $this->fixture->setLimit(3);
        $this->assertSame(3, $this->fixture->getLimit());
    }

    #[Test]
    public function setLimitCastsStringToInteger()
    {
        $this->fixture->setLimit('2');
        $this->assertInternalType(
            'int',
            $this->fixture->getLimit()
        );
    }

    #[Test]
    public function setLimitValidatesLimitGreaterThanZero()
    {
        $this->fixture->setLimit(-1);
        $this->assertSame(
            1000,
            $this->fixture->getLimit()
        );
    }

    #[Test]
    public function getOffsetReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getOffset());
    }

    #[Test]
    public function setOffsetSetsDefaultValueZeroForInteger()
    {
        $this->fixture->setOffset();
        $this->assertSame(
            0,
            $this->fixture->getOffset());
    }

    #[Test]
    public function setOffsetSetsOffsetForInteger()
    {
        $this->fixture->setOffset(99);
        $this->assertSame(
            99,
            $this->fixture->getOffset());
    }

    #[Test]
    public function getSortDirectionReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getSortDirection());
    }

    #[Test]
    public function setSortDirectionForStringSetsSort()
    {
        $this->fixture->setSortDirection('baz');
        $this->assertSame(
            'baz',
            $this->fixture->getSortDirection()
        );
    }

    #[Test]
    public function getSortByReturnsInitiallyNull()
    {
        $this->assertNull($this->fixture->getSortBy());
    }

    #[Test]
    public function setSortByForStringSetsSortBy()
    {
        $this->fixture->setSortBy('my.sort.string.with.dots');
        $this->assertSame(
            'my.sort.string.with.dots',
            $this->fixture->getSortBy()
        );
    }

    #[Test]
    public function getStoragePagesReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getStoragePages());
    }

    #[Test]
    public function setStoragePagesForStringSetsStoragePages()
    {
        $this->fixture->setStoragePages('15,78,39');
        $this->assertSame('15,78,39', $this->fixture->getStoragePages());
    }

    #[Test]
    public function getUidListReturnsInitialNull()
    {
        $this->assertNull($this->fixture->getUidList());
    }

    #[Test]
    public function setUidListForStringSetsUidList()
    {
        $this->fixture->setUidList('1,3,5');
        $this->assertSame('1,3,5', $this->fixture->getUidList());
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
    public function getConstraintsConjunctionReturnsInitialNull()
    {
        $this->assertEquals(
            null,
            $this->fixture->getConstraintsConjunction()
        );
    }

    #[Test]
    public function setConstraintsConjunctionForStringSetsConstraintsConjunction()
    {
        $conjunction = 'foo';
        $this->fixture->setConstraintsConjunction($conjunction);

        $this->assertSame(
            $conjunction,
            $this->fixture->getConstraintsConjunction()
        );
    }

    #[Test]
    public function getOrderReturnsInitialNull()
    {
        $this->assertEquals(
            null,
            $this->fixture->getOrder()
        );
    }

    #[Test]
    public function setOrderForStringSetsCategoryConjunction()
    {
        $order = 'fieldA|asc,fieldB|desc';
        $this->fixture->setOrder($order);

        $this->assertSame(
            $order,
            $this->fixture->getOrder()
        );
    }
}
