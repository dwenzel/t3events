<?php

namespace DWenzel\T3events\Tests\Unit\Resources;

use PHPUnit\Framework\TestCase;

/**
 * The event list renders the assigned events. The paginate branch looped
 * over the unassigned variable {event}, and settings.event.list.paginate is
 * always set by the static template, so the list stayed empty.
 */
class EventListTemplateTest extends TestCase
{
    private const TEMPLATE = __DIR__ . '/../../../Resources/Private/Templates/Event/List.html';

    /**
     * @test
     */
    public function eventListIteratesOverAssignedEvents(): void
    {
        $template = (string)file_get_contents(self::TEMPLATE);

        self::assertStringContainsString('<f:for each="{events}" as="event">', $template);
        self::assertStringNotContainsString('each="{event}"', $template);
    }
}
