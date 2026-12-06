<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2012 Dirk Wenzel <wenzel@webfox01.de>, Agentur Webfox
 *  Michael Kasten <kasten@webfox01.de>, Agentur Webfox
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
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
use DWenzel\T3events\Domain\Model\Event;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Performance.
 *
 * @version $Id$
 * @copyright Copyright belongs to the respective authors
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 * @package TYPO3
 * @subpackage Events
 * @author Dirk Wenzel <wenzel@webfox01.de>
 * @author Michael Kasten <kasten@webfox01.de>
 */
#[CoversClass(\DWenzel\T3events\Domain\Model\Performance::class)]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getEndDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setEndDate')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getAdmission')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setAdmission')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getBegin')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setBegin')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getEnd')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setEnd')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getStatusInfo')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setStatusInfo')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getExternalProviderLink')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setExternalProviderLink')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getAdditionalLink')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setAdditionalLink')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getProviderType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setProviderType')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getImage')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setImage')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getImages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setImages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'addImages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'removeImages')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getPlan')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setPlan')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getNoHandlingFee')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'isNoHandlingFee')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setNoHandlingFee')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getPriceNotice')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setPriceNotice')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getEventLocation')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setEventLocation')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getTicketClass')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setTicketClass')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'addTicketClass')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'removeTicketClass')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getStatus')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setStatus')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getHidden')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setHidden')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'getEvent')]
#[CoversMethod(\DWenzel\T3events\Domain\Model\Performance::class, 'setEvent')]
class PerformanceTest extends \Nimut\TestingFramework\TestCase\UnitTestCase
{
    /**
     * @var \DWenzel\T3events\Domain\Model\Performance
     */
    protected $fixture;

    public function setUp(): void
    {
        parent::setUp();
        $this->fixture = new \DWenzel\T3events\Domain\Model\Performance();
    }

    public function tearDown(): void
    {
        unset($this->fixture);
    }

    #[Test]
    public function getDateReturnsInitialValueForDateTime()
    {
        $this->assertNull($this->fixture->getDate());
    }

    #[Test]
    public function setDateForDateTimeSetsDate()
    {
        $date = new \DateTime();
        $this->fixture->setDate($date);
        $this->assertSame(
            $date,
            $this->fixture->getDate()
        );
    }

    #[Test]
    public function getEndDateReturnsInitialValueForDateTime()
    {
        $this->assertNull($this->fixture->getEndDate());
    }

    #[Test]
    public function setEndDateForDateTimeSetsEndDate()
    {
        $endDate = new \DateTime();
        $this->fixture->setEndDate($endDate);
        $this->assertSame(
            $endDate,
            $this->fixture->getEndDate()
        );
    }

    #[Test]
    public function getAdmissionReturnsInitialValueForInt()
    {
        $this->assertNull($this->fixture->getAdmission());
    }

    #[Test]
    public function setAdmissionForIntSetsAdmission()
    {
        $this->fixture->setAdmission(99);
        $this->assertSame(
            99,
            $this->fixture->getAdmission()
        );
    }

    #[Test]
    public function getBeginReturnsInitialValueForInt()
    {
        $this->assertNull($this->fixture->getBegin());
    }

    #[Test]
    public function setBeginForIntSetsBegin()
    {
        $this->fixture->setBegin(9999);
        $this->assertSame(
            9999,
            $this->fixture->getBegin()
        );
    }

    #[Test]
    public function getEndReturnsInitialValueForInt()
    {
        $this->assertNull($this->fixture->getEnd());
    }

    #[Test]
    public function setEndForIntSetsEnd()
    {
        $this->fixture->setEnd(123);
        $this->assertSame(
            123,
            $this->fixture->getEnd()
        );
    }

    #[Test]
    public function getStatusInfoReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getStatusInfo());
    }

    #[Test]
    public function setStatusInfoForStringSetsStatusInfo()
    {
        $this->fixture->setStatusInfo('Conceived at T3CON10');

        $this->assertSame(
            'Conceived at T3CON10',
            $this->fixture->getStatusInfo()
        );
    }

    #[Test]
    public function getExternalProviderLinkReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getExternalProviderLink());
    }

    #[Test]
    public function setExternalProviderLinkForStringSetsExternalProviderLink()
    {
        $this->fixture->setExternalProviderLink('Conceived at T3CON10');

        $this->assertSame(
            'Conceived at T3CON10',
            $this->fixture->getExternalProviderLink()
        );
    }

    #[Test]
    public function getAdditionalLinkReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getAdditionalLink());
    }

    #[Test]
    public function setAdditionalLinkForStringSetsAdditionalLink()
    {
        $this->fixture->setAdditionalLink('Conceived at T3CON10');

        $this->assertSame(
            'Conceived at T3CON10',
            $this->fixture->getAdditionalLink()
        );
    }

    #[Test]
    public function getProviderTypeReturnsInitialValueForInteger()
    {
        $this->assertSame(
            0,
            $this->fixture->getProviderType()
        );
    }

    #[Test]
    public function setProviderTypeForIntegerSetsProviderType()
    {
        $this->fixture->setProviderType(12);

        $this->assertSame(
            12,
            $this->fixture->getProviderType()
        );
    }

    #[Test]
    public function getImageReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getImage());
    }

    #[Test]
    public function setImageForStringSetsImage()
    {
        $this->fixture->setImage('Conceived at T3CON10');

        $this->assertSame(
            'Conceived at T3CON10',
            $this->fixture->getImage()
        );
    }

    #[Test]
    public function getImagesReturnsInitialValueForObjectStorageContainingImages()
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->assertEquals(
            $newObjectStorage,
            $this->fixture->getImages()
        );
    }

    #[Test]
    public function setImagesForObjectStorageContainingImagesSetsImages()
    {
        $images = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $objectStorageHoldingExactlyOneImage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneImage->attach($images);
        $this->fixture->setImages($objectStorageHoldingExactlyOneImage);

        $this->assertEquals(
            $objectStorageHoldingExactlyOneImage,
            $this->fixture->getImages()
        );
    }

    #[Test]
    public function addImagesToObjectStorageHoldingImages()
    {
        $images = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $objectStorageHoldingExactlyOneImage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneImage->attach($images);
        $this->fixture->addImages($images);

        $this->assertEquals(
            $objectStorageHoldingExactlyOneImage,
            $this->fixture->getImages()
        );
    }

    #[Test]
    public function removeImagesFromObjectStorageHoldingImages()
    {
        $images = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $localObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $localObjectStorage->attach($images);
        $localObjectStorage->detach($images);
        $this->fixture->addImages($images);
        $this->fixture->removeImages($images);

        $this->assertEquals(
            $localObjectStorage,
            $this->fixture->getImages()
        );
    }

    #[Test]
    public function getPlanReturnsInitialValueForString()
    {
        $this->assertInstanceOf(
            \TYPO3\CMS\Extbase\Persistence\ObjectStorage::class,
            $this->fixture->getPlan()
        );
        $this->assertCount(0, $this->fixture->getPlan());
    }

    #[Test]
    public function setPlanForStringSetsPlan()
    {
        $planStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();

        $this->fixture->setPlan($planStorage);

        $this->assertSame(
            $planStorage,
            $this->fixture->getPlan()
        );
    }

    #[Test]
    public function getNoHandlingFeeReturnsInitialValueForBoolean()
    {
        $this->assertSame(
            false,
            $this->fixture->getNoHandlingFee()
        );
    }

    #[Test]
    public function isNoHandlingFeeReturnsInitialValueForBoolean()
    {
        $this->assertSame(
            false,
            $this->fixture->isNoHandlingFee()
        );
    }

    #[Test]
    public function isNoHandlingFeeForBooleanReturnsCorrectValueForBoolean()
    {
        $this->fixture->setNoHandlingFee(true);

        $this->assertSame(
            true,
            $this->fixture->isNoHandlingFee()
        );
    }

    #[Test]
    public function setNoHandlingFeeForBooleanSetsNoHandlingFee()
    {
        $this->fixture->setNoHandlingFee(true);

        $this->assertSame(
            true,
            $this->fixture->getNoHandlingFee()
        );
    }

    #[Test]
    public function getPriceNoticeReturnsInitialValueForString()
    {
        $this->assertNull($this->fixture->getPriceNotice());
    }

    #[Test]
    public function setPriceNoticeForStringSetsPriceNotice()
    {
        $this->fixture->setPriceNotice('Conceived at T3CON10');

        $this->assertSame(
            'Conceived at T3CON10',
            $this->fixture->getPriceNotice()
        );
    }

    #[Test]
    public function getEventLocationReturnsInitialValueForEventLocation()
    {
        $this->assertEquals(
            null,
            $this->fixture->getEventLocation()
        );
    }

    #[Test]
    public function setEventLocationForEventLocationSetsEventLocation()
    {
        $dummyObject = new \DWenzel\T3events\Domain\Model\EventLocation();
        $this->fixture->setEventLocation($dummyObject);

        $this->assertSame(
            $dummyObject,
            $this->fixture->getEventLocation()
        );
    }

    #[Test]
    public function getTicketClassReturnsInitialValueForObjectStorageContainingTicketClass()
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->assertEquals(
            $newObjectStorage,
            $this->fixture->getTicketClass()
        );
    }

    #[Test]
    public function setTicketClassForObjectStorageContainingTicketClassSetsTicketClass()
    {
        $ticketClas = new \DWenzel\T3events\Domain\Model\TicketClass();
        $objectStorageHoldingExactlyOneTicketClass = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneTicketClass->attach($ticketClas);
        $this->fixture->setTicketClass($objectStorageHoldingExactlyOneTicketClass);

        $this->assertSame(
            $objectStorageHoldingExactlyOneTicketClass,
            $this->fixture->getTicketClass()
        );
    }

    #[Test]
    public function addTicketClassToObjectStorageHoldingTicketClass()
    {
        $ticketClass = new \DWenzel\T3events\Domain\Model\TicketClass();
        $objectStorageHoldingExactlyOneTicketClass = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneTicketClass->attach($ticketClass);
        $this->fixture->addTicketClass($ticketClass);

        $this->assertEquals(
            $objectStorageHoldingExactlyOneTicketClass,
            $this->fixture->getTicketClass()
        );
    }

    #[Test]
    public function removeTicketClassFromObjectStorageHoldingTicketClass()
    {
        $ticketClass = new \DWenzel\T3events\Domain\Model\TicketClass();
        $localObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $localObjectStorage->attach($ticketClass);
        $localObjectStorage->detach($ticketClass);
        $this->fixture->addTicketClass($ticketClass);
        $this->fixture->removeTicketClass($ticketClass);

        $this->assertEquals(
            $localObjectStorage,
            $this->fixture->getTicketClass()
        );
    }

    #[Test]
    public function getStatusReturnsInitialValueForPerformanceStatus()
    {
        $this->assertEquals(
            null,
            $this->fixture->getStatus()
        );
    }

    #[Test]
    public function setStatusForPerformanceStatusSetsStatus()
    {
        $dummyObject = new \DWenzel\T3events\Domain\Model\PerformanceStatus();
        $this->fixture->setStatus($dummyObject);

        $this->assertSame(
            $dummyObject,
            $this->fixture->getStatus()
        );
    }

    #[Test]
    public function getHiddenForIntegerReturnsInitialNull()
    {
        $this->assertSame(0, $this->fixture->getHidden());
    }

    #[Test]
    public function setHiddenForIntegerSetsHidden()
    {
        $this->fixture->setHidden(1);
        $this->assertSame(1, $this->fixture->getHidden());
    }

    #[Test]
    public function getEventForObjectInitiallyReturnsNull()
    {
        $this->assertNull(
            $this->fixture->getEvent()
        );
    }

    #[Test]
    public function setEventForObjectSetsEvent()
    {
        $event = new Event();
        $this->fixture->setEvent($event);
        $this->assertSame(
            $event,
            $this->fixture->getEvent()
        );
    }
}
