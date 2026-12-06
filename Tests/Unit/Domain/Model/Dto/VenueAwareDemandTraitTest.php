<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\VenueAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\VenueAwareDemandTrait.
 */
class VenueAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\VenueAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            VenueAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->subject);
    }

    #[Test]
    public function getVenuesReturnsInitialValueForString()
    {
        $this->assertNull($this->subject->getVenues());
    }

    #[Test]
    public function setVenuesForStringSetsVenue()
    {
        $this->subject->setVenues('foo');
        $this->assertSame(
            'foo',
            $this->subject->getVenues()
        );
    }
}
