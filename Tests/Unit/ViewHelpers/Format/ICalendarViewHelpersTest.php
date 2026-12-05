<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\ViewHelpers\Format;

use DWenzel\T3events\ViewHelpers\Format\ICalendarDateTimeViewHelper;
use DWenzel\T3events\ViewHelpers\Format\ICalendarTextViewHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ICalendarViewHelpersTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function textDataProvider(): array
    {
        return [
            'plain text' => ['Jazz evening', 'Jazz evening'],
            'special characters' => ['Jazz; Blues, Soul \\ more', 'Jazz\; Blues\\, Soul \\\\ more'],
            'html' => ['<p>First &amp; second</p><p>Line<br>two</p>', 'First & second\\nLine\\ntwo'],
            'line breaks' => ["one\r\n  two\nthree", 'one\\ntwo\\nthree'],
        ];
    }

    #[Test]
    #[DataProvider('textDataProvider')]
    public function textIsEscaped(string $value, string $expected): void
    {
        $subject = new ICalendarTextViewHelper();
        $subject->setArguments(['value' => $value]);

        self::assertSame($expected, $subject->render());
    }

    /**
     * @param array<string, mixed> $arguments
     */
    #[Test]
    #[DataProvider('dateTimeDataProvider')]
    public function dateTimeIsFormatted(array $arguments, string $expected): void
    {
        $subject = new ICalendarDateTimeViewHelper();
        $subject->setArguments($arguments + ['time' => null, 'dateOnly' => false]);

        self::assertSame($expected, $subject->render());
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function dateTimeDataProvider(): array
    {
        $winter = new \DateTime('2026-12-24 00:00:00', new \DateTimeZone('Europe/Berlin'));
        $summer = new \DateTime('2026-07-01 00:00:00', new \DateTimeZone('Europe/Berlin'));

        return [
            'day and time in winter' => [['date' => $winter, 'time' => 19 * 3600], '20261224T180000Z'],
            'day and time in summer' => [['date' => $summer, 'time' => 19 * 3600 + 30 * 60], '20260701T173000Z'],
            'day only' => [['date' => $winter, 'dateOnly' => true], '20261224'],
            'moment' => [['date' => new \DateTime('2026-12-24 19:00:00', new \DateTimeZone('Europe/Berlin'))], '20261224T180000Z'],
        ];
    }
}
