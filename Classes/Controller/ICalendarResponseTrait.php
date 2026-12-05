<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller;

use DWenzel\T3events\Service\ICalendarFormatter;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\NormalizedParams;

/**
 * Detail views as iCalendar file: a request with the format "ical" (see the
 * page types in setup.typoscript) renders the template Show.ical.
 */
trait ICalendarResponseTrait
{
    public const string ICALENDAR_FORMAT = 'ical';

    protected ICalendarFormatter $iCalendarFormatter;

    public function injectICalendarFormatter(ICalendarFormatter $iCalendarFormatter): void
    {
        $this->iCalendarFormatter = $iCalendarFormatter;
    }

    protected function isICalendarRequest(): bool
    {
        return $this->request->getFormat() === self::ICALENDAR_FORMAT;
    }

    /**
     * Renders the view as iCalendar file. The template gets the host name for
     * the UID of the entries (iCalendarDomain).
     */
    protected function iCalendarResponse(): ResponseInterface
    {
        $normalizedParams = $this->request->getAttribute('normalizedParams');
        $this->view->assign(
            'iCalendarDomain',
            $normalizedParams instanceof NormalizedParams ? $normalizedParams->getRequestHostOnly() : 'localhost'
        );

        return $this->responseFactory->createResponse()
            ->withHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->withBody($this->streamFactory->createStream(
                $this->iCalendarFormatter->format((string)$this->view->render())
            ));
    }
}
