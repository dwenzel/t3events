<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\StatusAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\StatusAwareDemandTrait.
 */
class StatusAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\StatusAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            StatusAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->subject);
    }

    #[Test]
    public function getStatusReturnsInitialNull()
    {
        $this->assertSame(null, $this->subject->getStatus());
    }

    #[Test]
    public function setStatusForPerformanceStatusSetsStatus()
    {
        $status = new \DWenzel\T3events\Domain\Model\PerformanceStatus();

        $this->subject->setStatus($status);

        $this->assertEquals($status, $this->subject->getStatus());
    }

    #[Test]
    public function getStatusesReturnsInitialValueForString()
    {
        $this->assertNull($this->subject->getStatuses());
    }

    #[Test]
    public function setStatusesForStringSetsStatuses()
    {
        $this->subject->setStatuses('foo');
        $this->assertSame(
            'foo',
            $this->subject->getStatuses()
        );
    }

    #[Test]
    public function isExcludeSelectesStatusesInitiallyReturnsNull()
    {
        $this->assertFalse(
            $this->subject->isExcludeSelectedStatuses()
        );
    }

    #[Test]
    public function excludeSelectedStatusesCanBeSet()
    {
        $this->subject->setExcludeSelectedStatuses(true);
        $this->assertTrue(
            $this->subject->isExcludeSelectedStatuses()
        );
    }
}
