<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\AudienceAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\AudienceAwareDemandTrait.
 */
class AudienceAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\AudienceAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            AudienceAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->subject);
    }

    #[Test]
    public function getAudiencesReturnsInitialValueForString()
    {
        $this->assertNull($this->subject->getAudiences());
    }

    #[Test]
    public function setAudiencesForStringSetsAudience()
    {
        $this->subject->setAudiences('foo');
        $this->assertSame(
            'foo',
            $this->subject->getAudiences()
        );
    }
}
