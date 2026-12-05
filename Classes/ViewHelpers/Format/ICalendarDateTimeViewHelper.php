<?php

declare(strict_types=1);

namespace DWenzel\T3events\ViewHelpers\Format;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Date and time for an iCalendar property (RFC 5545):
 *
 * - date and time: a day (e.g. date of a performance) and a time of day in
 *   seconds since midnight (e.g. begin) give the moment in UTC,
 *   "20261224T190000Z";
 * - date only: the moment in UTC ("now" for DTSTAMP);
 * - dateOnly: the day, "20261224", for a property with VALUE=DATE.
 *
 * Usage: DTSTART:<ts:format.iCalendarDateTime date="{performance.date}" time="{performance.begin}" />
 */
class ICalendarDateTimeViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('date', 'mixed', 'Day or moment: DateTimeInterface or a string like "now"', true);
        $this->registerArgument('time', 'int', 'Time of day in seconds since midnight');
        $this->registerArgument('dateOnly', 'bool', 'Return the day only', false, false);
    }

    public function render(): string
    {
        $date = $this->arguments['date'];
        $moment = $date instanceof \DateTimeInterface
            ? \DateTimeImmutable::createFromInterface($date)
            : new \DateTimeImmutable((string)$date);
        if ($this->arguments['dateOnly']) {
            return $moment->format('Ymd');
        }
        if ($this->arguments['time'] !== null) {
            $moment = $moment->setTime(0, 0)->modify('+' . (int)$this->arguments['time'] . ' seconds');
        }

        return $moment->setTimezone(new \DateTimeZone('UTC'))->format('Ymd\THis\Z');
    }
}
