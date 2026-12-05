<?php

declare(strict_types=1);

namespace DWenzel\T3events\Service;

/**
 * Turns the output of the iCalendar templates (*.ical) into an iCalendar
 * file (RFC 5545): lines end with CRLF, empty lines are removed and lines
 * longer than 75 octets are folded.
 */
class ICalendarFormatter
{
    private const int MAXIMUM_LINE_LENGTH = 75;

    public function format(string $content): string
    {
        $lines = preg_split('/\R/u', $content) ?: [];
        $folded = [];
        foreach ($lines as $line) {
            $line = trim($line, " \t\0\x0B");
            if ($line === '') {
                continue;
            }
            $folded[] = $this->fold($line);
        }

        return $folded === [] ? '' : implode("\r\n", $folded) . "\r\n";
    }

    /**
     * Folds a line after 75 octets; continuation lines start with a space.
     * Multibyte characters are not split.
     */
    private function fold(string $line): string
    {
        $parts = [];
        $current = '';
        $limit = self::MAXIMUM_LINE_LENGTH;
        foreach (mb_str_split($line) as $character) {
            if (strlen($current) + strlen($character) > $limit) {
                $parts[] = $current;
                $current = '';
                // the leading space of a continuation line counts
                $limit = self::MAXIMUM_LINE_LENGTH - 1;
            }
            $current .= $character;
        }
        $parts[] = $current;

        return implode("\r\n ", $parts);
    }
}
