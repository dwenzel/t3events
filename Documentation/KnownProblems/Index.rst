..  _known-problems:

==============
Known problems
==============

Known problems of 4.0 and their issues on GitHub:

..  list-table::
    :header-rows: 1
    :widths: 60 40

    *   -   Problem
        -   Issue
    *   -   Backend modules: not shown in TYPO3 14 and not grantable to
            backend groups.
        -   Fixed in 4.0.1, pull request
            `#152 <https://github.com/dwenzel/t3events/pull/152>`__
    *   -   Backend modules: frontend template rendered or exception in the
            module *Schedules*, no records listed (TYPO3 14).
        -   Fixed in 4.0.1, see
            `#154 <https://github.com/dwenzel/t3events/issues/154>`__
    *   -   Backend modules: filter fields for genre, venue, audience and
            event type never shown; actions registered without
            implementation; extension setting ``showEventModule`` without
            effect.
        -   Fixed in the next 4.0.x release, see
            `#154 <https://github.com/dwenzel/t3events/issues/154>`__
    *   -   Backend modules: selection of the filter lost on the next
            request; no page browser and no CSV download; *New Event* in
            the doc header creates the event at the root level (page 0)
            when no page is selected.
        -   Fixed in the next 4.0.x release, see
            `#154 <https://github.com/dwenzel/t3events/issues/154>`__
    *   -   Plugin settings without or with unexpected effect: sorting by
            title and statuses in event lists, conjunction, period
            *specific*, empty plugin options, default limit, pagination of
            performance lists, labels, page TSconfig, plugin icons, field
            *Record storage page*.
        -   Fixed in the next 4.0.x release, see
            `#155 <https://github.com/dwenzel/t3events/issues/155>`__
    *   -   Paginated lists ignore *Items count (max)* and count at most
            1000 records.
        -   Fixed in the next 4.0.x release, see
            `#239 <https://github.com/dwenzel/t3events/issues/239>`__
    *   -   Combined plugin *Events* without settings; order of the upgrade
            wizards not enforced.
        -   Fixed in the next 4.0.x release (wizard
            ``t3eventsPluginMigration``), see
            `#156 <https://github.com/dwenzel/t3events/issues/156>`__
    *   -   Detail views: missing records give a 301 redirect (events) or an
            exception (performances); ``pageNotFoundHandler`` not
            implemented.
        -   Fixed in the next 4.0.x release, see
            `#157 <https://github.com/dwenzel/t3events/issues/157>`__
    *   -   Filter form: radius search and category filter do not work. The
            plugins *Event list with filter* and *Performance list with filter*
            replace the quick menu (no radius search).
        -   Fixed in the next 4.0.x release, see
            `#156 <https://github.com/dwenzel/t3events/issues/156>`__,
            `#158 <https://github.com/dwenzel/t3events/issues/158>`__
    *   -   Visitor selection applies to all lists of the site and can end up
            in the page cache; sorting replaces the stored filter.
        -   Fixed in the next 4.0.x release, see
            `#158 <https://github.com/dwenzel/t3events/issues/158>`__
    *   -   Frontend findings of the showcase: status filter of event lists,
            times one hour off, missing labels, link target of performance
            lists not explained.
        -   Fixed in the next 4.0.x release, see
            `#138 <https://github.com/dwenzel/t3events/issues/138>`__
    *   -   Unused code, iCalendar page types not working.
        -   `#159 <https://github.com/dwenzel/t3events/issues/159>`__
