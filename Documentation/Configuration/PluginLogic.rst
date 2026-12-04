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

#.  **Rendering the content element.** The content element (``CType``
    ``t3events_eventlist`` or ``t3events_performancelist``) is rendered by
    Extbase. If the option *Don't cache plugin contents* is set, the plugin is
    rendered on every request, otherwise its output is part of the cached page
    (see :ref:`plugin-caching`).
#.  **Choosing the action.** Without plugin arguments in the URL the plugin
    runs its list action. A link from a list carries the action ``show`` and
    the record (``tx_t3events_eventlist[event]=12`` or, with readable URLs,
    ``/detail/jazz-evening``), so the plugin on the detail page runs the
    detail action.
#.  **Merging the settings.** TypoScript settings, the plugin options of the
    content element and controller specific TypoScript are merged into one
    settings array (see :ref:`plugin-settings-merge`).
#.  **Visitor input.** If the plugin is not cached and the request contains
    a sort or filter selection (``overwriteDemand``), it is merged into the
    selection stored in the visitor's session for this content element. If
    the request contains ``resetDemand``, the stored selection is removed.
#.  **Building the demand.** A demand object is created from the settings
    (see :ref:`plugin-demand`). The visitor's selection is applied on top:
    for a plugin that is not cached the stored selection together with the
    request, for a cached plugin only the selection in the request.
#.  **Querying.** The repository converts the demand into constraints (see
    :ref:`plugin-filtering`), orderings (see :ref:`plugin-sorting`) and a
    limit, restricted to the storage folder (see :ref:`plugin-storage`).
    Hidden records, records outside their start and stop time and records
    for other user groups are always excluded.
#.  **Rendering.** The result is assigned to the template together with the
    settings and the demand. Listeners of PSR-14 events can change the query
    before it runs and the template variables before rendering (see
    :ref:`developer-events`).

..  _plugin-settings-merge:

Settings: TypoScript and plugin options
========================================

Settings come from three places. Later ones win:

#.  ``plugin.tx_t3events.settings`` from TypoScript.
#.  The plugin options of the content element (FlexForm). Extbase merges
    them over the TypoScript settings. Empty fields do not replace a
    TypoScript value for the fields listed in
    ``plugin.tx_t3events.ignoreFlexFormSettingsIfEmpty`` (``order``,
    ``maxItems``, ``statuses``, ``period``, ``periodType``,
    ``periodDuration``, ``periodStartDate``, ``periodEndDate``,
    ``categoryConjunction``, ``venues``, ``genres``, ``eventTypes``,
    ``categories``, ``templateLayout``, ``listPid``, ``detailPid``). For these
    fields ``0`` counts as empty as well. Check boxes and *Start* of the
    period are not in the list: there ``0`` is a value.
#.  t3events then builds the settings for the controller (``event`` or
    ``performance``) and the action (``list``, ``show``):

    *   ``settings.<controller>.search`` and ``settings.<controller>.notify``,
    *   overlaid by ``settings.<controller>.<action>.*``,
    *   overlaid by all top-level settings (TypoScript and plugin options)
        that are not empty.

So ``plugin.tx_t3events.settings.performance.list.order`` becomes
``settings.order`` for a performance list, unless the plugin option *sort by*
is set. The nested settings stay available, so templates can read
``settings.event.list.paginate`` as well.

TypoScript can therefore provide defaults for fields of the plugin form,
which apply as long as the field is empty in the content element. Example:
all event lists show events for the audience with uid 2 only:

..  code-block:: typoscript

    plugin.tx_t3events.settings.event.list.audiences = 2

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
        -   ``order``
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
        -   status constraint on ``performances.status``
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
        -   Comma separated audience uids.
    *   -   ``eventLocations``
        -   Comma separated event location uids (performance list only).
    *   -   ``constraintsConjunction``
        -   Conjunction of the audience constraints of the performance list.

..  _plugin-storage:

Storage folder
==============

**Event lists** select events from the Extbase storage folder:

*   ``plugin.tx_t3events.persistence.storagePid`` (constant of the same
    name), optionally with ``plugin.tx_t3events.persistence.recursive``;
*   the field *Record storage page* (``tt_content.pages``) and its
    *Recursive* level (``tt_content.recursive``) in the tab *Configuration*
    of the content element, if it has a value;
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

All constraints of a list are combined with AND.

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
end date satisfies all end date conditions.

For the period *specific*, *constraint by* defines the range:

..  list-table::
    :header-rows: 1
    :widths: 16 42 42

    *   -   Constraint by
        -   Start of the range
        -   End of the range
    *   -   Days
        -   today + *Start* days
        -   start + *Duration* days
    *   -   Months
        -   first day of the current month + *Start* months
        -   start + *Duration* months
    *   -   Years
        -   January 1st of the current year + *Start* years
        -   start + *Duration* years
    *   -   Date
        -   the date *Start*
        -   the date *End*, or one day after *Start* if empty

*Start* may be negative. For *Days*, *Months* and *Years* the end itself is
not part of the range: *Months*, Start -1, Duration 1 selects last month,
*Days*, Start 0, Duration 7 today and the next six days. Without a duration
the range ends after 999 days, months or years.

Classification
--------------

*Venues*, *Genres*, *Event types* and *Categories* restrict the list to
records with the selected values. Empty fields do not restrict.

..  list-table::
    :header-rows: 1
    :widths: 20 80

    *   -   Conjunction
        -   Effect (event and performance list)
    *   -   Or (default)
        -   Within each field, any selected value matches; the fields are
            combined with AND. Example: genres *Jazz*, *Theatre* and venue
            *Studio* select jazz or theatre events in the studio.
    *   -   And
        -   Within each field, all selected values must match; the fields are
            combined with AND.

Performance lists check the classification of the performance's event.

Status
------

With *exclude selected statuses* off, only performances with one of the
selected statuses are listed, with the option on, all others.

Event lists check the statuses of the event's performances: an event is
listed if one of its performances has one of the selected statuses or, with
the option on, one of its performances has none of them. An event whose
performances all have an excluded status is not listed; its other
performances are still shown in the list item. Combined with a period, the
same performance has to match both.

Search
------

The search term of the filter form (``overwriteDemand[search][subject]``) is
searched in the fields of ``settings.event.list.search.fields`` (default
``headline,subtitle,teaser,description,keywords``) or, for performances,
``settings.performance.list.search.fields`` (the same fields of the event).
A record matches if one field contains the term.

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
        -   ``headline|asc`` (the stored value ``event.headline|asc`` is
            mapped to the field of the event)
        -   ``event.headline|asc``
    *   -   Manual sorting
        -   ``sorting|asc``: the order of the events in the storage folder
        -   ``sorting|asc``: the order of the performances in their event
    *   -   none
        -   no explicit order
        -   ``sorting`` ascending

The plugin option wins over TypoScript. If *sort by* is empty, the order
from TypoScript applies (``plugin.tx_t3events.settings.order`` or
``plugin.tx_t3events.settings.<controller>.list.order``, see
:ref:`plugin-settings-merge`).

For other orders, leave *sort by* empty in the plugin and set ``sortBy`` and
``sortDirection`` in TypoScript. They are applied before ``order`` and are
not part of the plugin form. Example, events by title:

..  code-block:: typoscript

    plugin.tx_t3events.settings.event.list {
        sortBy = headline
        sortDirection = asc
    }

An event list sorted by date sorts by the dates of the event's performances;
an event with several performances appears once.

Limit and pagination
====================

*Items count (max)* limits the number of records of a list that is not
paginated. Without a value the limit is 1000. Paginated lists are not limited:
the page browser sets the limit and offset of each page itself.

Event lists are paginated if ``settings.event.list.paginate`` is set
(default ``1``) with ``settings.event.list.itemsPerPage`` items per page
(default ``5``; not set in the default TypoScript). The page number is the
argument ``currentPage`` (with readable URLs ``/page-2``).

Performance lists are paginated if ``settings.performance.list.paginate`` is
set (default ``0``) with ``settings.performance.list.itemsPerPage`` items per
page (default ``10``). With readable URLs the page is
``/performance-page-2``: the route configuration applies to all pages of the
site, so the two lists need different paths.

..  code-block:: typoscript

    plugin.tx_t3events.settings.performance.list {
        paginate = 1
        itemsPerPage = 20
    }

The template layout ``10`` of the performance list rendered a section
``calenderFilter`` that does not exist; it is removed.

..  _plugin-detail:

Detail view
===========

The links of a list point to the *Detail Page*, action ``show``. Both lists
link to the detail view of the **event**; the detail page must contain an
*Event list* plugin. Its own settings are irrelevant for the detail view.

The event is resolved by its uid or, with readable URLs, by its URL segment.
If it does not exist, is hidden or outside its start/stop time, the error
handling applies, by default a 404 page (see :ref:`typoscript-error-handling`).
A detail link without an event redirects with HTTP status 301 to the *List
Page* of the detail plugin or, if empty, to the current page.

The detail view of a performance (action ``show`` of the performance list)
exists, but the default templates do not link to it. A missing performance is
handled the same way as a missing event.

..  _plugin-caching:

Caching
=======

By default the plugins are cached with the page. The plugin output depends
only on the plugin options, the TypoScript and the record that is shown, so
the page cache is correct. Saving a record clears the pages that show it
(cache tags ``tx_t3events_domain_model_event`` and
``tx_t3events_domain_model_event_<uid>``, the same for performances).

*Don't cache plugin contents* renders the plugin on every request. t3events
achieves this per content element with a ``CASE`` object in its static
template, which replaces ``tt_content.t3events_eventlist.20`` and
``tt_content.t3events_performancelist.20``:

..  code-block:: typoscript

    tt_content.t3events_eventlist.20 = CASE
    tt_content.t3events_eventlist.20 {
        key.data = flexform : pi_flexform:settings.cache.notCacheable
        default < lib.tx_t3events.plugin.eventlist
        1 = COA_INT
        1.10 < lib.tx_t3events.plugin.eventlist
    }

The static template copies the plugin definition of the content rendering,
so it must be included **after** fluid_styled_content (or the site set that
defines the content elements). If it is included before, the plugins render
nothing.

Use uncached plugins only where visitors change the list (sort form, filter
form). On a cached plugin the visitor's selection is not applied.

The plugins *Event list with filter* and *Performance list with filter* are
always uncached (``USER_INT``); the page around them stays cached. Their
arguments (``tx_t3events_eventfilterlist[…]``,
``tx_t3events_performancefilterlist[…]``) are excluded from the cHash
(``$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters']``,
set by t3events), so the filter form can use GET and filter URLs work without
cHash, also with ``enforceValidation``. A page with an uncached plugin cannot
send client cache headers (``config.sendCacheHeaders``); pages with only
*Event list* and *Performance list* plugins can.

..  _plugin-visitor:

Sorting and filtering by visitors
=================================

Visitors change the list by sending ``overwriteDemand`` arguments, with the
sort form of the event list or a filter form in a custom template. The
selection is applied on top of the plugin settings:

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   Argument
        -   Effect
    *   -   ``overwriteDemand[sortBy]``, ``[sortDirection]``
        -   Order by the property (e.g. ``performances.date`` or
            ``headline``) in the direction ``asc`` or ``desc``.
    *   -   ``overwriteDemand[genre]``, ``[venue]``, ``[eventType]``,
            ``[categories]``
        -   Restrict to the given uids (comma separated).
    *   -   ``overwriteDemand[period]``, ``[periodType]``, ``[startDate]``,
            ``[endDate]``
        -   Period as in the plugin; *specific* without a start date falls
            back to *all*.
    *   -   ``overwriteDemand[search][subject]``
        -   Search term (see `Search`_).
    *   -   ``resetDemand=1``
        -   Remove the stored selection.

The sort form is part of the event list template. It is shown if

*   ``settings.event.list.showSortBy`` is set (default ``1``),
*   the plugin is not cached (*Don't cache plugin contents*), and
*   the list is not empty.

It offers *Date* and *Title* in both directions and preselects the order of
the plugin.

If the plugin is not cached (*Don't cache plugin contents*), the selection
is stored in the visitor's session **for this content element** and applied
to its next requests until it is reset or the session ends. Other lists are
not affected. A new selection is merged into the stored one, so sorting keeps
a filter and vice versa.

A cached plugin never reads or stores the session, so the selection of one
visitor cannot end up in the page cache. It only applies a selection that is
part of the request (URL with a valid cHash).

Lists with filter
-----------------

*Event list with filter* and *Performance list with filter* (action
``filterList``) replace the quick menu of earlier versions. They render the
form (partial ``Common/FilterForm``) and the list in one content element:

*   The form is sent with GET to the current page. Fields: search term,
    genre, venue, event type, category, order and direction.
*   The genres, venues and event types offered are the ones selected in the
    plugin or, if none are selected, all of the storage folder. Categories
    are only offered if selected in the plugin.
*   The selection is also kept in the session for this content element; the
    link *Reset* removes it.
*   The list is paginated (``settings.<controller>.list.itemsPerPage``,
    default 5 for events and 10 for performances); the page links keep the
    filter.
*   The plugins use the settings of the lists
    (``settings.<controller>.list.*``) and the same plugin options.
*   List items link to the detail view of the *Event list* plugin on the
    *Detail Page*.
