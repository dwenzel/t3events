<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Content;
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
class ContentTest extends UnitTestCase
{

    /**
     * @var TtContent
     */
    protected $ttContentDomainModelInstance;

    /**
     * Setup
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->ttContentDomainModelInstance = new Content();
    }

    #[Test]
    public function crdateCanBeSet()
    {
        $fieldValue = new \DateTime();
        $this->ttContentDomainModelInstance->setCrdate($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getCrdate());
    }

    #[Test]
    public function tstampCanBeSet()
    {
        $fieldValue = new \DateTime();
        $this->ttContentDomainModelInstance->setTstamp($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getTstamp());
    }

    #[Test]
    public function cTypeCanBeSet()
    {
        $fieldValue = 'fo123';
        $this->ttContentDomainModelInstance->setCType($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getCType());
    }

    #[Test]
    public function headerCanBeSet()
    {
        $fieldValue = 'fo123';
        $this->ttContentDomainModelInstance->setHeader($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getHeader());
    }

    #[Test]
    public function headerPositionCanBeSet()
    {
        $fieldValue = 'fo123';
        $this->ttContentDomainModelInstance->setHeaderPosition($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getHeaderPosition());
    }

    #[Test]
    public function bodytextCanBeSet()
    {
        $fieldValue = 'fo123';
        $this->ttContentDomainModelInstance->setBodytext($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getBodytext());
    }

    #[Test]
    public function colPosCanBeSet()
    {
        $fieldValue = 1;
        $this->ttContentDomainModelInstance->setColPos($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getColPos());
    }

    #[Test]
    public function imageCanBeSet()
    {
        $fieldValue = 'fo123';
        $this->ttContentDomainModelInstance->setImage($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImage());
    }

    #[Test]
    public function imageWidthCanBeSet()
    {
        $fieldValue = 123;
        $this->ttContentDomainModelInstance->setImagewidth($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImagewidth());
    }

    #[Test]
    public function imageOrientCanBeSet()
    {
        $fieldValue = 123;
        $this->ttContentDomainModelInstance->setImageorient($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImageorient());
    }

    #[Test]
    public function imageCaptionCanBeSet()
    {
        $fieldValue = 'Test123';
        $this->ttContentDomainModelInstance->setImagecaption($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImagecaption());
    }

    #[Test]
    public function imageColsCanBeSet()
    {
        $fieldValue = 123;
        $this->ttContentDomainModelInstance->setImagecols($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImagecols());
    }

    #[Test]
    public function imageBorderCanBeSet()
    {
        $fieldValue = 123;
        $this->ttContentDomainModelInstance->setImageborder($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImageborder());
    }

    #[Test]
    public function mediaCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setMedia($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getMedia());
    }

    #[Test]
    public function layoutCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setLayout($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getLayout());
    }

    #[Test]
    public function colsCanBeSet()
    {
        $fieldValue = 123;
        $this->ttContentDomainModelInstance->setCols($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getCols());
    }

    #[Test]
    public function subheaderCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setSubheader($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getSubheader());
    }

    #[Test]
    public function headerLinkCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setHeaderLink($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getHeaderLink());
    }

    #[Test]
    public function imageLinkCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setImageLink($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImageLink());
    }

    #[Test]
    public function imageZoomCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setImageZoom($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getImageZoom());
    }

    #[Test]
    public function altTextCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setAltText($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getAltText());
    }

    #[Test]
    public function titleTextCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setTitleText($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getTitleText());
    }

    #[Test]
    public function headerLayoutCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setHeaderLayout($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getHeaderLayout());
    }

    #[Test]
    public function listTypeCanBeSet()
    {
        $fieldValue = 'Test 123';
        $this->ttContentDomainModelInstance->setListType($fieldValue);
        $this->assertEquals($fieldValue, $this->ttContentDomainModelInstance->getListType());
    }
}
