<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller\Backend;

use DWenzel\T3events\Controller\Backend\BackendModuleViewTrait;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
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
     * @return array<string, array{mixed, int[], string}>
     */
    public static function storagePagesDataProvider(): array
    {
        return [
            'no page' => [0, [3], ''],
            'page with access' => [3, [3], '3'],
            'page without access' => [3, [], ''],
            'subpage without access' => ['3,4,5', [3, 5], '3,5'],
            'page without access, subpage with access' => ['3,4', [4], '4'],
            'empty, zero and duplicate values' => ['3,,0,3', [3], '3'],
            'unresolved stdWrap' => [['field' => 'uid'], [3], ''],
        ];
    }

    /**
     * @param int[] $accessiblePages
     */
    #[Test]
    #[DataProvider('storagePagesDataProvider')]
    public function getStoragePagesReturnsOnlyAccessiblePages(mixed $storagePid, array $accessiblePages, string $expected): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => $storagePid]], $accessiblePages, false);

        self::assertSame($expected, $subject->getStoragePages());
    }

    #[Test]
    public function restrictDemandToAccessiblePagesDoesNotRestrictAdmins(): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => 3]], [], true);
        $demand = $this->createMock(EventDemand::class);
        $demand->expects(self::never())->method('setStoragePages');

        self::assertTrue($subject->restrictDemandToAccessiblePages($demand));
    }

    #[Test]
    public function restrictDemandToAccessiblePagesSetsAccessiblePagesOnDemand(): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => '3,4,5']], [3, 5], false);
        $demand = $this->createMock(EventDemand::class);
        $demand->expects(self::once())->method('setStoragePages')->with('3,5');

        self::assertTrue($subject->restrictDemandToAccessiblePages($demand));
    }

    #[Test]
    public function restrictDemandToAccessiblePagesReturnsFalseWithoutAccessiblePages(): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => 3]], [], false);
        $demand = $this->createMock(EventDemand::class);
        $demand->expects(self::once())->method('setStoragePages')->with('');

        self::assertFalse($subject->restrictDemandToAccessiblePages($demand));
    }

    #[Test]
    public function restrictDemandToAccessiblePagesReturnsFalseForDemandWithoutStoragePages(): void
    {
        $subject = $this->createSubject(['persistence' => ['storagePid' => 3]], [3], false);

        self::assertFalse($subject->restrictDemandToAccessiblePages($this->createMock(DemandInterface::class)));
    }

    #[Test]
    public function accessChecksFailWithoutBackendUser(): void
    {
        unset($GLOBALS['BE_USER']);
        $subject = new class ($this->createMock(ConfigurationManagerInterface::class)) {
            use BackendModuleViewTrait {
                hasPageAccess as public;
                isAdminUser as public;
            }

            public function __construct(protected ConfigurationManagerInterface $configurationManager) {}
        };

        self::assertFalse($subject->hasPageAccess(3));
        self::assertFalse($subject->isAdminUser());
    }

    /**
     * @param array<string, mixed> $configuration
     * @param int[] $accessiblePages
     */
    private function createSubject(array $configuration, array $accessiblePages, bool $isAdmin): object
    {
        $configurationManager = $this->createMock(ConfigurationManagerInterface::class);
        $configurationManager->method('getConfiguration')
            ->with(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK)
            ->willReturn($configuration);

        return new class ($configurationManager, $accessiblePages, $isAdmin) {
            use BackendModuleViewTrait {
                getStoragePages as public;
                restrictDemandToAccessiblePages as public;
            }

            /**
             * @param int[] $accessiblePages
             */
            public function __construct(
                protected ConfigurationManagerInterface $configurationManager,
                private readonly array $accessiblePages,
                private readonly bool $isAdmin
            ) {}

            protected function hasPageAccess(int $pageId): bool
            {
                return in_array($pageId, $this->accessiblePages, true);
            }

            protected function isAdminUser(): bool
            {
                return $this->isAdmin;
            }
        };
    }
}
