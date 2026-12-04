<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\Test;

class RecordsOnStandardPagesAllowedTest extends AbstractRecordsOnStandardPagesTestCase
{
    protected array $configurationToUseInTestInstance = [
        'EXTENSIONS' => [
            't3events' => ['allowRecordsOnStandardPages' => '1'],
        ],
    ];

    #[Test]
    public function recordsAreAllowedOnStandardPagesWithExtensionSetting(): void
    {
        $errors = $this->createEventOnStandardPage();

        self::assertSame([], $errors);
        self::assertSame(1, $this->countEvents());
    }

    #[Test]
    public function allTablesOfThePreviousVersionAreAllowed(): void
    {
        $tables = [
            'audience', 'company', 'event', 'eventlocation', 'eventtype', 'genre', 'notification',
            'organizer', 'performancestatus', 'performance', 'task', 'venue', 'ticketclass',
        ];
        foreach ($tables as $table) {
            self::assertTrue(
                $GLOBALS['TCA']['tx_t3events_domain_model_' . $table]['ctrl']['security']['ignorePageTypeRestriction'] ?? false,
                $table
            );
        }
    }
}
