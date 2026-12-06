<?php
namespace DWenzel\T3events\Domain\Repository;

/***************************************************************
 * Copyright notice
 * (c) 2012 Dirk Wenzel <wenzel@webfox01.de>, Agentur Webfox
 * Michael Kasten <kasten@webfox01.de>, Agentur Webfox
 * All rights reserved
 * This script is part of the TYPO3 project. The TYPO3 project is
 * free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 * The GNU General Public License can be found at
 * http://www.gnu.org/copyleft/gpl.html.
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/
use TYPO3\CMS\Extbase\DomainObject\DomainObjectInterface;
use TYPO3\CMS\Extbase\Persistence\Generic\Qom\ConstraintInterface;
use DWenzel\T3events\Domain\Model\Dto\EventDemand;
use TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use DWenzel\T3events\Domain\Model\Dto\DemandInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use DWenzel\T3events\Utility\SettingsInterface as SI;

/**
 * @package t3events
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 */
class EventRepository extends AbstractDemandedRepository implements
    PeriodConstraintRepositoryInterface,
    LocationConstraintRepositoryInterface,
    AudienceConstraintRepositoryInterface,
    StatusConstraintRepositoryInterface
{
    use PeriodConstraintRepositoryTrait, LocationConstraintRepositoryTrait,
        AudienceConstraintRepositoryTrait, StatusConstraintRepositoryTrait;

    /**
     * Create category constraints from demand
     *
     * @param QueryInterface<DomainObjectInterface> $query
     * @return array<ConstraintInterface>
     * @throws InvalidQueryException
     */
    public function createCategoryConstraints(QueryInterface $query, EventDemand $demand): array
    {
        // gather OR constraints (categories)
        $categoryConstraints = [];

        // genre
        if ($demand->getGenre()) {
            $genres = GeneralUtility::intExplode(',', $demand->getGenre());
            foreach ($genres as $genre) {
                $categoryConstraints[] = $query->contains(SI::LEGACY_KEY_GENRE, $genre);
            }
        }
        // venue
        if ($demand->getVenue()) {
            $venues = GeneralUtility::intExplode(',', $demand->getVenue());
            foreach ($venues as $venue) {
                $categoryConstraints[] = $query->contains('venue', $venue);
            }
        }
        // event type
        if ($demand->getEventType()) {
            $eventTypes = GeneralUtility::intExplode(',', $demand->getEventType());
            foreach ($eventTypes as $eventType) {
                $categoryConstraints[] = $query->equals('eventType.uid', $eventType);
            }
        }

        if ($demand->getCategories()) {
            $categories = GeneralUtility::intExplode(',', $demand->getCategories());
            foreach ($categories as $category) {
                $categoryConstraints[] = $query->contains('categories', $category);
            }
        }
        return $categoryConstraints;
    }

    /**
     * Returns an array of constraints created from a given demand object.
     *
     * @param QueryInterface<DomainObjectInterface> $query
     * @return array<ConstraintInterface>
     */
    public function createConstraintsFromDemand(QueryInterface $query, DemandInterface $demand): array
    {
        /** @var EventDemand $demand */
        $constraints = [];
        if ((bool) $periodConstraints = $this->createPeriodConstraints($query, $demand)) {
            $this->combineConstraints($query, $constraints, $periodConstraints, 'AND');
        }
        if ((bool) $categoryConstraints = $this->createCategoryConstraints($query, $demand)) {
            $this->combineConstraints($query, $constraints, $categoryConstraints, $demand->getCategoryConjunction());
        }
        if ((bool) $searchConstraints = $this->createSearchConstraints($query, $demand)) {
            $this->combineConstraints($query, $constraints, $searchConstraints, 'OR');
        }
        if ((bool) $locationConstraints = $this->createLocationConstraints($query, $demand)) {
            $this->combineConstraints($query, $constraints, $locationConstraints, 'AND');
        }
        if ((bool) $audienceConstraints = $this->createAudienceConstraints($query, $demand)) {
            $this->combineConstraints($query, $constraints, $audienceConstraints, 'AND');
        }
        // Constraints on performances.status: the event matches if one of its
        // performances has (or, if excluded, has not) one of the statuses.
        if ((bool) $statusConstraints = $this->createStatusConstraints($query, $demand)) {
            $this->combineConstraints(
                $query,
                $constraints,
                $statusConstraints,
                $demand->isExcludeSelectedStatuses() ? 'NOTOR' : 'OR'
            );
        }

        return $constraints;
    }
}
