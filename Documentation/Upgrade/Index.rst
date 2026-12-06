..  _upgrade:

=======
Upgrade
=======

Upgrading from 2.x
==================

#.  Update the extension (TYPO3 12.4, PHP 8.1 or later, see
    :ref:`installation`).
#.  Update the database schema. 3.0 adds no columns.
#.  Run the upgrade wizards below in Admin Tools > Upgrade > Upgrade Wizard
    or with ``vendor/bin/typo3 upgrade:run <identifier>``.
#.  Check the plugins and custom code against the changes below.

Upgrade wizards
===============

..  list-table::
    :header-rows: 1
    :widths: 35 65

    *   -   Wizard (identifier)
        -   Effect and when it is needed
    *   -   Migrate switchableControllerActions to dedicated plugins
            (``t3eventsSwitchableControllerActionsPluginUpdater``)
        -   Converts content elements of the combined plugin *Events* by their
            former mode: list and detail of events to *Events: List*, of
            performances to *Performances: List*, and removes the mode from
            the plugin options. Elements that showed a quick menu or have no
            mode stored are not changed; they keep the plugin *Events*, which
            shows an event list. Needed when updating from 2.x.
    *   -   Update legacy file fields of event records
            (``t3eventsLegacyFileFieldUpdateWizard``)
        -   Converts images of event locations and seating plans of
            performances stored as file names (``uploads/tx_t3events/``) to
            file references. Only for very old installations.

Changes in 3.0
==============

*   TYPO3 12.4, PHP 8.1 – 8.4, ``dwenzel/t3extension-tools`` ``^4.0``.
*   ``switchableControllerActions`` were removed in TYPO3 12; the plugins
    *Events: List* and *Performances: List* replace them (see the first
    wizard). The combined plugin *Events* has no plugin options any more.
*   Signals and slots were replaced by PSR-14 events (see
    :ref:`developer-events`).
*   Categories of events use the TCA type ``category``.
*   TypoScript files use the extension ``.typoscript``; backend modules use
    the module API of TYPO3 12.
*   3.0.1: the backend modules can be granted to backend user groups.

Changes after 3.0.2
===================

These fixes change what existing plugins show (see :ref:`known-problems`):

*   **Empty plugin options** no longer replace TypoScript settings of the
    same name. Plugins whose options were saved with empty fields now use
    the TypoScript settings again.
*   **Statuses** apply to event lists as well: an event is listed if one of
    its performances matches.
*   **Period *specific***: the range starts at *Start* and lasts *Duration*;
    the end is not included (7 days are 7 days). Ranges that were set up as
    "days from today to the end" select more days now.
*   **Paginated event lists** show at most *Items count (max)* items on all
    pages together, and all items without it (before: at most 100).
*   **Missing records in detail views** show the 404 page of the site.
*   **iCalendar page types** render the list plugins with the format
    ``ical``. Links that set ``controller`` and ``action`` in the namespace
    ``tx_t3events_events`` no longer reach them (see :ref:`icalendar`).

Notes for developers who adapted classes of earlier versions are collected in
``UPGRADING.md`` in the repository.
