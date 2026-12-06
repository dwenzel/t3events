<?php
namespace DWenzel\T3events\Domain\Model\Dto;

/**
 * This file is part of the TYPO3 CMS project.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

/**
 * EventDemand
 * Demand object for querying events
 */
class EventDemand extends AbstractDemand implements
    DemandInterface,
    PeriodAwareDemandInterface,
    SearchAwareDemandInterface,
    AudienceAwareDemandInterface,
    OrderAwareDemandInterface,
    StatusAwareDemandInterface
{
    use PeriodAwareDemandTrait, SearchAwareDemandTrait,
        AudienceAwareDemandTrait, OrderAwareDemandTrait, StatusAwareDemandTrait;

    const START_DATE_FIELD = 'performances.date';
    const END_DATE_FIELD = 'performances.endDate';
    const AUDIENCE_FIELD = 'audience';
    const STATUS_FIELD = 'performances.status';

    /**
     * Status of the performances: an event matches if one of its performances does.
     */
    public function getStatusField(): string
    {
        return static::STATUS_FIELD;
    }

    /**
     * Genre
     */
    protected ?string $genre = null;

    /**
     * Venue
     */
    protected ?string $venue = null;

    /**
     * Event Type
     */
    protected ?string $eventType = null;

    /**
     * Categories
     */
    protected ?string $categories = null;

    /**
     * Category Conjunction
     */
    protected ?string $categoryConjunction = null;

    /**
     * Returns the genre
     */
    public function getGenre(): ?string
    {
        return $this->genre;
    }

    /**
     * Sets the genre
     */
    public function setGenre(?string $genre): void
    {
        $this->genre = $genre;
    }

    /**
     * Returns the venue
     */
    public function getVenue(): ?string
    {
        return $this->venue;
    }

    /**
     * Sets the venue
     */
    public function setVenue(?string $venue): void
    {
        $this->venue = $venue;
    }

    /**
     * Returns the Event Type
     */
    public function getEventType(): ?string
    {
        return $this->eventType;
    }

    /**
     * Set event type
     */
    public function setEventType(?string $eventType): void
    {
        $this->eventType = $eventType;
    }

    /**
     * Returns the Category Conjunction
     */
    public function getCategoryConjunction(): ?string
    {
        return $this->categoryConjunction;
    }

    /**
     * Set Category Conjunction
     */
    public function setCategoryConjunction(?string $categoryConjunction): void
    {
        $this->categoryConjunction = $categoryConjunction;
    }

    /**
     * Gets the start date field
     */
    public function getStartDateField(): string
    {
        return static::START_DATE_FIELD;
    }

    /**
     * Gets the endDate field
     */
    public function getEndDateField(): string
    {
        return static::END_DATE_FIELD;
    }

    /**
     * Returns the categories
     */
    public function getCategories(): ?string
    {
        return $this->categories;
    }

    /**
     * Sets the categories
     */
    public function setCategories(?string $categories): void
    {
        $this->categories = $categories;
    }

    public function getAudienceField(): string
    {
        return static::AUDIENCE_FIELD;
    }
}
