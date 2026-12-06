..  _templates:

=========
Templates
=========

The default templates are plain HTML without styling. They show all fields
and serve as a starting point for your own templates.

Overriding templates
====================

Add your own paths with a higher key. Files that are not found in your path
are taken from t3events:

..  code-block:: typoscript

    plugin.tx_t3events.view {
        templateRootPaths.20 = EXT:my_sitepackage/Resources/Private/Templates/Events/
        partialRootPaths.20 = EXT:my_sitepackage/Resources/Private/Partials/Events/
        layoutRootPaths.20 = EXT:my_sitepackage/Resources/Private/Layouts/Events/
    }

Templates and variables
=======================

..  list-table::
    :header-rows: 1
    :widths: 32 23 45

    *   -   Template
        -   Action
        -   Variables
    *   -   ``Event/List.html``
        -   event list
        -   ``events``, ``demand``, ``settings``, ``overwriteDemand``,
            ``data`` (the content element), and ``paginator``,
            ``pagination`` if the list is paginated
    *   -   ``Event/Show.html``
        -   event detail
        -   ``event``, ``settings``
    *   -   ``Performance/List.html``
        -   performance list
        -   ``performances``, ``demand``, ``settings``, ``overwriteDemand``,
            ``data``, variables added by listeners of
            ``PerformanceListActionEvent``
    *   -   ``Performance/Show.html``
        -   performance detail
        -   ``performance``, ``settings``
    *   -   ``Event/QuickMenu.html``, ``Performance/QuickMenu.html``
        -   quick menu of the combined plugin *Events*
        -   ``genres``, ``venues``, ``eventTypes``, ``settings``,
            ``overwriteDemand``; for performances also ``filterOptions``
    *   -   ``Event/List.ical``, ``Event/Show.ical``,
            ``Performance/List.ical``, ``Performance/Show.ical``
        -   iCalendar output
        -   see `iCalendar downloads`_

``Event/List.html`` contains the sort form for visitors
(``settings.event.list.showSortBy``), the page browser and debug output
(``settings.debug.*``).

The templates ``TicketClass/*``, ``Venue/*`` and
``ViewHelpers/Widget/Paginate/Index.html`` are not used by any plugin.

Main partials:

``Event/ListItem.html``
    An event in the list: image, crucial status, headline with link to the
    detail page, subtitle, number of locations and date range.

``Event/SingleItem.html``
    The detail view of an event with its performances (``Performance/Item``),
    location, organizer and related events.

``Performance/ListItem.html``, ``Performance/ListItemShort.html``
    A performance in the list and in the short list (template layout ``2``).

``Performance/Properties.html``
    The fields of a performance in its detail view.

``Common/Filter.html``
    Form of the quick menu (search term, genre, venue, event type).

..  _icalendar:

iCalendar downloads
===================

The page types 1481289579 (``pagePerformanceICS``) and 1481289580
(``pageEventICS``) of the static template render the plugins *Performances:
List* and *Events: List* with the format ``ical`` (templates ``*.ical``) and
send the result as file ``Event.ics``. A link to the detail view with the
page type downloads one event or performance:

..  code-block:: html

    <f:link.action action="show" controller="Event" pluginName="EventList"
        arguments="{event: event}" pageType="1481289580">
        Add to calendar
    </f:link.action>

For a performance use ``controller="Performance"``,
``pluginName="PerformanceList"``, ``arguments="{performance: performance}"``
and ``pageType="1481289579"``. No default template links to the page types.

Limitations:

*   The entries have no stable UID and use the time zone
    ``Europe/Berlin``; the setting ``settings.icalEmail`` used in the UID is
    not defined.
*   Links that set ``controller`` and ``action`` in the namespace
    ``tx_t3events_events`` of the combined plugin do not reach the page
    types.

Up to 3.0.2 the page types called the combined plugin *Events* with
``switchableControllerActions``, which TYPO3 12 no longer supports, and
rendered the HTML event list
(`#217 <https://github.com/dwenzel/t3events/issues/217>`__).

ViewHelpers
===========

The templates use the ViewHelpers of t3events with the namespace
``{namespace ts=DWenzel\T3events\ViewHelpers}``, see
:ref:`developer-viewhelpers`.
