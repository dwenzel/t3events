<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\ViewHelpers\Format;

use DWenzel\T3events\ViewHelpers\Format\TimeViewHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TimeViewHelperTest extends TestCase
{
    private string $timeZone;

    protected function setUp(): void
    {
        parent::setUp();
        $this->timeZone = date_default_timezone_get();
        // a time zone with an offset to UTC, as on most servers
        date_default_timezone_set('Europe/Berlin');
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->timeZone);
        parent::tearDown();
    }

    /**
     * @return array<string, array{mixed, string, string}>
     */
    public static function valueDataProvider(): array
    {
        return [
            'midnight' => [0, 'H:i', '00:00'],
            'ten o\'clock' => [36000, 'H:i', '10:00'],
            'half past seven in the evening' => [70200, 'H:i', '19:30'],
            'with seconds' => [70215, 'H:i:s', '19:30:15'],
            'numeric string' => ['36000', 'H:i', '10:00'],
            'null' => [null, 'H:i', ''],
            'empty string' => ['', 'H:i', ''],
        ];
    }

    #[Test]
    #[DataProvider('valueDataProvider')]
    public function renderFormatsSecondsSinceMidnightWithoutTimeZoneOffset(mixed $value, string $format, string $expected): void
    {
        $subject = new TimeViewHelper();
        $subject->setArguments(['value' => $value, 'format' => $format]);
        $subject->setRenderChildrenClosure(static fn() => null);

        self::assertSame($expected, $subject->render());
    }

    #[Test]
    public function renderUsesContentIfNoValueIsGiven(): void
    {
        $subject = new TimeViewHelper();
        $subject->setArguments(['value' => null, 'format' => 'H:i']);
        $subject->setRenderChildrenClosure(static fn() => 36000);

        self::assertSame('10:00', $subject->render());
    }
}
