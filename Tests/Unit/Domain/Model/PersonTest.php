<?php

namespace DWenzel\T3events\Tests\Unit\Domain\Model;

/***************************************************************
 *  Copyright notice
 *  (c) 2014 Dirk Wenzel <wenzel@cps-it.de>, CPS IT
 *           Boerge Franck <franck@cps-it.de>, CPS IT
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
use DWenzel\T3events\Domain\Model\Person;
use DWenzel\T3events\Domain\Model\PersonType;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Person.
 */
class PersonTest extends UnitTestCase
{
    /**
     * @var \DWenzel\T3events\Domain\Model\Person
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = new Person();
    }

    #[Test]
    public function getGenderReturnsInitialValueForInteger()
    {
        $this->assertSame(0, $this->subject->getGender());
    }

    #[Test]
    public function setGenderForIntegerSetsGender()
    {
        $this->subject->setGender(12);

        $this->assertAttributeEquals(
            12,
            'gender',
            $this->subject
        );
    }

    #[Test]
    public function getFirstNameReturnsInitialValueForString()
    {
        $this->assertSame('', $this->subject->getFirstName());
    }

    #[Test]
    public function setFirstNameForStringSetsFirstName()
    {
        $this->subject->setFirstName('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'firstName',
            $this->subject
        );
    }

    #[Test]
    public function getLastNameReturnsInitialValueForString()
    {
        $this->assertSame('', $this->subject->getLastName());
    }

    #[Test]
    public function setLastNameForStringSetsLastName()
    {
        $this->subject->setLastName('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'lastName',
            $this->subject
        );
    }

    #[Test]
    public function getNameReturnsInitialValueForString()
    {
        $this->assertSame('', $this->subject->getName());
    }

    #[Test]
    public function setNameForStringSetsName()
    {
        $this->subject->setName('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'name',
            $this->subject
        );
    }

    #[Test]
    public function getAddressReturnsInitialValueForString()
    {
        $this->assertSame(
            '',
            $this->subject->getAddress()
        );
    }

    #[Test]
    public function setAddressForStringSetsAddress()
    {
        $this->subject->setAddress('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'address',
            $this->subject
        );
    }

    #[Test]
    public function getZipReturnsInitialValueForString()
    {
        $this->assertSame(
            '',
            $this->subject->getZip()
        );
    }

    #[Test]
    public function setZipForStringSetsZip()
    {
        $this->subject->setZip('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'zip',
            $this->subject
        );
    }

    #[Test]
    public function getCityReturnsInitialValueForString()
    {
        $this->assertSame(
            '',
            $this->subject->getCity()
        );
    }

    #[Test]
    public function setCityForStringSetsCity()
    {
        $this->subject->setCity('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'city',
            $this->subject
        );
    }

    #[Test]
    public function getPhoneReturnsInitialValueForString()
    {
        $this->assertSame(
            '',
            $this->subject->getPhone()
        );
    }

    #[Test]
    public function setPhoneForStringSetsPhone()
    {
        $this->subject->setPhone('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'phone',
            $this->subject
        );
    }

    #[Test]
    public function getEmailReturnsInitialValueForString()
    {
        $this->assertSame(
            '',
            $this->subject->getEmail()
        );
    }

    #[Test]
    public function setEmailForStringSetsEmail()
    {
        $this->subject->setEmail('Conceived at T3CON10');

        $this->assertAttributeEquals(
            'Conceived at T3CON10',
            'email',
            $this->subject
        );
    }

    #[Test]
    public function getPersonTypeInitiallyReturnsNull()
    {
        $this->assertNull(
            $this->subject->getPersonType()
        );
    }

    #[Test]
    public function setPersonTypeForObjectSetsPersonType()
    {
        $personType = new PersonType();
        $this->subject->setPersonType($personType);

        $this->assertSame(
            $personType,
            $this->subject->getPersonType()
        );
    }

    #[Test]
    public function getBirthdayForDateTimeReturnsInitiallyNull()
    {
        $this->assertNull(
            $this->subject->getBirthday()
        );
    }

    #[Test]
    public function birthdayCanBeSet()
    {
        $date = new \DateTime();
        $this->subject->setBirthday($date);
        $this->assertSame(
            $date,
            $this->subject->getBirthday()
        );
    }

    #[Test]
    public function getTypeReturnsInitialValueForString()
    {
        $this->assertSame(
            Person::PERSON_TYPE_UNKNOWN,
            $this->subject->getType()
        );
    }

    #[Test]
    public function typeCanBeSet()
    {
        $type = 'foo';
        $this->subject->setType($type);

        $this->assertSame(
            $type,
            $this->subject->getType()
        );
    }

    #[Test]
    public function getWwwInitiallyReturnsNull()
    {
        $this->assertSame('', $this->subject->getWww());
    }

    #[Test]
    public function wwwCanBeSet()
    {
        $www = 'foo';
        $this->subject->setWww($www);

        $this->assertSame(
            $www,
            $this->subject->getWww()
        );
    }

    #[Test]
    public function getTitleInitiallyReturnsNull()
    {
        $this->assertSame('', $this->subject->getTitle());
    }

    #[Test]
    public function titleCanBeSet()
    {
        $title = 'foo';
        $this->subject->setTitle($title);

        $this->assertSame(
            $title,
            $this->subject->getTitle()
        );
    }

    #[Test]
    public function getImagesInitiallyReturnsEmptyObjectStorage()
    {
        $emptyObjectStorage = new ObjectStorage();
        $this->subject->initializeObject();

        $this->assertEquals(
            $emptyObjectStorage,
            $this->subject->getImages()
        );
    }

    #[Test]
    public function imagesCanBeSet()
    {
        $emptyObjectStorage = new ObjectStorage();
        $this->subject->setImages($emptyObjectStorage);

        $this->assertSame(
            $emptyObjectStorage,
            $this->subject->getImages()
        );
    }

    #[Test]
    public function imageCanBeAdded()
    {
        $this->subject->initializeObject();
        $mockFileReference = $this->getMockFileReference();
        $this->subject->addImage($mockFileReference);

        $this->assertTrue(
            $this->subject->getImages()->contains($mockFileReference)
        );
    }

    #[Test]
    public function imageCanBeRemoved()
    {
        $this->subject->initializeObject();
        $mockFileReference = $this->getMockFileReference();
        $this->subject->addImage($mockFileReference);
        $this->subject->removeImage($mockFileReference);

        $this->assertFalse(
            $this->subject->getImages()->contains($mockFileReference)
        );
    }

    /**
     * @return mixed
     */
    protected function getMockFileReference()
    {
        $mockFileReference = $this->getMockBuilder(FileReference::class)
            ->disableOriginalConstructor()
            ->getMock();
        return $mockFileReference;
    }
}
