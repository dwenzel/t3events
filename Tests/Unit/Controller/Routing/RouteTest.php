<?php
namespace DWenzel\T3events\Tests\Controller\Routing;

use DWenzel\T3events\Controller\Routing\Route;
use DWenzel\T3events\Utility\SettingsInterface as SI;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * This file is part of the TYPO3 CMS project.
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 * The TYPO3 project - inspiring people to share!
 */

/**
 * Class RouteTest
 *
 * @package CPSIT\T3events\Tests\Controller\Routing
 */
class RouteTest extends UnitTestCase
{
    /**
     *  A dummy origin for the constructor of subject
     */
    const DUMMY_ORIGIN = 'FooController|barMethod';

    /**
     * @var Route
     */
    protected $subject;

    /**
     * set up
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getAccessibleMock(
            Route::class, [], [self::DUMMY_ORIGIN]
        );
    }

    #[Test]
    public function getOriginInitialValue()
    {
        $this->assertSame(
            self::DUMMY_ORIGIN,
            $this->subject->getOrigin()
        );
    }

    #[Test]
    public function getMethodReturnsInitialValue()
    {
        $this->assertSame(
            Route::METHOD_REDIRECT,
            $this->subject->getMethod()
        );
    }

    /**
     * Data provider for setRoute tests
     *
     * @return array
     */
    public static function setMethodDataProvider()
    {
        return [
            [Route::METHOD_FORWARD, Route::METHOD_FORWARD],
            [Route::METHOD_REDIRECT, Route::METHOD_REDIRECT],
            [Route::METHOD_REDIRECT_TO_URI, Route::METHOD_REDIRECT_TO_URI],
            ['invalidMethod', Route::METHOD_REDIRECT]
        ];
    }

    #[DataProvider('setMethodDataProvider')]
    #[Test]
    public function setMethodForStringSetsMethod($argument, $expectedValue)
    {
        $this->subject->setMethod($argument);
        $this->assertSame(
            $this->subject->getMethod(),
            $expectedValue
        );
    }

    #[Test]
    public function setMethodReturnsObject()
    {
        $this->assertSame(
            $this->subject,
            $this->subject->setMethod(Route::METHOD_REDIRECT)
        );
    }

    #[Test]
    public function getOptionReturnsDefaultOptions()
    {
        $expectedOptions = [
            SI::ACTION_NAME => null,
            SI::CONTROLLER_NAME => null,
            SI::KEY_EXTENSION_NAME => null,
            SI::ARGUMENTS => null,
            'pageUid' => null,
            'delay' => 0,
            'statusCode' => 303,
            'uri' => null
        ];

        // @extensionScannerIgnoreLine false positive: own Route::getOptions(), not a deprecated TYPO3 method
        $actualOptions = $this->subject->getOptions();
        $this->assertSame($expectedOptions, $actualOptions);
    }

    #[Test]
    public function getOptionInitiallyReturnsNull()
    {
        $this->assertNull(
            $this->subject->getOption('invalidOptionName')
        );
    }

    #[Test]
    public function setOptionSetsOption()
    {
        $optionName = 'foo';
        $value = 'bar';
        $this->subject->setOption($optionName, $value);
        $this->assertSame(
            $value,
            $this->subject->getOption($optionName)
        );
    }

    #[Test]
    public function setOptionReturnsObject()
    {
        $this->assertSame(
            $this->subject,
            $this->subject->setOption('foo', 'bar')
        );
    }

    #[Test]
    public function setOptionsSetsOptions()
    {
        $options = [
            'foo' => 'bar'
        ];

        // @extensionScannerIgnoreLine false positive: own Route::setOptions(), not a deprecated TYPO3 method
        $this->subject->setOptions($options);
        // @extensionScannerIgnoreLine false positive: own Route::getOptions(), not a deprecated TYPO3 method
        $actualOptions = $this->subject->getOptions();
        $this->assertSame($options, $actualOptions);
    }

    #[Test]
    public function setOptionsReturnsObject()
    {
        // @extensionScannerIgnoreLine false positive: own Route::setOptions(), not a deprecated TYPO3 method
        $result = $this->subject->setOptions([]);
        $this->assertSame($this->subject, $result);
    }

    #[Test]
    public function hasOptionReturnsTrueIfOptionIsSet()
    {
        $optionName = 'foo';
        $value = 'bar';
        $this->subject->setOption($optionName, $value);
        $this->assertTrue(
            $this->subject->hasOption($optionName)
        );
    }

    #[Test]
    public function hasOptionReturnsFalseIfOptionIsNotSet()
    {
        $this->assertFalse(
            $this->subject->hasOption('nameOfUnSetOption')
        );
    }
}
