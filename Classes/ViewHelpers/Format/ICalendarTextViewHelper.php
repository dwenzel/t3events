<?php

declare(strict_types=1);

namespace DWenzel\T3events\ViewHelpers\Format;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Text value for an iCalendar property (RFC 5545, TEXT): HTML tags are
 * removed, entities decoded, and backslash, semicolon, comma and line
 * breaks escaped.
 *
 * Usage: SUMMARY:<ts:format.iCalendarText>{event.headline}</ts:format.iCalendarText>
 */
class ICalendarTextViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('value', 'string', 'Text; the content of the tag if not set');
    }

    public function render(): string
    {
        $text = (string)($this->arguments['value'] ?? $this->renderChildren());
        // block elements and line breaks become line breaks
        $text = preg_replace('#<br\s*/?>|</(p|div|li|h[1-6])>#i', "\n", $text) ?? $text;
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace("/[ \t]*\R[ \t]*/u", "\n", $text) ?? $text);

        return str_replace(['\\', ';', ',', "\n"], ['\\\\', '\;', '\\,', '\\n'], $text);
    }
}
