<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Controller;

use DWenzel\T3events\Controller\FilterableControllerTrait;
use DWenzel\T3events\Domain\Repository\AudienceRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;

/**
 * Filter options of the backend modules (settings.*.list.filter.*): an empty
 * value and "all" (the default of the module TypoScript) offer all records,
 * a list of uids offers these records.
 */
class FilterOptionsTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function allRecordsDataProvider(): array
    {
        return [
            'empty' => [''],
            'all' => ['all'],
        ];
    }

    #[Test]
    #[DataProvider('allRecordsDataProvider')]
    public function filterOptionsContainAllRecords(string $value): void
    {
        $result = $this->createStub(QueryResultInterface::class);
        $repository = $this->createMock(AudienceRepository::class);
        $repository->expects(self::once())->method('findAll')->willReturn($result);
        $repository->expects(self::never())->method('findMultipleByUid');

        self::assertSame(['audiences' => $result], $this->subject($repository)->getFilterOptions(['audience' => $value]));
    }

    #[Test]
    public function filterOptionsContainSelectedRecords(): void
    {
        $result = $this->createStub(QueryResultInterface::class);
        $repository = $this->createMock(AudienceRepository::class);
        $repository->expects(self::once())->method('findMultipleByUid')->with('1,3', 'title')->willReturn($result);
        $repository->expects(self::never())->method('findAll');

        self::assertSame(['audiences' => $result], $this->subject($repository)->getFilterOptions(['audience' => '1,3']));
    }

    private function subject(AudienceRepository $repository): object
    {
        return new class ($repository) {
            use FilterableControllerTrait;

            public function __construct(protected AudienceRepository $audienceRepository) {}

            public function translate(string $key, string $extension = 't3events', ?array $arguments = null): string
            {
                return $key;
            }
        };
    }
}
