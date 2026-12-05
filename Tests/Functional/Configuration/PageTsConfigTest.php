<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Configuration/page.tsconfig is loaded for every page.
 */
class PageTsConfigTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    #[Test]
    public function templateLayoutsOfPageTsConfigAreLoaded(): void
    {
        $this->importCSVDataSet(__DIR__ . '/../Fixture/Fixtures/SiteRootAndAdmin.csv');

        $pageTsConfig = BackendUtility::getPagesTSconfig(1);

        self::assertSame(
            'Short List (Schedule)',
            $pageTsConfig['tx_t3events.']['templateLayouts.']['2'] ?? null
        );
    }

    /**
     * The deprecated combined plugin is not offered in the new content element wizard.
     */
    #[Test]
    public function combinedPluginIsRemovedFromTheNewContentElementWizard(): void
    {
        $this->importCSVDataSet(__DIR__ . '/../Fixture/Fixtures/SiteRootAndAdmin.csv');

        $pageTsConfig = BackendUtility::getPagesTSconfig(1);

        self::assertContains(
            't3events_events',
            explode(',', (string)($pageTsConfig['mod.']['wizards.']['newContentElement.']['wizardItems.']['plugins.']['removeItems'] ?? ''))
        );
    }
}
