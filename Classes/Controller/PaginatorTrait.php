<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller;

use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Core\Pagination\PaginatorInterface;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\Generic\Query;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Paginator of the event and performance lists.
 *
 * The query paginator replaces the limit of the query by the items per page
 * and counts at most up to that limit. Therefore:
 * - with "Items count (max)" (settings.maxItems) the limited result is paginated,
 * - without it the list is not limited by the default limit of the demand.
 */
trait PaginatorTrait
{
    /**
     * @template T of object
     * @param QueryResultInterface<int, T> $records
     * @param array<string, mixed> $settings
     */
    protected function createPaginator(QueryResultInterface $records, array $settings, int $currentPage, int $itemsPerPage): PaginatorInterface
    {
        $currentPage = max(1, $currentPage);
        if (!empty($settings['maxItems'])) {
            return new ArrayPaginator($records->toArray(), $currentPage, $itemsPerPage);
        }

        $query = $records->getQuery();
        if ($query instanceof Query) {
            $query->unsetLimit();
            $records = $query->execute();
        }

        return new QueryResultPaginator($records, $currentPage, $itemsPerPage);
    }
}
