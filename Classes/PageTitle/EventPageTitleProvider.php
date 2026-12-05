<?php

declare(strict_types=1);

namespace DWenzel\T3events\PageTitle;

use TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

/**
 * Page title set by templates with the ViewHelper ts:titleTag, e.g. the
 * headline of the event in a detail view. Registered in setup.typoscript
 * (config.pageTitleProviders.t3events).
 */
final class EventPageTitleProvider extends AbstractPageTitleProvider
{
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}
