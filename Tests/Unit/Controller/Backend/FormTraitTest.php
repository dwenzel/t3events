<?php

namespace DWenzel\T3events\Tests\Controller\Backend;

use DWenzel\T3events\Controller\Backend\FormTrait;
use Nimut\TestingFramework\TestCase\UnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\VersionNumberUtility;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FormTraitTest extends UnitTestCase
{

    /**
     * @var FormTrait|MockObject
     */
    protected $subject;

    /**
     * set up
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(FormTrait::class);
        $this->setBackupGlobals(true);
    }

    /**
     * provides data for test getModuleKeyReturnsGetParameter
     * @return array
     */
    public static function getModuleKeyReturnsGetParameterDataProvider()
    {
        /** @var Typo3Version $version */
        $version = GeneralUtility::makeInstance(Typo3Version::class);
        $key = 'M';
        $value = 'Events_T3eventsM1';
        if (VersionNumberUtility::convertVersionNumberToInteger($version->getVersion()) >= 9000000)
        {
            $key = 'route';
            $value = '/Events/T3eventsM1/';

        }
        $_GET[$key] = $value;
        return [
            [$value]
        ];
    }

    /**
     * @param string $expectedValue
     */
    #[DataProvider('getModuleKeyReturnsGetParameterDataProvider')]
    #[Test]
    public function getModuleKeyReturnsGetParameter(string $expectedValue) {
        self::assertSame(
            $expectedValue,
            $this->subject->getModuleKey()
        );
    }
}
