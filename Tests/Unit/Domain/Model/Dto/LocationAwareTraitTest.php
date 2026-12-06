<?php
namespace DWenzel\T3events\Tests;

/**
 * This file is part of the TYPO3 CMS project.
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 * The TYPO3 project - inspiring people to share!
 */
use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\LocationAwareTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\LocationAwareTrait.
 *
 * @author Dirk Wenzel <wenzel@webfox01.de>
 */
class LocationAwareTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\LocationAwareTrait
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = $this->getMockForTrait(LocationAwareTrait::class);
    }

    #[Test]
    public function getLocationReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getLocation());
    }

    #[Test]
    public function setLocationForStringSetsLocation()
    {
        $this->fixture->setLocation('ping');
        $this->assertSame('ping', $this->fixture->getLocation());
    }

    #[Test]
    public function getRadiusReturnsInitialValueForInteger()
    {
        $this->assertNull($this->fixture->getRadius());
    }

    #[Test]
    public function setRadiusForIntegerSetsRadius()
    {
        $this->fixture->setRadius(5000);
        $this->assertSame(5000, $this->fixture->getRadius());
    }

    #[Test]
    public function getBoundsReturnsInitialValueForArray()
    {
        $this->assertNull($this->fixture->getBounds());
    }

    #[Test]
    public function setBoundsForArraySetsBounds()
    {
        $bounds = ['test' => 'value'];
        $this->fixture->setBounds($bounds);
        $this->assertSame($bounds, $this->fixture->getBounds());
    }
}
