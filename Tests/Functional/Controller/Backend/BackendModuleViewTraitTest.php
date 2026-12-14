<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Controller\Backend;

use DWenzel\T3events\Controller\Backend\BackendModuleViewTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class BackendModuleViewTraitTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];

    protected array $testExtensionsToLoad = ['dwenzel/t3extension-tools', 'dwenzel/t3events'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/PagesAndBackendUsers.csv');
    }

    /**
     * @return array<string, array{int, int, bool}>
     */
    public static function pageAccessDataProvider(): array
    {
        return [
            'editor: web mount' => [2, 2, true],
            'editor: readable subpage' => [2, 3, true],
            'editor: subpage without show permission' => [2, 4, false],
            'editor: page outside the web mount' => [2, 5, false],
            'editor: missing page' => [2, 99, false],
            'admin: page outside the editor web mount' => [1, 5, true],
            'admin: subpage without show permission for others' => [1, 4, true],
        ];
    }

    #[Test]
    #[DataProvider('pageAccessDataProvider')]
    public function hasPageAccessChecksWebMountsAndPagePermissions(int $backendUserId, int $pageId, bool $expected): void
    {
        $this->setUpBackendUser($backendUserId);
        $subject = new class () {
            use BackendModuleViewTrait {
                hasPageAccess as public;
            }
        };

        self::assertSame($expected, $subject->hasPageAccess($pageId));
    }

    /**
     * @return array<string, array{int, int, int[]}>
     */
    public static function recursiveStoragePagesDataProvider(): array
    {
        return [
            'editor: web mount and its subpages' => [2, 2, [2, 3, 6]],
            'editor: page above the web mount' => [2, 1, [2, 3, 6]],
            'editor: page outside the web mount' => [2, 5, []],
            'admin: all pages' => [1, 1, [1, 2, 3, 4, 5, 6, 7]],
        ];
    }

    /**
     * The storage pages and their subpages (persistence.recursive of the module
     * TypoScript) are resolved by the Extbase BackendConfigurationManager.
     *
     * @param int[] $expected
     */
    #[Test]
    #[DataProvider('recursiveStoragePagesDataProvider')]
    public function getStoragePagesChecksPageFromRequestAndItsSubpages(int $backendUserId, int $pageId, array $expected): void
    {
        $this->setUpBackendUser($backendUserId);
        $subject = $this->createSubjectForPage($pageId);

        $storagePages = GeneralUtility::intExplode(',', $subject->getStoragePages(), true);
        sort($storagePages);

        self::assertSame($expected, $storagePages);
    }

    /**
     * Without the access check the subpages would include pages outside the
     * web mount: Extbase only applies the show permission to the subpages.
     */
    #[Test]
    public function extbaseStoragePagesContainPagesOutsideTheWebMount(): void
    {
        $this->setUpBackendUser(2);
        $configurationManager = $this->createConfigurationManagerForPage(1);

        $configuration = $configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        $storagePages = GeneralUtility::intExplode(',', (string)$configuration['persistence']['storagePid'], true);
        sort($storagePages);

        self::assertSame([1, 2, 3, 5, 6, 7], $storagePages);
    }

    private function createConfigurationManagerForPage(int $pageId): ConfigurationManagerInterface
    {
        $request = (new ServerRequest('https://example.com/typo3/module/events/event'))
            ->withQueryParams(['id' => $pageId])
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE);
        $configurationManager = $this->get(ConfigurationManagerInterface::class);
        $configurationManager->setRequest($request);
        $configurationManager->setConfiguration(['extensionName' => 'T3events', 'pluginName' => 'events_m1']);

        return $configurationManager;
    }

    private function createSubjectForPage(int $pageId): object
    {
        return new class ($this->createConfigurationManagerForPage($pageId)) {
            use BackendModuleViewTrait {
                getStoragePages as public;
            }

            public function __construct(protected ConfigurationManagerInterface $configurationManager) {}
        };
    }
}
