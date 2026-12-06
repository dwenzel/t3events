..  _known-problems:

==============
Known problems
==============

Known problems of 3.x. Most of them are fixed in t3events 4.x for TYPO3 13
and 14.

Plugins
=======

*   **Empty plugin options replace TypoScript settings** of the same name once
    the plugin has been saved (see :ref:`plugin-settings`).
*   **Sorting by title** makes event lists fail; it works for performance
    lists.
*   **Statuses** (*Status*, *exclude selected statuses*) are ignored by event
    lists.
*   **Conjunction in event lists**: the selected genres, venues, event types
    and categories form one group, so *Or* lists events that match any value
    of any field (see :ref:`plugin-filtering`).
*   **Period *specific***: the end of the range is counted from today, not
    from its start, and is included (see :ref:`plugin-logic`); with *respect
    end date*, performances without end date match after the end of the
    range.
*   **Limit**: without *Items count (max)* lists show at most 100 records,
    also over all pages of a paginated event list. Performance lists are not
    paginated.
*   **No effect**: *Don't cache plugin contents*, *Back Page*; *Hide plugin
    content if empty result* only suppresses the message of event lists.
*   **Template layout** ``2`` is not offered on case-sensitive file systems
    (see :ref:`template-layouts`); layout ``10`` makes the default
    performance list fail.
*   **Labels**: the titles of the plugins *Events: List* and *Performances:
    List*, the legend of the period and the field *Event types* may be shown
    without a label in the backend.
*   **Combined plugin *Events***: no plugin options; it always shows the
    event list. Its quick menu cannot be selected. The upgrade wizard does not
    migrate elements that showed a quick menu (see :ref:`upgrade`).
*   **Visitor selection**: the sort and filter selection of a visitor is
    stored for all event lists or all performance lists of the site and is
    also read by cached plugins (see :ref:`plugin-caching`).

Detail views
============

*   A missing, hidden or expired event does not show the 404 page: the
    default error handling ``pageNotFoundHandler`` has no implementation, and
    the error of Extbase is shown (see :ref:`typoscript-error-handling`). The
    detail view of performances has no error handling.
*   The iCalendar page types do not work with the default configuration (see
    :ref:`icalendar`).

Backend modules
===============

*   In 3.0.0 the modules cannot be granted to backend user groups. Fixed in
    3.0.1.
*   The modules have no page tree. Without
    ``module.tx_t3events.persistence.storagePid`` they list the records of
    Extbase's default storage page; the button *New Event* does not know a
    target page.
*   The filter fields for genre, venue, audience and event type are not shown
    with the default configuration; the actions *show* (both modules), *edit*
    and *delete* (*Schedules*) are registered but not implemented. Fixed
    after 3.0.2 (`#220 <https://github.com/dwenzel/t3events/issues/220>`__).

For developers
==============

*   ``ts:titleTag`` has no effect, the options of ``ts:metaTag`` are ignored
    and ``ts:findEvents`` cannot be used (see :ref:`developer-viewhelpers`).
*   ``NotificationService::render()`` passes the folder as format and the
    format as folder. Pass the folder name to ``notify()`` and ``render()``
    explicitly; ``null`` is not accepted.
