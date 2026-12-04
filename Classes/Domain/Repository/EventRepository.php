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
     * All constraints of the classification in one list.
     *
     * @deprecated since 4.0.x, will be removed in 5.0. The conjunction applies
     *             per group, use createClassificationConstraints().
     * @param QueryInterface<DomainObjectInterface> $query
     * @return array<ConstraintInterface>
     * @throws InvalidQueryException
     */
    public function createCategoryConstraints(QueryInterface $query, EventDemand $demand): array
    {
        $constraints = [];
        foreach ($this->createClassificationConstraints($query, $demand) as $group) {
            array_push($constraints, ...$group);
        }

        return $constraints;
    }

    /**
     * Constraints of the classification (genres, venues, event types,
     * categories) as one group per field. The conjunction of the demand
     * applies within each group; the groups are combined with AND (like
     * PerformanceRepository).
     *
     * @param QueryInterface<DomainObjectInterface> $query
     * @return array<string, array<ConstraintInterface>> field => constraints
     * @throws InvalidQueryException
     */
    public function createClassificationConstraints(QueryInterface $query, EventDemand $demand): array
    {
        $groups = [];
        if ($demand->getGenre()) {
            foreach (GeneralUtility::intExplode(',', $demand->getGenre(), true) as $genre) {
                $groups[SI::LEGACY_KEY_GENRE][] = $query->contains(SI::LEGACY_KEY_GENRE, $genre);
            }
        }
        if ($demand->getVenue()) {
            foreach (GeneralUtility::intExplode(',', $demand->getVenue(), true) as $venue) {
                $groups['venue'][] = $query->contains('venue', $venue);
            }
        }
        if ($demand->getEventType()) {
            foreach (GeneralUtility::intExplode(',', $demand->getEventType(), true) as $eventType) {
                $groups['eventType'][] = $query->equals('eventType.uid', $eventType);
            }
        }
        if ($demand->getCategories()) {
            foreach (GeneralUtility::intExplode(',', $demand->getCategories(), true) as $category) {
                $groups['categories'][] = $query->contains('categories', $category);
            }
        }

        return $groups;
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
        foreach ($this->createClassificationConstraints($query, $demand) as $classificationConstraints) {
            $this->combineConstraints($query, $constraints, $classificationConstraints, $demand->getCategoryConjunction());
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
