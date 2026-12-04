<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\Test;

/**
 * By default t3events records can only be stored in folders.
 */
class RecordsOnStandardPagesTest extends AbstractRecordsOnStandardPagesTestCase
{
    #[Test]
    public function recordsAreNotAllowedOnStandardPagesByDefault(): void
    {
        $errors = $this->createEventOnStandardPage();

        self::assertNotSame([], $errors);
        self::assertSame(0, $this->countEvents());
    }
}
