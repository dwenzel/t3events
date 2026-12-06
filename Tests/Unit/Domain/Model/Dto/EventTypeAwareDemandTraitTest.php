<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\EventTypeAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\EventTypeAwareDemandTrait.
 */
class EventTypeAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\EventTypeAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            EventTypeAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->subject);
    }

    #[Test]
    public function getEventTypesReturnsInitialValueForString()
    {
        $this->assertNull($this->subject->getEventTypes());
    }

    #[Test]
    public function setEventTypesForStringSetsEventType()
    {
        $this->subject->setEventTypes('foo');
        $this->assertSame(
            'foo',
            $this->subject->getEventTypes()
        );
    }
}
