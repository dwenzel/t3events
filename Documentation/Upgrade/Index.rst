..  _upgrade:

=======
Upgrade
=======

Upgrade wizards
===============

Run the wizards in Admin Tools > Upgrade > Upgrade Wizard or with
``vendor/bin/typo3 upgrade:run <identifier>``. The order of the first two does
not matter.

..  list-table::
    :header-rows: 1
    :widths: 35 65

    *   -   Wizard (identifier)
        -   Effect and when it is needed
    *   -   Migrate the plugins to the current content element types
            (``t3eventsPluginMigration``)
        -   Converts the combined plugin *Events* by its former mode: list
            and detail to *Event list* or *Performance list*, quick menu to
            *Event list with filter* or *Performance list with filter*, no
            mode to *Event list*. Converts *Event list* and *Performance list*
            with the option *Don't cache plugin contents* to the lists with
            filter. Backend user groups that may use a list plugin may also
            use its variant with filter. Finds the elements as plugins
            (``list_type``) and as content elements (``CType``). Elements
            with an unknown mode are not changed. Needed when updating from
            2.x, 3.x and earlier 4.0 versions. Replaces the wizard
            ``t3eventsSwitchableControllerActionsPluginUpdater``.
    *   -   Migrate "DWenzel T3events" plugins to content elements
            (``dwenzelT3eventsCTypeMigration``)
        -   Converts the plugins (``list_type``) to content element types
            (``CType``), including the permissions of backend users and
            groups. Needed when updating from 2.x or 3.x.
    *   -   Generate URL segments of events (``t3eventsEventSlugUpdater``)
        -   Fills the new field *URL segment* of events from the headline.
            Needed for readable URLs, see :ref:`readable-urls`.
    *   -   Update legacy file fields of event records
            (``t3eventsLegacyFileFieldUpdateWizard``)
        -   Converts images of event locations and seating plans of
            performances stored as file names (``uploads/tx_t3events/``) to
            file references. Only for very old installations.

Before 4.0.0 (and 3.0.0) the wizards were not registered and therefore not
offered; this is fixed in 4.0.0 and 3.0.0.

Then update the database schema; 4.0 adds the column
``tx_t3events_domain_model_event.slug``.

Changes in 4.1
==============

4.1.0 adds the lists with filter and fixes many problems of 4.0 (see
:ref:`known-problems`). These changes affect what the plugins show and
custom templates:

*   **Conjunction of the event list.** *Or* applies within each field
    (genres, venues, event types, categories); the fields are combined with
    AND, as in the performance list. Before, an event list with *Or* listed
    every event that matched any selected value of any field. Check event
    lists with *Or* and values in more than one of these fields: they now
    show fewer events.
*   **Missing records in detail views** show the 404 page of the site
    (``pageNotFoundHandler``) instead of a 301 redirect to the list page.
*   **Default limit** without *Items count (max)*: 1000 instead of 100.
    Paginated lists are not limited.
*   **Paginated lists with *Items count (max)*** show at most this number
    of items. Before, the page browser counted only up to this number but
    showed full pages, so the last page could show more items. Without
    *Items count (max)* the page browser counted at most 1000 items.
*   **Period *specific*** by days, months or years: the range starts at
    *Start* and lasts *Duration*; the end is not included (7 days are 7 days).
*   **Hide plugin content if empty result** renders nothing for an empty
    event or performance list.
*   **Empty plugin options** no longer replace TypoScript settings of the
    same name.
*   **Readable URLs**: further pages of a performance list use
    ``/performance-page-2``.
*   **Plugins**: new plugins *Event list with filter* and *Performance list
    with filter* (not cached) replace the quick menu and the option *Don't
    cache plugin contents*. Run the wizard ``t3eventsPluginMigration``. A
    former quick menu now shows the list itself; check whether its separate
    list page is still needed.
*   **Removed** with the option *Don't cache plugin contents*: the sort form
    of the event list template (``data-t3events-sort-form``), the TypoScript
    objects ``lib.tx_t3events.plugin.eventlist`` and
    ``lib.tx_t3events.plugin.performancelist`` with the ``CASE`` objects that
    replaced ``tt_content.t3events_eventlist.20`` and
    ``tt_content.t3events_performancelist.20``, the actions ``quickMenu`` and
    their templates (``Event/QuickMenu.html``, ``Performance/QuickMenu.html``,
    ``Common/Filter.html``), and the settings ``event.list.showSortBy`` and
    ``performance.quickMenu.showSearchField``. Adapt custom templates and
    TypoScript that use them; the form of the lists with filter is the
    partial ``Common/FilterForm.html``.
*   **Combined plugin *Events*** is deprecated and no longer offered for new
    content elements. Existing elements still show an event list until the
    wizard migrates them; it will be removed in 5.0.
*   **Unused TypoScript removed**: ``lib.dateMe`` (date format helper not
    used by the templates; use ``f:format.date`` with a pattern instead),
    ``settings.debug.highlights`` and
    ``settings.event.list.search.radius`` /
    ``settings.performance.list.search.radius`` (there is no radius search).
*   **Files of an event** accept any file type, not only images; the
    templates offer them as downloads.
*   **Backend modules**: the filter fields for genre, venue, audience and
    event type are shown; the value ``all`` of
    ``module.tx_t3events.settings.*.list.filter.*`` offers all records.
    The actions ``show`` (*Events*), ``show``, ``edit`` and ``delete``
    (*Schedules*), which were registered but not implemented, and the
    extension setting ``showEventModule``, which had no effect, are
    removed. The selection of the filter is kept again (it was lost on the
    next request), long lists have a page browser
    (``settings.*.list.itemsPerPage``, default 25), the button *CSV
    download* downloads the list, and *New Event* creates the event on the
    selected page or in the configured storage folder instead of at
    the root level (page 0). Custom templates ``Backend/Event/List.html`` and
    ``Backend/Schedule/List.html`` should render the partial
    ``Backend/Pagination`` and iterate over ``paginator.paginatedItems``.
*   **Notifications**: templates are looked up in ``view.templateRootPaths``
    (``view.templateRootPath`` was used before, and is still the fallback);
    attachments are attached as files instead of by public URL. The text of
    a sent notification is shown read-only as the recipient sees it: HTML
    rendered in a sandboxed frame (no scripts), plain text as text.
*   **Deprecated, removed in 5.0**: task records
    (``tx_t3events_domain_model_task``, processed by no code; the table is
    hidden in the backend, existing records are kept), the relation table
    ``tx_t3events_event_person_mm`` (no field uses it), the classes
    ``Task``, ``TaskRepository``, ``TaskRepositoryInterface``,
    ``TaskRepositoryTrait``, ``Controller\DownloadTrait`` (not used; the
    modules return the CSV download as response),
    ``Configuration\ExtensionConfiguration`` and
    ``Configuration\Module\*``. With the last two, 5.0 drops the dependency
    on ``dwenzel/t3extension-tools``.
*   **Frontend templates** are simple examples that render every field with
    a label. Templates and partials were rewritten: check custom templates
    that render t3events partials. Removed partials: ``Event/Properties``,
    ``EventLocation/Properties``, ``Location/Properties``,
    ``Organizer/Properties``, ``Person/Properties``,
    ``Performance/Properties``, ``TicketClass/Item``,
    ``TicketClass/Properties`` and ``Venue/Properties``; the ticket class
    list no longer contains the order form for wt_cart (``settings.order.*``).
    New partials: ``Event/Classification``, ``Common/LinkedTitle``,
    ``Common/Images`` and ``Common/Files``. CSS classes changed (prefix
    ``tx-t3events-``); the data attributes are kept. ``t3eventsBasic.css``
    is now a small file that only styles elements inside ``.tx-t3events``,
    and ``plugin.tx_t3events._CSS_DEFAULT_STYLE`` is removed. Several
    English labels were placeholders (e.g. "eventType") and are now
    readable.
*   **iCalendar downloads** of the detail views work again: the page types
    1481289580 (event) and 1481289579 (performance) render the plugins *Event
    list* and *Performance list* with the format ``ical``. Links need
    ``pluginName``, ``format="ical"`` and ``pageType`` (see
    :ref:`icalendar`). The templates ``List.ical``, the partial
    ``Performance/ICalendarItem.html`` and the unused classes
    ``View\IcalTrait``, ``View\Event\*Ical``, ``View\Performance\*Ical``
    and ``PatternReplacingTrait`` are removed; ``Event/ICalendarItem.html`` is now
    ``Event/ICalendarItem.ical``.

Changes in 4.0
==============

*   TYPO3 13.4 and 14.3, PHP 8.3 or later.
*   The plugins are content element types instead of plugins of type
    ``list`` (see the wizard above).
*   The combined plugin *Events* has no settings any more; use *Event list*
    and *Performance list*.
*   Records can only be stored in folders by default. Since 4.1, the
    extension setting ``allowRecordsOnStandardPages`` keeps records on
    standard pages (see :ref:`installation`).
*   Since 4.1 the field *Record storage page* is in the tab *Configuration*
    of the plugin form (4.0 did not show it; stored values were used
    nevertheless). Alternatively set the storage folder in TypoScript (see
    :ref:`plugin-storage`).
*   Signals and slots were replaced by PSR-14 events (see
    :ref:`developer-events`).
*   New: manual sorting, readable URLs, the option to render list plugins
    uncached (replaced by the lists with filter in 4.1), the
    console command ``t3events:seed-fixtures``.

Changes in 3.0
==============

*   TYPO3 12.4, PHP 8.1 – 8.4.
*   ``switchableControllerActions`` were removed in TYPO3 12; the plugins
    *Event list* and *Performance list* replace them (see the first wizard).
*   TypoScript files use the extension ``.typoscript``; backend modules use
    the module API of TYPO3 12.

Notes for developers who adapted classes of earlier versions are collected in
``UPGRADING.md`` in the repository.
