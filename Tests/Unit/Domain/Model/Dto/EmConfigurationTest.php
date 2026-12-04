<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\EmConfiguration;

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
class EmConfigurationTest extends UnitTestCase
{
    /**
     * @var EmConfiguration
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            EmConfiguration::class, [], [], '', false
        );
    }

    /**
     * @test
     */
    public function constructorSetsExistingProperty()
    {
        $configuration = [
            'respectPerformanceStoragePage' => true
        ];

        $this->subject = new EmConfiguration($configuration);

        $this->assertTrue(
            $this->subject->isRespectPerformanceStoragePage()
        );
    }

    /**
     * @test
     */
    public function isRespectPerformanceStoragePageInitiallyReturnsFalse()
    {
        $this->assertFalse(
            $this->subject->isRespectPerformanceStoragePage()
        );
    }

    /**
     * @test
     */
    public function respectPerformanceStoragePageCanBeSet()
    {
        $this->subject->setRespectPerformanceStoragePage(true);

        $this->assertTrue(
            $this->subject->isRespectPerformanceStoragePage()
        );
    }

    /**
     * @test
     */
    public function isAllowRecordsOnStandardPagesInitiallyReturnsFalse()
    {
        $this->assertFalse((new EmConfiguration([]))->isAllowRecordsOnStandardPages());
    }

    /**
     * Values of the extension configuration are strings.
     * @test
     */
    public function constructorSetsAllowRecordsOnStandardPagesFromString()
    {
        $this->assertTrue((new EmConfiguration(['allowRecordsOnStandardPages' => '1']))->isAllowRecordsOnStandardPages());
        $this->assertFalse((new EmConfiguration(['allowRecordsOnStandardPages' => '0']))->isAllowRecordsOnStandardPages());
    }
}
