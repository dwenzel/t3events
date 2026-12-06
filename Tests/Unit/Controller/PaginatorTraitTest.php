<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller;

use DWenzel\T3events\Controller\PaginatorTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Core\Pagination\PaginatorInterface;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\Generic\Query;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Paginator of the event and performance lists: "Items count (max)"
 * (settings.maxItems) limits the paginated list, without it the default
 * limit of the demand does not limit the list.
 */
class PaginatorTraitTest extends TestCase
{
    #[Test]
    public function paginatorPaginatesLimitedResultIfMaxItemsIsSet(): void
    {
        $records = $this->createMock(QueryResultInterface::class);
        $records->expects(self::once())->method('toArray')->willReturn([new \stdClass(), new \stdClass(), new \stdClass()]);
        $records->expects(self::never())->method('getQuery');

        $paginator = $this->subject()->paginate($records, ['maxItems' => '3'], 2, 2);

        self::assertInstanceOf(ArrayPaginator::class, $paginator);
        self::assertSame(2, $paginator->getNumberOfPages());
        self::assertSame(2, $paginator->getCurrentPageNumber());
        self::assertCount(1, $paginator->getPaginatedItems());
    }

    #[Test]
    public function paginatorRemovesLimitOfQueryIfMaxItemsIsNotSet(): void
    {
        $pageQuery = $this->createStub(Query::class);
        $pageQuery->method('setLimit')->willReturnSelf();
        $pageQuery->method('setOffset')->willReturnSelf();
        $pageQuery->method('execute')->willReturn($this->createStub(QueryResultInterface::class));
        $unlimitedRecords = $this->createStub(QueryResultInterface::class);
        $unlimitedRecords->method('count')->willReturn(1500);
        $unlimitedRecords->method('getQuery')->willReturn($pageQuery);
        $query = $this->createMock(Query::class);
        $query->expects(self::once())->method('unsetLimit')->willReturnSelf();
        $query->expects(self::once())->method('execute')->willReturn($unlimitedRecords);
        $records = $this->createMock(QueryResultInterface::class);
        $records->method('getQuery')->willReturn($query);
        $records->expects(self::never())->method('toArray');

        $paginator = $this->subject()->paginate($records, ['maxItems' => ''], 1, 10);

        self::assertInstanceOf(QueryResultPaginator::class, $paginator);
        self::assertSame(150, $paginator->getNumberOfPages());
    }

    #[Test]
    public function paginatorStartsOnFirstPageForInvalidPageNumber(): void
    {
        $records = $this->createStub(QueryResultInterface::class);
        $records->method('toArray')->willReturn([new \stdClass()]);

        $paginator = $this->subject()->paginate($records, ['maxItems' => 5], 0, 10);

        self::assertSame(1, $paginator->getCurrentPageNumber());
    }

    private function subject(): object
    {
        return new class () {
            use PaginatorTrait;

            /**
             * @param QueryResultInterface<int, object> $records
             * @param array<string, mixed> $settings
             */
            public function paginate(QueryResultInterface $records, array $settings, int $currentPage, int $itemsPerPage): PaginatorInterface
            {
                return $this->createPaginator($records, $settings, $currentPage, $itemsPerPage);
            }
        };
    }
}
