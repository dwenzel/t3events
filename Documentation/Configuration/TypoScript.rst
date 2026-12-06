..  _typoscript:

======================
TypoScript (reference)
======================

The static template *Events (t3events)* contains the frontend configuration
(``Configuration/TypoScript/constants.typoscript`` and ``setup.typoscript``).
The backend modules are configured in
``Configuration/TypoScript/Module/setup.typoscript``, which ``ext_localconf.php``
registers as global TypoScript (no include needed).

..  contents::
    :local:
    :depth: 1

Constants
=========

..  list-table::
    :header-rows: 1
    :widths: 45 55

    *   -   Constant
        -   Default and meaning
    *   -   ``plugin.tx_t3events.view.templateRootPath``
        -   ``EXT:t3events/Resources/Private/Templates/``
    *   -   ``plugin.tx_t3events.view.partialRootPath``
        -   ``EXT:t3events/Resources/Private/Partials/``
    *   -   ``plugin.tx_t3events.view.layoutRootPath``
        -   ``EXT:t3events/Resources/Private/Layouts/``
    *   -   ``plugin.tx_t3events.persistence.storagePid``
        -   empty. Storage folder of the plugins (see :ref:`plugin-storage`).
    *   -   ``plugin.tx_t3events.settings.detail.errorHandling``
        -   ``pageNotFoundHandler``. Behaviour if the record of a detail view
            is not found, see `Error handling`_.
    *   -   ``plugin.tx_t3events.settings.event.search.fields``
        -   ``headline,subtitle,teaser,description,keywords``
    *   -   ``plugin.tx_t3events.settings.performance.search.fields``
        -   ``event.headline,event.subtitle,event.teaser,event.description,event.keywords``

Settings
========

All paths are below ``plugin.tx_t3events.settings``. See
:ref:`plugin-settings-merge` for how they are combined with the plugin
options.

..  list-table::
    :header-rows: 1
    :widths: 45 15 40

    *   -   Setting
        -   Default
        -   Meaning
    *   -   ``event.list.paginate``
        -   ``1``
        -   Paginate event lists.
    *   -   ``event.list.itemsPerPage``
        -   (``5``)
        -   Items per page. Not set in the default TypoScript.
    *   -   ``event.list.dummyImage``
        -   ``EXT:t3events/Resources/Public/Images/dummy-image.png``
        -   Image for events without image in lists.
    *   -   ``event.list.image.width``, ``.height``
        -   ``120``, ``120``
        -   Image size in lists.
    *   -   ``event.list.search.fields``
        -   constant
        -   Fields searched by the search term.
    *   -   ``event.single.dummyImage``
        -   dummy image
        -   Image for events without image in the detail view.
    *   -   ``event.single.image.width``, ``.height``
        -   ``200``, ``200``
        -   Image size in the detail view.
    *   -   ``event.single.eventLocation.image.width``, ``.height``
        -   ``290m``, ``200``
        -   Image of the event location.
    *   -   ``event.single.plan.image.width``, ``.height``
        -   ``290m``, ``450``
        -   Seating plan of a performance.
    *   -   ``event.detail.media.image.maxWidth``, ``.maxHeight``
        -   ``500``, ``300``
        -   Images in the detail view.
    *   -   ``event.detail.errorHandling``
        -   constant
        -   See `Error handling`_ (copied to ``event.show``).
    *   -   ``performance.list.order``
        -   ``date|asc,begin|asc``
        -   Default order of performance lists (overridden by the plugin
            option, see :ref:`plugin-sorting`).
    *   -   ``performance.list.search.fields``
        -   constant
        -   Fields searched by the search term.
    *   -   ``performance.detail.media.image.maxWidth``, ``.maxHeight``
        -   ``500``, ``300``
        -   Images of the performance detail view.
    *   -   ``iCalendar.showLinks``
        -   constant, ``0``
        -   Links to the iCalendar downloads in the detail views (see
            :ref:`icalendar`).
    *   -   ``debug.settings``, ``debug.list.events``, ``debug.list.demand``
        -   ``0``
        -   Output the settings, the events or the demand with
            ``f:debug`` in the event list.

Settings without a field in the plugin form can be used to set demand
properties, e.g. ``offset``, ``storagePages``, ``audiences``, ``sortBy`` and
``sortDirection`` (see :ref:`plugin-demand`).

..  _typoscript-error-handling:

Error handling
==============

``settings.event.show.errorHandling`` and
``settings.performance.show.errorHandling`` define what happens if the record
of a detail view does not exist, is hidden or outside its start/stop time.
Without a value for ``show``, the value of ``detail`` is used (the constant
``plugin.tx_t3events.settings.detail.errorHandling``):

``redirectToListView``
    Redirect to the list action.

``redirectToPage,<uid>[,<status>]``
    Redirect to the page with this uid, optionally with an HTTP status, e.g.
    ``redirectToPage,12,301``.

``pageNotFoundHandler`` (default)
    Shows the "page not found" handling of the site (HTTP status 404, see
    the error handling of the site configuration).

Any other value
    Dispatches the event ``handleEntityNotFoundError`` (see
    :ref:`developer-events`). A listener can set a redirect or a forward.
    With ``pageNotFoundHandler``, the 404 is only shown if no listener did.

An empty value disables the error handling; the exception of Extbase is not
caught.

Other objects
=============

``page.includeCSS.t3eventsBasic``
    Minimal CSS for the default templates,
    ``EXT:t3events/Resources/Public/Css/t3eventsBasic.css``. It only affects
    elements inside ``.tx-t3events``. Assumes the page object is named
    ``page``. Remove it with ``page.includeCSS.t3eventsBasic >``.

``pagePerformanceICS``, ``pageEventICS``
    Page types 1481289579 (performance) and 1481289580 (event) for
    iCalendar downloads of a detail view (see :ref:`icalendar`). They render
    the plugins *Performance list* and *Event list* with the format
    ``ical`` and send the file as ``performance.ics`` / ``event.ics``.

..  _template-layouts:

Template layouts (page TSconfig)
================================

The field *Template Layout* lists the layouts defined in page TSconfig of
the page with the plugin:

..  code-block:: typoscript

    tx_t3events.templateLayouts {
        2 = Short List (Schedule)
        10 = LLL:EXT:my_sitepackage/Resources/Private/Language/locallang_be.xlf:layout.teaser
    }

and in ``$GLOBALS['TYPO3_CONF_VARS']['EXT']['t3events']['templateLayouts']``
as a list of ``[label, value]`` pairs. The selected key is available as
``{settings.templateLayout}`` in the templates.

t3events adds the layout ``2`` (short performance list) with its page
TSconfig (``Configuration/page.tsconfig``). Earlier 4.0 versions did not
find this file on case-sensitive file systems; there, add the definition
above to your page TSconfig.

..  _typoscript-modules:

Backend modules
===============

Both modules show the page tree. They list the records of the page selected
in the tree and of its subpages. The TypoScript of the selected page applies,
so the configuration can be overridden on a page with a TypoScript record.

The modules read ``module.tx_t3events``:

..  list-table::
    :header-rows: 1
    :widths: 50 50

    *   -   Path
        -   Meaning
    *   -   ``persistence.recursive``
        -   ``99``. Levels of subpages below the selected page whose records
            are listed.
    *   -   ``persistence.storagePid``
        -   Not set. If set, the modules list the records of this folder,
            independent of the page selected in the tree. New events are
            created in this folder, otherwise on the page selected in the
            tree.
    *   -   ``settings.event.list.maxItems``,
            ``settings.schedule.list.maxItems``
        -   Maximum number of rows (not set by default).
    *   -   ``settings.event.list.itemsPerPage``,
            ``settings.schedule.list.itemsPerPage``
        -   ``25``. Rows per page of the list; ``0`` shows all rows without
            page browser. The CSV download always contains all rows of the
            filter.
    *   -   ``settings.event.list.filter.*``,
            ``settings.schedule.list.filter.*``
        -   Options of the filter form: ``genre``, ``venue``, ``audience``,
            ``eventType`` (``all`` or empty: all records, or a list of uids)
            and ``periods`` (``futureOnly,pastOnly,all``). The default is
            ``all``. In earlier 4.0 releases ``all`` hid the field.
    *   -   ``settings.event.list.search.fields``,
            ``settings.schedule.list.search.fields``
        -   Fields searched by the search term.
    *   -   ``settings.schedule.list.order``
        -   Order of the schedule list, for example ``date|asc,begin|asc``.
    *   -   ``view.templateRootPaths`` etc.
        -   Template paths of the modules. Default:
            ``EXT:t3events/Resources/Private/Templates/Backend/``.

In 4.0.0 the modules do not work in TYPO3 14 (see
:ref:`known-problems`).
