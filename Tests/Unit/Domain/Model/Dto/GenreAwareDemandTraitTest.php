<?php
namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use Nimut\TestingFramework\TestCase\UnitTestCase;
use DWenzel\T3events\Domain\Model\Dto\GenreAwareDemandTrait;
use PHPUnit\Framework\Attributes\Test;

/**
 * Test case for class \DWenzel\T3events\Domain\Model\Dto\GenreAwareDemandTrait.
 */
class GenreAwareDemandTraitTest extends UnitTestCase
{

    /**
     * @var \DWenzel\T3events\Domain\Model\Dto\GenreAwareDemandTrait
     */
    protected $subject;

    public function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockForTrait(
            GenreAwareDemandTrait::class
        );
    }

    public function tearDown(): void
    {
        unset($this->subject);
    }

    #[Test]
    public function getGenresReturnsInitialValueForString()
    {
        $this->assertNull($this->subject->getGenres());
    }

    #[Test]
    public function setGenresForStringSetsGenre()
    {
        $this->subject->setGenres('foo');
        $this->assertSame(
            'foo',
            $this->subject->getGenres()
        );
    }
}
