<?php
namespace DWenzel\T3events\Domain\Factory\Dto;

use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use DWenzel\T3events\Domain\Model\Dto\PeriodAwareDemandInterface;

/***************************************************************
 *  Copyright notice
 *  (c) 2016 Dirk Wenzel <dirk.wenzel@cps-it.de>
 *  All rights reserved
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use DWenzel\T3events\Utility\SettingsInterface as SI;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Class EventDemandFactory
 * Creates EventDemand objects
 *
 * @package DWenzel\T3events\Domain\Factory\Dto
 */
class EventDemandFactory extends AbstractDemandFactory implements DemandFactoryInterface
{
    use PeriodAwareDemandFactoryTrait;
    /**
     * Class name of the object created by this factory.
     */
    const DEMAND_CLASS = EventDemand::class;

    /**
     * Properties which should be mapped when settings
     * are applied to demand object
     *
     * @var array<string, string>
     */
    protected static array $mappedProperties = [
        SI::GENRES => SI::LEGACY_KEY_GENRE,
        SI::VENUES => 'venue',
        SI::EVENT_TYPES => 'eventType',
        'maxItems' => 'limit'
    ];

    /**
     * Composite properties which can not set directly
     * but have to be composed from various settings or
     * require any special logic before setting
     *
     * @var list<string>
     */
    protected static array $compositeProperties = [
        'periodType',
        'periodStart',
        'periodEndDate',
        'periodDuration',
        'search'
    ];

    /**
     * Creates a demand object from settings
     *
     * @param array<string, mixed> $settings
     */
    public function createFromSettings(array $settings): DemandInterface
    {
        /** @var EventDemand $demand */
        $demand = GeneralUtility::makeInstance(EventDemand::class);

        if (isset($settings['order']) && is_string($settings['order'])) {
            $settings['order'] = $this->mapOrderFields($settings['order']);
        }

        if ($demand instanceof PeriodAwareDemandInterface) {
            $this->setPeriodConstraints($demand, $settings);
        }
        $this->applySettings($demand, $settings);

        return $demand;
    }

    /**
     * The plugin form is shared with the performance list and offers fields of
     * the performance (e.g. "event.headline" for the option "Title"). For the
     * event list these are fields of the event itself.
     */
    protected function mapOrderFields(string $order): string
    {
        $orderings = GeneralUtility::trimExplode(',', $order, true);
        foreach ($orderings as &$ordering) {
            if (str_starts_with($ordering, 'event.')) {
                $ordering = substr($ordering, strlen('event.'));
            }
        }

        return implode(',', $orderings);
    }
}
