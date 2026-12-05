..  _developer:

==============
For developers
==============

..  toctree::
    :maxdepth: 2
    :titlesonly:

    ShowcaseFixtures

..  _developer-events:

PSR-14 events
=============

..  list-table::
    :header-rows: 1
    :widths: 35 30 35

    *   -   Event
        -   Dispatched
        -   Listeners can
    *   -   ``DWenzel\T3events\Events\QueryGeneratePreMatchEvent``
        -   In every demanded repository before the constraints are applied
            to the query (frontend and backend).
        -   Read and replace the query, the demand and the list of
            constraints (methods ``getConstrains()`` and ``setConstrains()``).
    *   -   ``DWenzel\T3events\Events\PerformanceListActionEvent``
        -   In the list action of the performance list.
        -   Read the result, settings, demand, content element data and
            visitor selection; add template variables with
            ``setOverwriteData()``.
    *   -   ``DWenzel\T3events\Events\GenericSignalEvent``
        -   Replacement of the former signals. Names: ``listAction``,
            ``showAction`` of the event and performance controllers and of
            the backend modules,
            ``handleEntityNotFoundError``.
        -   Check ``getClass()`` and ``getName()``; change the template
            variables with ``setArguments()``. For
            ``handleEntityNotFoundError``, set ``redirectUri`` in the
            arguments to redirect.

Example listener that restricts all event queries:

..  code-block:: php

    use DWenzel\T3events\Domain\Model\Dto\EventDemand;
    use DWenzel\T3events\Events\QueryGeneratePreMatchEvent;
    use TYPO3\CMS\Core\Attribute\AsEventListener;

    #[AsEventListener]
    final class OnlyFeaturedEvents
    {
        public function __invoke(QueryGeneratePreMatchEvent $event): void
        {
            if (!$event->getDemand() instanceof EventDemand) {
                return;
            }
            $query = $event->getQuery();
            $constraints = $event->getConstrains();
            $constraints[] = $query->equals('keywords', 'featured');
            $event->setConstrains($constraints);
        }
    }

..  _developer-viewhelpers:

ViewHelpers
===========

Namespace ``DWenzel\T3events\ViewHelpers``, used as ``ts`` in the default
templates.

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   -   ViewHelper
        -   Purpose
    *   -   ``ts:format.event.dateRange``
        -   Date range of all performances of an event (``event``,
            ``format``, ``startFormat``, ``endFormat``, ``glue``).
    *   -   ``ts:format.performance.dateRange``
        -   Date range of a performance.
    *   -   ``ts:format.date``
        -   Formats a date (DateTime, string or timestamp); formats with
            ``%`` use the strftime notation.
    *   -   ``ts:format.iCalendarText``, ``ts:format.iCalendarDateTime``
        -   Text and date values of iCalendar properties: text without HTML,
            with escaped special characters; a day and a time of day as UTC
            (``date``, ``time``, ``dateOnly``). See :ref:`icalendar`.
    *   -   ``ts:format.time``
        -   A time of day stored as seconds since midnight (admission,
            begin and end of a performance), e.g. ``36000`` as ``10:00``
            (``value``, ``format`` of ``date()``, default ``H:i``). The
            value is shown as entered, independent of the server's time
            zone. Use it instead of ``f:format.date`` for these fields.
    *   -   ``ts:event.performances``
        -   Deprecated. Date range or crucial status of the performances of an
            event (``type = dateRange|crucialStatus``).
    *   -   ``ts:location.count``, ``ts:location.unique``
        -   Number of distinct event locations of an event, or the locations.
    *   -   ``ts:findEvents``
        -   Events with a performance on a given day.
    *   -   ``ts:format.arrayToCsv``
        -   An array as one CSV line.
    *   -   ``ts:be.editUri``
        -   URL of the backend form of a record.
    *   -   ``ts:headerData``, ``ts:metaTag``, ``ts:titleTag``
        -   Head data, meta tag and page title. ``metaTag`` takes the
            attributes of the tag (``name``, ``property``, ``content``) and
            the options ``useCurrentDomain`` (URL of the request as content)
            and ``forceAbsoluteUrl`` (prepend the site URL). ``titleTag`` sets
            the page title through the page title provider
            ``config.pageTitleProviders.t3events``, which comes before the
            providers of the core and EXT:seo. Like all page title providers
            it has no effect in uncached plugins.

Notification service
====================

``DWenzel\T3events\Service\NotificationService`` renders Fluid templates and
sends them as e-mail (``notify()``, ``render()``, ``send()`` for stored
``Notification`` records). t3events itself does not send notifications; the
service is used by extensions based on t3events.

*   Templates are ``<folder>/<name>.html`` (folder ``Email`` by default) in
    the template root paths of the Extbase configuration
    (``view.templateRootPaths``, the highest key first); the single
    ``view.templateRootPath`` of earlier configurations is still read as
    fallback.
*   Attachments of a ``Notification`` (file references set with
    ``setAttachments()`` or ``addAttachment()`` before ``send()``) are
    attached as files with their name and MIME type. They are not stored:
    the property has no database column, so existing file references can be
    passed without changing their relation.

Development environment
=======================

The repository ``dwenzel/t3events-bundle`` provides a DDEV setup with one
TYPO3 instance per supported version. Testing is described in
``TESTING.md`` in the extension repository.
