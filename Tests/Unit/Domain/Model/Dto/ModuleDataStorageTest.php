<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Domain\Model\Dto;

use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Domain\Model\Dto\ModuleData;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The module data is stored serialized in the backend user and restored
 * with unserialize(…, ['allowed_classes' => [ModuleData::class]])
 * (ModuleDataStorageService). The filter must survive this.
 */
class ModuleDataStorageTest extends TestCase
{
    #[Test]
    public function filterIsRestoredWithDemand(): void
    {
        $moduleData = new ModuleData();
        $moduleData->setDemand(new EventDemand());
        $moduleData->setOverwriteDemand(['period' => 'pastOnly', 'genre' => '3']);

        $restored = $this->restore(serialize($moduleData));

        self::assertSame(['period' => 'pastOnly', 'genre' => '3'], $restored->getOverwriteDemand());
        self::assertNull($restored->getDemand());
    }

    #[Test]
    public function filterIsRestoredFromModuleDataStoredBefore(): void
    {
        // format up to 3.0.2: the properties including the demand object
        $overwriteDemand = serialize(['period' => 'futureOnly']);
        $demand = serialize(new EventDemand());
        $stored = 'O:' . strlen(ModuleData::class) . ':"' . ModuleData::class . '":2:{'
            . serialize("\0*\0demand") . $demand
            . serialize("\0*\0overwriteDemand") . $overwriteDemand
            . '}';

        $restored = $this->restore($stored);

        self::assertSame(['period' => 'futureOnly'], $restored->getOverwriteDemand());
        self::assertNull($restored->getDemand());
    }

    #[Test]
    public function emptyModuleDataIsRestored(): void
    {
        $restored = $this->restore(serialize(new ModuleData()));

        self::assertNull($restored->getOverwriteDemand());
    }

    private function restore(string $stored): ModuleData
    {
        $restored = unserialize($stored, ['allowed_classes' => [ModuleData::class]]);
        self::assertInstanceOf(ModuleData::class, $restored);

        return $restored;
    }
}
