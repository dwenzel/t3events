..  _installation:

============
Installation
============

Requirements
============

..  list-table::
    :header-rows: 1

    *   -   t3events
        -   TYPO3
        -   PHP
        -   Branch
    *   -   4.x
        -   13.4, 14.3
        -   8.3 – 8.5
        -   ``main``
    *   -   3.x
        -   12.4
        -   8.1 – 8.4
        -   ``support/typo3-v12``
    *   -   2.x
        -   11.5
        -   7.4 – 8.3
        -   ``support/typo3-v11``

This manual describes 3.x. t3events 3.x requires ``dwenzel/t3extension-tools``
``^4.0``. Composer and the TYPO3 Extension Repository resolve it
automatically.

Installing the extension
========================

With Composer:

..  code-block:: bash

    composer require dwenzel/t3events:^3.0

Without Composer, install the extension *t3events* (and
*t3extension_tools*) from the TYPO3 Extension Repository in the extension
manager.

Then update the database schema (Admin Tools > Maintenance > Analyze
Database Structure, or ``vendor/bin/typo3 extension:setup``).

When updating from 2.x, run the upgrade wizards described in
:ref:`upgrade`.

First setup
===========

#.  **Include the TypoScript.** Add the static template *Events (t3events)*
    to the TypoScript record of your site (field *Include static (from
    extensions)*), after the content rendering (*Fluid Content Elements*).

#.  **Create a storage folder** for the records, e.g. "Events". The records
    can also be stored on standard pages, except persons and person types.

#.  **Set the storage folder** for the plugins in the TypoScript constants:

    ..  code-block:: typoscript

        plugin.tx_t3events.persistence.storagePid = 42

    Alternatively select the folder in the field *Record Storage Page* of
    each plugin (tab *Plugin*), which takes precedence (see
    :ref:`plugin-storage`).

#.  **Create the pages**: a list page and a detail page. Insert the plugin
    *Events: List* on both. On the list page, select the detail page in the
    sheet *Pages* of the plugin options. The plugin on the detail page needs
    no further settings.

#.  **Create records** in the storage folder: event types, genres, locations
    and so on, then the events with their performances (see :ref:`editors`).

Extension configuration
=======================

Admin Tools > Settings > Extension Configuration > t3events:

..  list-table::
    :header-rows: 1
    :widths: 30 15 55

    *   -   Option
        -   Default
        -   Effect
    *   -   ``respectPerformanceStoragePage``
        -   off
        -   If off, performance lists and the *Schedules* module show
            performances from **all** pages of the installation. Turn it on
            to restrict them to the storage folder like event lists.
    *   -   ``showEventModule``
        -   on
        -   Has no effect; the modules are always registered. Removed after
            3.0.2.
