..  _typoscript:

======================
TypoScript (reference)
======================

The static template *Events (t3events)* contains the configuration of the
plugins and of the backend modules
(``Configuration/TypoScript/constants.typoscript`` and ``setup.typoscript``).
The older copies ``constants.txt`` and ``setup.txt`` in the same folder are
loaded as well; they contain the same configuration except for the backend
modules. The files ``ext_typoscript_constants.txt`` and
``ext_typoscript_setup.txt`` are not loaded by TYPO3 12.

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
        -   ``pageNotFoundHandler``. Behaviour if the record of a detail
            view is not found, see `Error handling`_.
    *   -   ``plugin.tx_t3events.settings.event.search.fields``
        -   ``headline,subtitle,teaser,description,keywords``
    *   -   ``plugin.tx_t3events.settings.performance.search.fields``
        -   ``event.headline,event.subtitle,event.teaser,event.description,event.keywords``

Settings
========

All paths are below ``plugin.tx_t3events.settings``. See
:ref:`plugin-settings` for how they are combined with the plugin options.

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
    *   -   ``event.list.showSortBy``
        -   ``1``
        -   Show the sort form for visitors in event lists (see
            :ref:`plugin-visitor` and :ref:`plugin-caching`).
    *   -   ``event.list.dummyImage``
        -   ``EXT:t3events/Resources/Public/Images/dummy-image.png``
        -   Image for events without image in lists.
    *   -   ``event.list.image.width``, ``.height``
        -   ``120``, ``120``
        -   Image size in lists.
    *   -   ``event.list.search.fields``
        -   constant
        -   Fields searched by the search term.
    *   -   ``event.list.search.radius``,
            ``performance.list.search.radius``
        -   ``km``, 50 to 1000 km
        -   Unit and options of a radius search. Not used by the default
            templates of the lists.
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
        -   Default order of performance lists (only while the plugin
            options have not been saved, see :ref:`plugin-sorting`).
    *   -   ``performance.list.search.fields``
        -   constant
        -   Fields searched by the search term.
    *   -   ``performance.detail.media.image.maxWidth``, ``.maxHeight``
        -   ``500``, ``300``
        -   Images of the performance detail view.
    *   -   ``performance.detail.errorHandling``
        -   constant
        -   Not used: the detail view of performances reads
            ``performance.show.errorHandling``, which is not set.
    *   -   ``performance.quickMenu.showSearchField``
        -   ``1``
        -   Search field of the quick menu (see :ref:`plugin-visitor`).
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

``settings.event.show.errorHandling`` defines what happens if the event of a
detail view does not exist, is hidden or outside its start/stop time. By
default it is copied from ``settings.event.detail.errorHandling`` (the
constant ``plugin.tx_t3events.settings.detail.errorHandling``). The detail
view of performances reads ``settings.performance.show.errorHandling`` and,
if it is not set, ``settings.performance.detail.errorHandling`` (the same
constant).

``redirectToListView``
    Redirect to the list action.

``redirectToPage,<uid>[,<status>]``
    Redirect to the page with this uid, optionally with an HTTP status, e.g.
    ``redirectToPage,12,301``.

``pageNotFoundHandler`` (default)
    Dispatches the event ``handleEntityNotFoundError`` (see
    :ref:`developer-events`). A listener can set a redirect or a forward. If
    no listener does, the 404 page of the site is shown. Up to 3.0.2 the
    exception of Extbase was not caught
    (`#216 <https://github.com/dwenzel/t3events/issues/216>`__).

Any other value
    Dispatches the event ``handleEntityNotFoundError``. If no listener sets a
    redirect or a forward, the exception of Extbase is not caught.

An empty value disables the error handling.

Other objects
=============

``page.includeCSS.t3eventsBasic``
    Basic CSS ``EXT:t3events/Resources/Public/Css/t3eventsBasic.css``.
    Assumes the page object is named ``page``. Remove it with
    ``page.includeCSS.t3eventsBasic >``.

``plugin.tx_t3events._CSS_DEFAULT_STYLE``
    Some default styles for tables and forms.

``lib.dateMe``
    Date format helper (``strftime`` ``%a, %d.%m.%y``), not used by the
    default templates.

``lib.tx_t3events.contentElementRendering``
    Renders the content elements of an event in the detail view.

``pagePerformanceICS``, ``pageEventICS``
    Page types 1481289579 (performance) and 1481289580 (event) for
    iCalendar downloads (see :ref:`icalendar`).

..  _template-layouts:

Template layouts (page TSconfig)
================================

The field *Template Layout* lists the layouts defined in page TSconfig of
the page with the plugin:

..  code-block:: typoscript

    tx_t3events.templateLayouts {
        2 = Short List (Schedule)
        20 = LLL:EXT:my_sitepackage/Resources/Private/Language/locallang_be.xlf:layout.teaser
    }

and in ``$GLOBALS['TYPO3_CONF_VARS']['EXT']['t3events']['templateLayouts']``
as a list of ``[label, value]`` pairs. The selected key is available as
``{settings.templateLayout}`` in the templates.

t3events adds the layout ``2`` (short performance list) with its page
TSconfig ``Configuration/TSConfig/PageTSConfig.ts``. Up to 3.0.2
``ext_localconf.php`` included the file with a different spelling of the
path, so it was not found on case-sensitive file systems
(`#218 <https://github.com/dwenzel/t3events/issues/218>`__); there, add the
definition above to your page TSconfig. The key ``10`` is used by the default performance template for a
section that does not exist; do not define a layout ``10``.

..  _typoscript-modules:

Backend modules
===============

The modules have no page tree and read ``module.tx_t3events`` from the
static template:

..  list-table::
    :header-rows: 1
    :widths: 50 50

    *   -   Path
        -   Meaning
    *   -   ``persistence.storagePid``
        -   Not set by the static template. Folder whose records the
            modules list.
    *   -   ``settings.event.list.filter.*``,
            ``settings.schedule.list.filter.*``
        -   Options of the filter form: ``genre``, ``venue``, ``audience``,
            ``eventType`` (``all`` or empty: all records, or a list of uids)
            and ``periods`` (``futureOnly,pastOnly,all``). The default is
            ``all``. Up to 3.0.2 ``all`` hid the field.
    *   -   ``settings.event.list.search.fields``,
            ``settings.schedule.list.search.fields``
        -   Fields searched by the search term (``headline,subtitle`` and
            ``event.headline,event.subtitle``).
    *   -   ``view.templateRootPaths`` etc.
        -   Template paths of the modules. Default:
            ``EXT:t3events/Resources/Private/Templates/`` (the templates are
            in the subfolder ``Backend``).

Without ``persistence.storagePid`` Extbase uses its default storage page in
the backend (see :ref:`known-problems`).
