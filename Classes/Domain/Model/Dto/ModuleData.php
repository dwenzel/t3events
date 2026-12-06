<?php

declare(strict_types=1);

namespace DWenzel\T3events\Domain\Model\Dto;

/**
 * Class ModuleData
 *
 * @package DWenzel\T3events\Domain\Model\Dto
 */
class ModuleData
{
    protected ?DemandInterface $demand = null;

    /**
     * @var array<string, mixed>|null
     */
    protected ?array $overwriteDemand = null;

    /**
     * Get the demand
     */
    public function getDemand(): ?DemandInterface
    {
        return $this->demand;
    }

    /**
     * Sets the demand
     */
    public function setDemand(DemandInterface$demand): void
    {
        $this->demand = $demand;
    }

    /**
     * Sets the overwriteDemand
     *
     * @param array<string, mixed> $overwriteDemand
     */
    public function setOverwriteDemand(array $overwriteDemand): void
    {
        $this->overwriteDemand = $overwriteDemand;
    }

    /**
     * Gets the overwriteDemand
     *
     * @return array<string, mixed>|null
     */
    public function getOverwriteDemand(): ?array
    {
        return $this->overwriteDemand;
    }

    /**
     * Only the filter (overwriteDemand) is stored in the module data of the
     * backend user. The demand is built from it on every request; as object
     * it could not be restored (ModuleDataStorageService only allows this class).
     *
     * @return array{overwriteDemand: array<string, mixed>|null}
     */
    public function __serialize(): array
    {
        return ['overwriteDemand' => $this->overwriteDemand];
    }

    /**
     * Also reads module data stored before, which contained the demand
     *
     * @param array<string, mixed> $data
     */
    public function __unserialize(array $data): void
    {
        $overwriteDemand = $data['overwriteDemand'] ?? $data["\0*\0overwriteDemand"] ?? null;
        $this->overwriteDemand = is_array($overwriteDemand) ? $overwriteDemand : null;
    }
}
