<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Controller\Backend;

use DWenzel\T3events\Controller\Backend\BackendModuleViewTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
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
}
