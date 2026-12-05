<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Service;

use DWenzel\T3events\Service\ICalendarFormatter;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ICalendarFormatterTest extends TestCase
{
    private ICalendarFormatter $subject;

    protected function setUp(): void
    {
        $this->subject = new ICalendarFormatter();
    }

    #[Test]
    public function linesAreTrimmedAndEndWithCrlfAndEmptyLinesAreRemoved(): void
    {
        self::assertSame(
            "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nEND:VCALENDAR\r\n",
            $this->subject->format("\n  BEGIN:VCALENDAR\n\n\tVERSION:2.0  \r\n\nEND:VCALENDAR\n")
        );
    }

    #[Test]
    public function emptyContentStaysEmpty(): void
    {
        self::assertSame('', $this->subject->format("\n \n"));
    }

    #[Test]
    public function longLinesAreFoldedAfter75Octets(): void
    {
        $line = 'DESCRIPTION:' . str_repeat('a', 150);

        $lines = explode("\r\n", rtrim($this->subject->format($line), "\r\n"));

        self::assertSame(75, strlen($lines[0]));
        foreach (array_slice($lines, 1) as $continuation) {
            self::assertStringStartsWith(' ', $continuation);
            self::assertLessThanOrEqual(75, strlen($continuation));
        }
        self::assertSame($line, implode('', array_map(static fn(string $l): string => ltrim($l, ' '), $lines)));
    }

    #[Test]
    public function foldingDoesNotSplitMultibyteCharacters(): void
    {
        $line = 'SUMMARY:' . str_repeat('ä', 60);

        foreach (explode("\r\n", rtrim($this->subject->format($line), "\r\n")) as $part) {
            self::assertTrue(mb_check_encoding($part, 'UTF-8'));
            self::assertLessThanOrEqual(75, strlen($part));
        }
    }
}
