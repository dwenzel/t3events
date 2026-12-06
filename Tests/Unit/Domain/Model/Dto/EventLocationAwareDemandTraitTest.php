<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\EventLocationAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\EventLocationAwareDemandTrait.
 */
class EventLocationAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\EventLocationAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            EventLocationAwareDemandTrait::class
        );
    }

    #[Test]
    public function getEventLocationsReturnsInitialNull()
    {
        $this->assertSame(null, $this->subject->getEventLocations());
    }

    #[Test]
    public function setEventLocationForStringSetsEventLocation()
    {
        $eventLocation = 'foo';

        $this->subject->setEventLocations($eventLocation);

        $this->assertEquals($eventLocation, $this->subject->getEventLocations());
    }
}
