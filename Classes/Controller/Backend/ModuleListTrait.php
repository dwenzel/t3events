<?php

declare(strict_types=1);

namespace DWenzel\T3events\Controller\Backend;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\Response;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Page browser and CSV download of the lists in the backend modules.
 *
 * Settings (module.tx_t3events.settings.<event|schedule>.list):
 * - itemsPerPage: records per page of the list (25 in the module TypoScript;
 *   0 or not set: no page browser)
 */
trait ModuleListTrait
{
    /**
     * Template variables `paginator` and `pagination` for the page browser
     * (partial Backend/Pagination). Empty if there is nothing to split.
     *
     * @param QueryResultInterface<int, \TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface>|array<mixed> $records
     * @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    protected function getPaginationVariables(QueryResultInterface|array $records, array $settings, int $currentPage): array
    {
        $itemsPerPage = (int)($settings['itemsPerPage'] ?? 0);
        if (!$records instanceof QueryResultInterface || $itemsPerPage <= 0) {
            return [];
        }
        $paginator = new QueryResultPaginator($records, max(1, $currentPage), $itemsPerPage);

        return [
            'paginator' => $paginator,
            'pagination' => new SimplePagination($paginator),
        ];
    }

    /**
     * First page of a comma separated list of storage pages, 0 if there is none.
     */
    protected function getFirstPage(string $pages): int
    {
        return GeneralUtility::intExplode(',', $pages, true)[0] ?? 0;
    }

    /**
     * CSV file (UTF-8 with byte order mark, separator ";") as download.
     *
     * @param list<string> $header
     * @param iterable<array<int, scalar|null>> $rows
     */
    protected function createCsvResponse(string $fileName, array $header, iterable $rows): ResponseInterface
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new \RuntimeException('Could not open a temporary stream for the CSV download', 1765036800);
        }
        fwrite($stream, "\xEF\xBB\xBF");
        fputcsv($stream, $header, ';', '"', '');
        foreach ($rows as $row) {
            fputcsv($stream, array_map($this->getCsvValue(...), $row), ';', '"', '');
        }
        rewind($stream);
        $content = (string)stream_get_contents($stream);
        fclose($stream);

        $fileName = (string)preg_replace('/[^A-Za-z0-9_.-]/', '_', $fileName);
        $response = new Response();
        $response->getBody()->write($content);

        return $response
            ->withHeader('Content-Type', 'text/csv; charset=utf-8')
            ->withHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->withHeader('Cache-Control', 'no-store');
    }

    /**
     * Text which a spreadsheet would read as formula (=, +, -, @, tab, carriage
     * return at the start) is prefixed with an apostrophe. Numbers stay as they are.
     */
    protected function getCsvValue(string|int|float|bool|null $value): string
    {
        $value = (string)$value;
        if ($value !== '' && !is_numeric($value) && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
