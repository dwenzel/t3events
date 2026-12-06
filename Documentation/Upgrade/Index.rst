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

Notes for developers who adapted classes of earlier versions are collected in
``UPGRADING.md`` in the repository.
