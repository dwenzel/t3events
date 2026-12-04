<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * By default t3events records can only be stored in folders. The extension
 * setting allowRecordsOnStandardPages also allows standard pages.
 */
abstract class AbstractRecordsOnStandardPagesTestCase extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    protected function setUp(): void
    {
        parent::setUp();
        // page 1 is a standard page (doktype 1)
        $this->importCSVDataSet(__DIR__ . '/../Fixture/Fixtures/SiteRootAndAdmin.csv');
        $this->setUpBackendUser(1);
    }

    /**
     * @return list<string> error messages of the DataHandler
     */
    protected function createEventOnStandardPage(): array
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start(
            ['tx_t3events_domain_model_event' => ['NEW1' => ['pid' => 1, 'headline' => 'Event on a standard page']]],
            []
        );
        $dataHandler->process_datamap();

        return $dataHandler->errorLog;
    }

    protected function countEvents(): int
    {
        return $this->getConnectionPool()->getConnectionForTable('tx_t3events_domain_model_event')
            ->count('*', 'tx_t3events_domain_model_event', []);
    }
}
