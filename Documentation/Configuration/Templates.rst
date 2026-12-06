..  _templates:

=========
Templates
=========

The default templates are simple examples with little markup. Together they
render every field of the records with a label from
``Resources/Private/Language/locallang.xlf``, so you can see what is
available and copy from them. They contain no inline styles; a small CSS file
(see :ref:`typoscript`) only affects elements inside ``.tx-t3events``.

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
            ``data`` (the content element), ``paginator``, ``pagination``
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
    *   -   ``Event/Show.ical``, ``Performance/Show.ical``
        -   iCalendar download of a detail view
        -   as the detail view, and ``iCalendarDomain`` (host name for the
            UID of the entries)

Partials:

``Event/ListItem.html``
    An event in the list: first image (or ``settings.event.list.dummyImage``),
    headline with link to the detail page, subtitle, teaser and the dates.
    With several performances: date range, number of event locations and the
    status of the performance with the lowest priority number.

``Event/SingleItem.html``
    The detail view of an event: headline, subtitle, teaser, images,
    description, classification, content elements, performances
    (``Performance/Item``), files, related events and related performances.

``Event/Classification.html``
    Event type, genres, venues, audiences (with description), categories,
    keywords, organizer, *New until* and *Archive date*.

``Performance/Item.html``
    All fields of a performance: dates, times, event location
    (``EventLocation/Item``), status, status information, provider type and
    links, images, ticket classes (``TicketClass/List``) and seating plan.
    Used by the event detail view and the performance detail view.

``Performance/ListItem.html``, ``Performance/ListItemShort.html``
    A performance in the list and in the short list (template layout ``2``).
    The plugin *Performance list* also links to the detail view of the
    performance.

``EventLocation/Item.html``
    Name, address, country, website, details, coordinates and image.

``TicketClass/List.html``
    Color, title, type and price of the ticket classes, the hint about the
    advance booking fee (field *No Handling Fee*) and the price notice.

``Organizer/Item.html``, ``Common/LinkedTitle.html``
    A title, linked if the record has a link.

``Common/Images.html``, ``Common/Files.html``
    Images with title, alternative text, description and link of the file
    reference; download links of files.

``Common/Pagination.html``
    Page browser of the paginated lists.

``Common/FilterForm.html``
    Form of the lists with filter (search term, genre, venue, event type,
    category, order), see :ref:`plugin-visitor`.

Data attributes
===============

The default templates mark the rendered records with data attributes. Tests
and JavaScript can rely on them instead of the markup:

..  list-table::
    :header-rows: 1
    :widths: 45 55

    *   -   Attribute
        -   Element
    *   -   ``data-t3events-event="<uid>"``
        -   an event in the event list
    *   -   ``data-t3events-event-detail="<uid>"``
        -   the event detail view
    *   -   ``data-t3events-performance="<uid>"``,
            ``data-t3events-performance-event="<uid>"``
        -   a performance in the performance list and its event
    *   -   ``data-t3events-performance-detail="<uid>"``
        -   the performance detail view
    *   -   ``data-t3events-performance-item="<uid>"``,
            ``data-t3events-performance-date="<uid>"``
        -   a performance in a detail view and its date and begin
    *   -   ``data-t3events-classification="<uid>"``
        -   the classification of an event
    *   -   ``data-t3events-event-location="<uid>"``
        -   an event location
    *   -   ``data-t3events-ticket-classes="<uid of the performance>"``
        -   the ticket classes of a performance
    *   -   ``data-t3events-related="<uid>"``
        -   the related events of an event
    *   -   ``data-t3events-filter-form``
        -   the form of the lists with filter

..  _icalendar:

iCalendar downloads
===================

The detail views are also available as iCalendar file: the page types
1481289580 (event, one entry per performance) and 1481289579 (performance)
render the templates ``Show.ical`` with the partial
``Event/ICalendarItem.ical``. Times are given in UTC, texts are escaped with
``ts:format.iCalendarText``, and the output is turned into a valid file
afterwards (line endings, folding of long lines). The UID of an entry is
``t3events-performance-<uid>@<host>``, so a calendar updates an entry that was
downloaded before.

With ``plugin.tx_t3events.settings.iCalendar.showLinks = 1`` the detail
views link to the downloads (``data-t3events-icalendar``). A link in a custom
template:

..  code-block:: html

    <f:link.action action="show" controller="Event" pluginName="EventList"
        arguments="{event: event}" format="ical" pageType="1481289580">
        Add to calendar
    </f:link.action>

ViewHelpers
===========

The templates use the ViewHelpers of t3events with the namespace
``{namespace ts=DWenzel\T3events\ViewHelpers}``, see
:ref:`developer-viewhelpers`.
