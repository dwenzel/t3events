..  _known-problems:

==============
Known problems
==============

Known problems of 3.x. Most of them are fixed in t3events 4.x for TYPO3 13
and 14.

Plugins
=======

*   **Conjunction in event lists**: the selected genres, venues, event types
    and categories form one group, so *Or* lists events that match any value
    of any field (see :ref:`plugin-filtering`).
*   **Period *specific*** with *respect end date*: performances without end
    date match after the end of the range.
*   **Performance lists** are not paginated.
*   **No effect**: *Don't cache plugin contents*, *Back Page*; *Hide plugin
    content if empty result* only suppresses the message of event lists.
*   **Template layout** ``10`` makes the default performance list fail (see
    :ref:`template-layouts`).
*   **Combined plugin *Events***: no plugin options; it always shows the
    event list. Its quick menu cannot be selected. The upgrade wizard does not
    migrate elements that showed a quick menu (see :ref:`upgrade`).
*   **Visitor selection**: the sort and filter selection of a visitor is
    stored for all event lists or all performance lists of the site and is
    also read by cached plugins (see :ref:`plugin-caching`).

Detail views
============

*   A detail link without an event fails with the error of Extbase.
*   iCalendar files have no stable UID and use the time zone
    ``Europe/Berlin`` (see :ref:`icalendar`).

Backend modules
===============

*   In 3.0.0 the modules cannot be granted to backend user groups. Fixed in
    3.0.1.
*   The modules have no page tree. Without
    ``module.tx_t3events.persistence.storagePid`` they list the records of
    Extbase's default storage page; the button *New Event* does not know a
    target page.

Fixed after 3.0.2
=================

..  list-table::
    :header-rows: 1
    :widths: 70 30

    *   -   Problem in 3.0.2
        -   Issue
    *   -   Empty plugin options replace TypoScript settings of the same name
            once the plugin has been saved; paginated event lists ignore
            *Items count (max)*.
        -   `#214 <https://github.com/dwenzel/t3events/issues/214>`__
    *   -   Sorting by title makes event lists fail.
        -   `#212 <https://github.com/dwenzel/t3events/issues/212>`__
    *   -   Event lists ignore the statuses.
        -   `#213 <https://github.com/dwenzel/t3events/issues/213>`__
    *   -   Period *specific*: the end of the range is counted from today and
            is included.
        -   `#215 <https://github.com/dwenzel/t3events/issues/215>`__
    *   -   Without *Items count (max)* paginated event lists show at most
            100 records.
        -   `#219 <https://github.com/dwenzel/t3events/issues/219>`__
    *   -   Template layout ``2`` is not offered on case-sensitive file
            systems.
        -   `#218 <https://github.com/dwenzel/t3events/issues/218>`__
    *   -   The titles of the plugins, the legend of the period and the field
            *Event types* are shown without a label in the backend.
        -   `#223 <https://github.com/dwenzel/t3events/issues/223>`__
    *   -   The detail view of an event fails.
        -   `#235 <https://github.com/dwenzel/t3events/issues/235>`__
    *   -   A missing, hidden or expired event does not show the 404 page;
            the detail view of performances has no error handling.
        -   `#216 <https://github.com/dwenzel/t3events/issues/216>`__
    *   -   The iCalendar page types render the HTML event list.
        -   `#217 <https://github.com/dwenzel/t3events/issues/217>`__
    *   -   Backend modules: the filter fields for genre, venue, audience and
            event type are not shown with the default configuration; the
            actions *show* (both modules), *edit* and *delete* (*Schedules*)
            are registered but not implemented.
        -   `#220 <https://github.com/dwenzel/t3events/issues/220>`__
    *   -   Backend modules: the filter selection is lost with the next
            request.
        -   –
    *   -   ``ts:titleTag`` has no effect, the options of ``ts:metaTag`` are
            ignored and ``ts:findEvents`` cannot be used.
        -   `#221 <https://github.com/dwenzel/t3events/issues/221>`__
    *   -   ``NotificationService::render()`` passes the folder as format and
            the format as folder.
        -   `#222 <https://github.com/dwenzel/t3events/issues/222>`__
