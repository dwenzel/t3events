..  _developer:

==============
For developers
==============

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
            ``showAction`` and ``quickMenuAction`` of the event controller,
            ``showAction`` and ``quickMenuAction`` of the performance
            controller, ``listAction`` of the backend modules, and
            ``handleEntityNotFoundError``.
        -   Check ``getClass()`` and ``getName()``; change the template
            variables with ``setArguments()``. For
            ``handleEntityNotFoundError``, set ``redirectUri``, ``redirect``
            (action, controller, extension, arguments, pageUid, delay,
            statusCode) or ``forward`` in the arguments.

Example listener that restricts all event queries:

..  code-block:: php

    use DWenzel\T3events\Domain\Model\Dto\EventDemand;
    use DWenzel\T3events\Events\QueryGeneratePreMatchEvent;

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

Register it in ``Configuration/Services.yaml`` of your extension:

..  code-block:: yaml

    services:
      MyVendor\MySitepackage\EventListener\OnlyFeaturedEvents:
        tags:
          - name: event.listener
            identifier: 'my-sitepackage/only-featured-events'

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
        -   Date range of a performance (``performance``, ``format``,
            ``startFormat``, ``endFormat``, ``glue``).
    *   -   ``ts:format.date``
        -   Formats a date (``date``, ``format``, ``time``, ``base``);
            formats with ``%`` use the strftime notation.
    *   -   ``ts:event.performances``
        -   Deprecated. Date range or crucial status of the performances of an
            event (``type = dateRange|crucialStatus``).
    *   -   ``ts:location.count``, ``ts:location.unique``
        -   Number of distinct event locations of an event, or the locations.
    *   -   ``ts:format.arrayToCsv``
        -   An array as one CSV line (``source``, ``delimiter``, ``quote``).
    *   -   ``ts:be.editUri``
        -   URL of the backend form of a record (``table``, ``record``,
            ``module``).
    *   -   ``ts:headerData``
        -   Adds its content to the head data of the page.
    *   -   ``ts:metaTag``
        -   Adds a meta tag (``name``, ``property``, ``content``) to the head
            data if ``content`` is not empty. ``useCurrentDomain`` uses the URL
            of the current request as ``content``; ``forceAbsoluteUrl``
            prepends the site URL to a relative ``content``.
    *   -   ``ts:titleTag``
        -   Sets the page title to its content, with the page title provider
            ``EventPageTitleProvider`` (``config.pageTitleProviders.t3events``
            of the static template).
    *   -   ``ts:findEvents``
        -   Renders its content with the events of ``events`` that have a
            performance on the day of ``timestamp``, as variable ``as``.

Up to 3.0.2 ``ts:titleTag`` had no effect, the options of ``ts:metaTag`` were
ignored and ``ts:findEvents`` could not be used
(`#221 <https://github.com/dwenzel/t3events/issues/221>`__).

Notification service
====================

``DWenzel\T3events\Service\NotificationService`` renders Fluid templates and
sends them as e-mail (``notify()``, ``render()``, ``send()`` for stored
``Notification`` records). t3events itself does not send notifications; the
service is used by extensions based on t3events.

*   Templates are ``<view.templateRootPath>/<folder>/<name>.html`` (folder
    ``Email`` by default), using only the single ``view.templateRootPath`` of
    the Extbase configuration. ``templateRootPaths`` with several keys are not
    searched. Up to 3.0.2 ``render()`` passed the folder as format and the
    format as folder, and a folder ``null`` was not accepted
    (`#222 <https://github.com/dwenzel/t3events/issues/222>`__).
*   In ``notify()``, attachments given as an array (``templateName``,
    ``folderName``, ``variables``, ``fileName``, ``mimeType``) are rendered from
    templates and attached with name and MIME type.
*   Attachments of a ``Notification`` (file references set with
    ``setAttachments()`` or ``addAttachment()`` before ``send()``) are
    attached by their public URL. They are not stored: the property has no
    database column.

Development environment
=======================

The repository ``dwenzel/t3events-bundle`` provides a DDEV setup with one
TYPO3 instance per supported version.
