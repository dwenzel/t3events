<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller\Backend;

use DWenzel\T3events\Controller\Backend\BackendModuleViewTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

class BackendModuleViewTraitTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['BE_USER']);
        parent::tearDown();
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function frameworkConfigurationDataProvider(): array
    {
        return [
            'no persistence configuration' => [[], ''],
            'no page selected' => [['persistence' => ['storagePid' => 0]], ''],
            'selected page' => [['persistence' => ['storagePid' => 3]], '3'],
            'selected page and subpages' => [['persistence' => ['storagePid' => '3,4,5']], '3,4,5'],
            'empty and zero values' => [['persistence' => ['storagePid' => '3,,0,5']], '3,5'],
            'duplicate values' => [['persistence' => ['storagePid' => '3,5,3']], '3,5'],
            'unresolved stdWrap' => [['persistence' => ['storagePid' => ['field' => 'uid']]], ''],
        ];
    }

    /**
     * @param array<string, mixed> $configuration
     */
    #[Test]
    #[DataProvider('frameworkConfigurationDataProvider')]
    public function getStoragePagesReturnsPositivePageIdsOfFrameworkConfiguration(array $configuration, string $expected): void
    {
        $subject = $this->createSubject($configuration, [3, 4, 5]);

        self::assertSame($expected, $subject->getStoragePages());
    }

    /**
     * @return array<string, array{string, int[], string}>
     */
    public static function pageAccessDataProvider(): array
    {
        return [
            'selected page without access' => ['3', [], ''],
            'selected page and subpages without access' => ['3,4,5', [], ''],
            'subpage without access' => ['3,4,5', [3, 5], '3,5'],
            'selected page without access, subpage with access' => ['3,4', [4], '4'],
        ];
    }

    /**
     * @param int[] $accessiblePages
     */
    #[Test]
    #[DataProvider('pageAccessDataProvider')]
    public function getStoragePagesReturnsOnlyAccessiblePages(string $storagePid, array $accessiblePages, string $expected): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => $storagePid]], $accessiblePages);

        self::assertSame($expected, $subject->getStoragePages());
    }

    #[Test]
    public function hasPageAccessReturnsFalseWithoutBackendUser(): void
    {
        unset($GLOBALS['BE_USER']);
        $configurationManager = $this->createMock(ConfigurationManagerInterface::class);
        $subject = new class ($configurationManager) {
            use BackendModuleViewTrait {
                hasPageAccess as public;
            }

            public function __construct(protected ConfigurationManagerInterface $configurationManager) {}
        };

        self::assertFalse($subject->hasPageAccess(3));
    }

    /**
     * @param array<string, mixed> $configuration
     * @param int[] $accessiblePages
     */
    private function createSubject(array $configuration, array $accessiblePages): object
    {
        $configurationManager = $this->createMock(ConfigurationManagerInterface::class);
        $configurationManager->method('getConfiguration')
            ->with(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK)
            ->willReturn($configuration);

        return new class ($configurationManager, $accessiblePages) {
            use BackendModuleViewTrait {
                getStoragePages as public;
            }

            /**
             * @param int[] $accessiblePages
             */
            public function __construct(
                protected ConfigurationManagerInterface $configurationManager,
                private readonly array $accessiblePages
            ) {}

            protected function hasPageAccess(int $pageId): bool
            {
                return in_array($pageId, $this->accessiblePages, true);
            }
        };
    }
}
