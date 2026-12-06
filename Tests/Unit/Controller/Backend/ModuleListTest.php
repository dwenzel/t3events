<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller\Backend;

use DWenzel\T3events\Controller\Backend\ModuleListTrait;
use DWenzel\T3events\Controller\SettingsUtilityTrait;
use DWenzel\T3events\Utility\SettingsUtility;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Page browser and CSV download of the lists in the backend modules
 */
class ModuleListTest extends TestCase
{
    #[Test]
    public function paginationVariablesSplitTheQueryResult(): void
    {
        $query = $this->createMock(QueryInterface::class);
        $query->method('setLimit')->willReturnSelf();
        $query->method('setOffset')->willReturnSelf();
        $query->expects(self::atLeastOnce())->method('setLimit')->with(2);
        $query->expects(self::atLeastOnce())->method('setOffset')->with(2);
        $query->method('execute')->willReturn($this->createStub(QueryResultInterface::class));
        $records = $this->createStub(QueryResultInterface::class);
        $records->method('getQuery')->willReturn($query);
        $records->method('count')->willReturn(5);

        $variables = $this->subject()->paginationVariables($records, ['itemsPerPage' => '2'], 2);

        self::assertInstanceOf(QueryResultPaginator::class, $variables['paginator']);
        self::assertInstanceOf(SimplePagination::class, $variables['pagination']);
        self::assertSame(2, $variables['paginator']->getCurrentPageNumber());
        self::assertSame(3, $variables['paginator']->getNumberOfPages());
    }

    #[Test]
    public function paginationVariablesAreEmptyWithoutItemsPerPage(): void
    {
        $records = $this->createStub(QueryResultInterface::class);

        self::assertSame([], $this->subject()->paginationVariables($records, ['itemsPerPage' => '0'], 1));
    }

    #[Test]
    public function paginationVariablesAreEmptyWithoutSetting(): void
    {
        $records = $this->createStub(QueryResultInterface::class);

        self::assertSame([], $this->subject()->paginationVariables($records, [], 1));
    }

    #[Test]
    public function paginationVariablesAreEmptyWithoutQueryResult(): void
    {
        self::assertSame([], $this->subject()->paginationVariables([], ['itemsPerPage' => '2'], 1));
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function firstPageDataProvider(): array
    {
        return [
            'empty' => ['', 0],
            'one page' => ['12', 12],
            'list' => ['7,8,9', 7],
        ];
    }

    #[Test]
    #[DataProvider('firstPageDataProvider')]
    public function firstPageIsTheFirstOfTheList(string $pages, int $expected): void
    {
        self::assertSame($expected, $this->subject()->firstPage($pages));
    }

    /**
     * @return array<string, array{string|int|float|bool|null, string}>
     */
    public static function csvValueDataProvider(): array
    {
        return [
            'text' => ['Jazz night', 'Jazz night'],
            'null' => [null, ''],
            'integer' => [42, '42'],
            'negative number' => ['-3.5', '-3.5'],
            'date' => ['2026-12-06', '2026-12-06'],
            'formula' => ['=1+1', "'=1+1"],
            'plus' => ['+49 69 123', "'+49 69 123"],
            'minus' => ['-cmd', "'-cmd"],
            'at' => ['@SUM(A1)', "'@SUM(A1)"],
            'tab' => ["\t=1", "'\t=1"],
        ];
    }

    #[Test]
    #[DataProvider('csvValueDataProvider')]
    public function csvValuesAreNotReadAsFormula(string|int|float|bool|null $value, string $expected): void
    {
        self::assertSame($expected, $this->subject()->csvValue($value));
    }

    #[Test]
    public function csvResponseIsADownload(): void
    {
        $response = $this->subject()->csvResponse(
            'events 2026/12.csv',
            ['uid', 'Title'],
            [[1, 'Alpha; "jazz"'], [2, '=HYPERLINK("x")']]
        );

        self::assertSame('text/csv; charset=utf-8', $response->getHeaderLine('Content-Type'));
        self::assertSame('attachment; filename="events_2026_12.csv"', $response->getHeaderLine('Content-Disposition'));
        self::assertSame(
            "\xEF\xBB\xBF" . "uid;Title\n" . "1;\"Alpha; \"\"jazz\"\"\"\n" . "2;\"'=HYPERLINK(\"\"x\"\")\"\n",
            (string)$response->getBody()
        );
    }

    #[Test]
    public function downloadUsesTheSettingsOfTheList(): void
    {
        $settingsUtility = $this->createStub(SettingsUtility::class);
        $settingsUtility->method('getControllerKey')->willReturn('event');
        $subject = new class ($settingsUtility) {
            use SettingsUtilityTrait;

            public function __construct(SettingsUtility $settingsUtility)
            {
                $this->settingsUtility = $settingsUtility;
                $this->actionMethodName = 'downloadAction';
                $this->settings = [
                    'event' => [
                        'list' => ['itemsPerPage' => 25, 'filter' => ['periods' => 'futureOnly']],
                        'download' => ['itemsPerPage' => 99],
                    ],
                ];
            }
        };

        $settings = $subject->mergeSettings();

        self::assertSame(25, $settings['itemsPerPage']);
        self::assertSame(['periods' => 'futureOnly'], $settings['filter']);
    }

    private function subject(): object
    {
        return new class () {
            use ModuleListTrait;

            /**
             * @param QueryResultInterface<int, \TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface>|array<mixed> $records
             * @param array<string, mixed> $settings
             * @return array<string, mixed>
             */
            public function paginationVariables(QueryResultInterface|array $records, array $settings, int $currentPage): array
            {
                return $this->getPaginationVariables($records, $settings, $currentPage);
            }

            public function firstPage(string $pages): int
            {
                return $this->getFirstPage($pages);
            }

            public function csvValue(string|int|float|bool|null $value): string
            {
                return $this->getCsvValue($value);
            }

            /**
             * @param list<string> $header
             * @param iterable<array<int, scalar|null>> $rows
             */
            public function csvResponse(string $fileName, array $header, iterable $rows): ResponseInterface
            {
                return $this->createCsvResponse($fileName, $header, $rows);
            }
        };
    }
}
