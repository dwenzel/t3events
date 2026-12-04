<?php

declare(strict_types=1);

namespace DWenzel\T3events\ViewHelpers\Format;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Formats a time of day stored as seconds since midnight, as the backend
 * saves fields of the type "datetime" with format "time" (e.g. 36000 for
 * 10:00). The value is formatted as it is, independent of the time zone of
 * the server.
 *
 * Example:
 *   <ts:format.time value="{performance.begin}" />  -> 10:00
 *   {performance.begin -> ts:format.time(format: 'H.i')}
 */
class TimeViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('value', 'int', 'Seconds since midnight', false);
        $this->registerArgument('format', 'string', 'Format of date()', false, 'H:i');
    }

    public function render(): string
    {
        $value = $this->arguments['value'] ?? $this->renderChildren();
        if ($value === null || $value === '' || !is_numeric($value)) {
            return '';
        }

        return gmdate((string)$this->arguments['format'], (int)$value);
    }
}
