<?php
namespace DWenzel\T3events\ViewHelpers;

use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractTagBasedViewHelper;

/***************************************************************
 *  Copyright notice
 *  written by
 *  (c) 2010 Georg Ringer <typo3@ringerge.org>
 *  (c) 2013 adapted by Dirk Wenzel <wenzel@webfox01.de> for t3events
 *  All rights reserved
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
/**
 * ViewHelper to render meta tags
 *
 * @package TYPO3
 * @subpackage tx_t3events
 */
class MetaTagViewHelper extends AbstractTagBasedViewHelper
{

    /**
     * @var    string
     */
    protected $tagName = 'meta';

    /**
     * Arguments initialization
     */
    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerTagAttribute('name', 'string', 'Name of meta tag');
        $this->registerTagAttribute('property', 'string', 'Property of meta tag');
        $this->registerTagAttribute('content', 'string', 'Content of meta tag');
        $this->registerArgument('useCurrentDomain', 'bool', 'Use the URL of the current request as content', false, false);
        $this->registerArgument('forceAbsoluteUrl', 'bool', 'Prepend the site URL to the content', false, false);
    }

    /**
     * Adds the meta tag to the page header.
     */
    public function render(): string
    {
        $content = (string)($this->arguments['content'] ?? '');

        if ($this->arguments['useCurrentDomain']) {
            $content = (string)GeneralUtility::getIndpEnv('TYPO3_REQUEST_URL');
        } elseif ($this->arguments['forceAbsoluteUrl'] && $content !== '') {
            $siteUrl = (string)GeneralUtility::getIndpEnv('TYPO3_SITE_URL');
            if (!str_starts_with($content, $siteUrl)) {
                $content = $siteUrl . ltrim($content, '/');
            }
        }

        if ($content !== '') {
            $this->tag->addAttribute('content', $content);
            GeneralUtility::makeInstance(PageRenderer::class)->addHeaderData($this->tag->render());
        }

        return '';
    }
}
