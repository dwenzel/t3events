..  _plugin-logic:

=====================
How the plugins work
=====================

This chapter follows a request through a list plugin: from the content
element to the database query and the template. It explains which setting
has which effect and where settings from the backend, from TypoScript and
from the visitor meet.

..  contents::
    :local:
    :depth: 1

Overview
========

#.  **Rendering the content element.** The plugin (``list_type``
    ``t3events_eventlist`` or ``t3events_performancelist``) is rendered by
    Extbase. Its output is part of the cached page (see
    :ref:`plugin-caching`).
#.  **Choosing the action.** Without plugin arguments in the URL the plugin
    runs its list action. A link from a list carries the action ``show`` and
    the record (``tx_t3events_eventlist[event]=12``), so the plugin on the
    detail page runs the detail action.
#.  **Merging the settings.** TypoScript settings, the plugin options of the
    content element and controller specific TypoScript are merged into one
    settings array (see :ref:`plugin-settings`).
#.  **Visitor input.** If the request contains a sort or filter selection
    (``overwriteDemand``), it is stored in the visitor's session. If the
    request contains ``resetDemand``, the stored selection is removed (see
    :ref:`plugin-visitor`).
#.  **Building the demand.** A demand object is created from the settings
    (see :ref:`plugin-demand`). The visitor's selection from the request or,
    if the request has none, from the session is applied on top.
#.  **Querying.** The repository converts the demand into constraints (see
    :ref:`plugin-filtering`), orderings (see :ref:`plugin-sorting`) and a
    limit, restricted to the storage folder (see :ref:`plugin-storage`).
    Hidden records, records outside their start and stop time and records
    for other user groups are always excluded.
#.  **Rendering.** The result is assigned to the template together with the
    settings and the demand. Listeners of PSR-14 events can change the query
    before it runs and the template variables before rendering (see
    :ref:`developer-events`).

..  _plugin-settings:

Settings: TypoScript and plugin options
========================================

Settings come from three places. Later ones win:

#.  ``plugin.tx_t3events.settings`` from TypoScript.
#.  The plugin options of the content element (FlexForm). Extbase merges
    them over the TypoScript settings. Empty fields (or ``0``) of the fields
    listed in ``plugin.tx_t3events.ignoreFlexFormSettingsIfEmpty`` do not
    replace the TypoScript setting of the same name. The static template
    lists ``order``, ``maxItems``, ``statuses``, ``period``, ``periodType``,
    ``periodDuration``, ``periodStartDate``, ``periodEndDate``,
    ``categoryConjunction``, ``venues``, ``genres``, ``eventTypes``,
    ``categories``, ``templateLayout``, ``listPid`` and ``detailPid``; check
    boxes and ``periodStart``, where ``0`` is a value, are not listed.
#.  t3events then builds the settings for the controller (``event`` or
    ``performance``) and the action (``list``, ``show``):

    *   ``settings.<controller>.search`` and ``settings.<controller>.notify``,
    *   overlaid by ``settings.<controller>.<action>.*``,
    *   overlaid by all top-level settings (TypoScript and plugin options)
        that are not empty.

So ``plugin.tx_t3events.settings.performance.list.order`` becomes
``settings.order`` for a performance list if neither the plugin option
*sort by* nor ``plugin.tx_t3events.settings.order`` has a value. The nested
settings stay available, so templates can read
``settings.event.list.paginate`` as well.

Up to 3.0.2 empty plugin options replaced the TypoScript settings once the
content element had been saved
(`#214 <https://github.com/dwenzel/t3events/issues/214>`__).

Settings without a field in the plugin form are not affected. Example: all
event lists show events for the audience with uid 2 only:

..  code-block:: typoscript

    plugin.tx_t3events.settings.event.list.audiences = 2

To let empty plugin fields replace further TypoScript settings, or to keep
other ones, override ``plugin.tx_t3events.ignoreFlexFormSettingsIfEmpty``
(a comma separated list of setting names).

..  _plugin-demand:

From settings to demand
=======================

The demand object describes what to select. Each setting whose name matches
a property of the demand is applied; empty values are skipped. A few names
are mapped:

..  list-table::
    :header-rows: 1
    :widths: 22 39 39

    *   -   Setting (plugin option)
        -   Event list (event demand)
        -   Performance list (performance demand)
    *   -   ``order``
        -   ``order``; paths of the event (``event.headline``) are mapped
            to the event's own fields (``headline``)
        -   ``order``, date options rewritten to the performance fields
            (``date``, ``begin``)
    *   -   ``maxItems``
        -   ``limit``
        -   ``limit``
    *   -   ``period``, ``respectEndDate``
        -   period constraint
        -   period constraint
    *   -   ``periodType``, ``periodStart``, ``periodDuration``,
            ``periodStartDate``, ``periodEndDate``
        -   date range of the period *specific*
        -   date range of the period *specific*
    *   -   ``genres``, ``venues``, ``eventTypes``
        -   ``genre``, ``venue``, ``eventType``
        -   ``genres``, ``venues``, ``eventTypes`` (of the event)
    *   -   ``categories``, ``categoryConjunction``
        -   ``categories``, ``categoryConjunction``
        -   ``categories``, ``categoryConjunction``
    *   -   ``statuses``, ``excludeSelectedStatuses``
        -   status constraint on the event's performances
        -   status constraint

Further demand properties have no field in the plugin form but can be set in
TypoScript (``plugin.tx_t3events.settings.<name>`` or per controller and
action):

..  list-table::
    :header-rows: 1
    :widths: 25 75

    *   -   Setting
        -   Effect
    *   -   ``offset``
        -   Skip the first records.
    *   -   ``storagePages``
        -   Comma separated page uids to select records from, instead of the
            storage folder of the plugin.
    *   -   ``audiences``
        -   Comma separated audience uids. Combined with AND in event lists.
    *   -   ``eventLocations``
        -   Comma separated event location uids (performance list only).
    *   -   ``constraintsConjunction``
        -   Conjunction of the audience constraints of the performance list
            (AND if empty).

..  _plugin-storage:

Storage folder
==============

**Event lists** select events from the Extbase storage folder:

*   ``plugin.tx_t3events.persistence.storagePid`` (constant of the same
    name), optionally with ``plugin.tx_t3events.persistence.recursive``;
*   the field *Record Storage Page* (``tt_content.pages``) and its
    *Recursive* level (``tt_content.recursive``) in the tab *Plugin* of the
    content element, if it has a value;
*   the setting ``storagePages`` (see above), which takes precedence.

**Performance lists** ignore the storage folder by default and select
performances from all pages. Enable the extension configuration
``respectPerformanceStoragePage`` to apply the storage folder to them. In
addition, ``storagePages`` restricts performances to the given pages.

Performances of a hidden event are never listed. Start and stop time and the
user groups of the event are not checked for performances, only those of the
performance itself.

..  _plugin-filtering:

Filtering
=========

All constraint groups of a list (period, classification, search, audiences)
are combined with AND.

Period
------

The period compares the date fields of the records with today (00:00 in the
server's time zone). Event lists use the date and end date of the event's
performances: an event matches if one of its performances matches.
Performance lists use the date and end date of the performance.

..  list-table::
    :header-rows: 1
    :widths: 16 42 42

    *   -   Period
        -   respect end date off
        -   respect end date on
    *   -   all
        -   no constraint
        -   no constraint
    *   -   future only
        -   date ≥ today
        -   date ≥ today, or end date ≥ today
    *   -   past only
        -   date ≤ today
        -   date ≤ today and end date ≤ today
    *   -   specific
        -   start ≤ date ≤ end
        -   inside the range: date ≥ start and end date ≤ end, or the
            performance began before the range and ends inside it

Today is included in *future only* and in *past only*. A performance without
end date satisfies all end date conditions. With *specific* and *respect end
date* this means: every performance without end date that begins on or
after the start of the range matches, also after its end.

For the period *specific*, *constraint by* defines the range:

..  list-table::
    :header-rows: 1
    :widths: 16 42 42

    *   -   Constraint by
        -   Start of the range
        -   End of the range
    *   -   Days
        -   today + *Start* days
        -   start + *Duration* days (not included)
    *   -   Months
        -   first day of the current month + *Start* months
        -   start + *Duration* months (not included)
    *   -   Years
        -   January 1st of the current year + *Start* years
        -   start + *Duration* years (not included)
    *   -   Date
        -   the date *Start*
        -   the date *End* (included), or one day after *Start* if empty

*Start* may be negative. The range starts at *Start* and lasts *Duration*:
*Days*, Start 0, Duration 7 selects today and the next six days (seven
days); *Days*, Start 5, Duration 7 selects the days 5 to 11 from today;
*Months*, Start -1, Duration 1 selects last month; *Date* without *End*
selects the start day and the day after it. Without a duration the range
lasts 999 days, months or years.

Up to 3.0.2 the end was counted from today and was part of the range
(`#215 <https://github.com/dwenzel/t3events/issues/215>`__).

Classification
--------------

*Venues*, *Genres*, *Event types* and *Categories* restrict the list to
records with the selected values. Empty fields do not restrict. The two
lists combine them differently:

..  list-table::
    :header-rows: 1
    :widths: 20 40 40

    *   -   Conjunction
        -   Event list
        -   Performance list
    *   -   Or
        -   All selected values of all fields form one group; an event
            matches if it has any of them. Example: genres *Jazz*, *Theatre*
            and venue *Studio* select jazz events, theatre events and all
            events in the studio.
        -   Within each field, any selected value matches; the fields are
            combined with AND. The same example selects jazz or theatre
            events in the studio.
    *   -   And
        -   Every selected value of every field must match. An event has
            only one event type, so two selected event types never match.
        -   Within each field, all selected values must match; the fields are
            combined with AND.
    *   -   empty
        -   And
        -   And

The field *Conjunction* shows *Or* first; plugins whose options were saved
store *Or*. Performance lists check the classification of the performance's
event.

..  _plugin-status:

Status
------

Performance lists: with *exclude selected statuses* off, only performances
with one of the selected statuses are listed, with the option on, all
others. Event lists apply the same constraint to the performances of the
event: an event is listed if one of its performances matches. Up to 3.0.2
event lists ignored the statuses
(`#213 <https://github.com/dwenzel/t3events/issues/213>`__).

Search
------

A search term (``overwriteDemand[search][subject]``) is searched in the
fields of ``settings.event.list.search.fields`` (constant
``plugin.tx_t3events.settings.event.search.fields``, default
``headline,subtitle,teaser,description,keywords``) or, for performances,
``settings.performance.list.search.fields`` (the same fields of the event). A
record matches if one field contains the term. The default templates of the
lists have no search field.

..  _plugin-sorting:

Sorting
=======

The order is a comma separated list of ``<property>|<direction>``, direction
``asc`` or ``desc`` (``asc`` if omitted). Properties are Extbase property
paths of the listed record.

..  list-table::
    :header-rows: 1
    :widths: 22 39 39

    *   -   Option *sort by*
        -   Event list
        -   Performance list
    *   -   Date
        -   ``performances.date|asc,performances.begin|asc``
        -   ``date|asc,begin|asc``
    *   -   Date descending
        -   ``performances.date|desc,performances.begin|desc``
        -   ``date|desc,begin|desc``
    *   -   Title
        -   ``headline|asc`` (the option stores ``event.headline|asc``,
            which is mapped to the field of the event)
        -   ``event.headline|asc``
    *   -   empty
        -   no explicit order
        -   ``sorting`` ascending

The order from TypoScript (``plugin.tx_t3events.settings.order`` or
``plugin.tx_t3events.settings.<controller>.list.order``) applies if *sort by*
is empty (see :ref:`plugin-settings`). Up to 3.0.2 event lists sorted by
title failed (`#212 <https://github.com/dwenzel/t3events/issues/212>`__).

For other orders set ``sortBy`` and ``sortDirection`` in TypoScript. They are
applied before ``order`` and are not part of the plugin form. Example, events
by title:

..  code-block:: typoscript

    plugin.tx_t3events.settings.event.list {
        sortBy = headline
        sortDirection = asc
    }

An event list sorted by date sorts by the dates of the event's performances;
an event with several performances appears once.

With ``settings.event.list.showSortBy = 1`` (default) the template of the
event list shows a form in which visitors choose the order (date or title,
ascending or descending), see :ref:`plugin-visitor`.

Limit and pagination
====================

*Items count (max)* limits the number of records. Without a value the limit
of a list that is not paginated is 100.

Event lists are paginated if ``settings.event.list.paginate`` is set
(default ``1``) with ``settings.event.list.itemsPerPage`` items per page
(default ``5``; not set in the default TypoScript). The page number is the
argument ``currentPage``. With *Items count (max)* a paginated list shows at
most this number of items on all pages together; without it, the list is
not limited.

Up to 3.0.2 a paginated list showed full pages up to the limit and was
limited to 100 items without *Items count (max)*
(`#214 <https://github.com/dwenzel/t3events/issues/214>`__,
`#219 <https://github.com/dwenzel/t3events/issues/219>`__).

Performance lists are not paginated.

..  _plugin-detail:

Detail view
===========

The links of a list point to the *Detail Page*, action ``show``. Both lists
link to the detail view of the **event**; the detail page must contain an
*Events: List* plugin. Its own settings are irrelevant for the detail view.

The event is resolved by its uid. If it does not exist, is hidden or outside
its start/stop time, the error handling of
``settings.event.show.errorHandling`` (or ``settings.event.detail.errorHandling``)
applies (see :ref:`typoscript-error-handling`). The default value
``pageNotFoundHandler`` shows the 404 page of the site. A detail link without
an event fails with the error of Extbase.

The detail view of a performance (action ``show`` of the performance list)
exists, but the default templates do not link to it. It uses
``settings.performance.detail.errorHandling`` in the same way.

Up to 3.0.2 ``pageNotFoundHandler`` had no implementation, so the error of
Extbase was shown, and the detail view of a performance had no error
handling (`#216 <https://github.com/dwenzel/t3events/issues/216>`__).

..  _plugin-caching:

Caching
=======

The plugins *Events: List* and *Performances: List* are cached with the page.
Saving a record clears the pages that show it (cache tags
``tx_t3events_domain_model_event`` and
``tx_t3events_domain_model_event_<uid>``, the same for performances).

The plugins read the visitor's selection from the session also when they are
cached (see :ref:`plugin-visitor`), so a selection can become part of the
cached page. Use the sort form of the event list only on pages that are not
cached, or remove it (``settings.event.list.showSortBy = 0``).

The option *Don't cache plugin contents* of the plugin form has no effect.

..  _plugin-visitor:

Sorting and filtering by visitors
=================================

Visitors change the list by sending ``overwriteDemand`` arguments, for
example with the sort form of the event list. The selection is applied on
top of the plugin settings:

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   Argument
        -   Effect
    *   -   ``overwriteDemand[sortBy]``, ``[sortDirection]``
        -   Order by the property (e.g. ``performances.date`` or
            ``headline``) in the direction ``asc`` or ``desc``.
    *   -   ``overwriteDemand[genre]``, ``[venue]``, ``[eventType]``
        -   Restrict to the given uids (comma separated).
    *   -   ``overwriteDemand[period]``, ``[periodType]``, ``[startDate]``,
            ``[endDate]``
        -   Period as in the plugin; *specific* without a start date falls
            back to *all*.
    *   -   ``overwriteDemand[search][subject]``
        -   Search term (see `Search`_).
    *   -   ``resetDemand=1``
        -   Remove the stored selection.

The selection is stored in the visitor's session and applied to the next
requests until it is reset or the session ends. It is stored once for all
event lists and once for all performance lists of the site, not per content
element. A new selection replaces the stored one.

The combined plugin *Events* also contains a quick menu (action
``quickMenu``, templates ``Event/QuickMenu.html``,
``Performance/QuickMenu.html`` and partial ``Common/Filter.html``). It cannot
be selected in the plugin form and is not used by the other plugins.
