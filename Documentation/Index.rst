..  _start:

======
Events
======

:Extension key:
    t3events

:Package name:
    dwenzel/t3events

:Version:
    |release|

:Language:
    en

:Author:
    Dirk Wenzel, Michael Kasten and contributors

:License:
    This document is published under the
    `Creative Commons BY 4.0 <https://creativecommons.org/licenses/by/4.0/>`__
    license.

:Rendered:
    |today|

----

t3events manages events and their dates (performances) and displays them
with list and detail views. Editors maintain events in storage folders,
integrators place list plugins with predefined filters and sorting on pages.

This manual describes version 3.x for TYPO3 12.4. Version 4.x for TYPO3 13.4
and 14 is described in the
`manual of the main version <https://docs.typo3.org/p/dwenzel/t3events/main/en-us/>`__.

----

..  card-grid::
    :columns: 1
    :columns-md: 2
    :gap: 4
    :class: pb-4
    :card-height: 100

    ..  card:: Introduction

        What t3events does, the records it manages and how lists are built.

        ..  card-footer:: :ref:`Introduction <introduction>`
            :button-style: btn btn-secondary stretched-link

    ..  card:: Installation

        Requirements per version line, installation and a first setup.

        ..  card-footer:: :ref:`Installation <installation>`
            :button-style: btn btn-secondary stretched-link

    ..  card:: For editors

        Records, the plugin form and the backend modules.

        ..  card-footer:: :ref:`For editors <editors>`
            :button-style: btn btn-secondary stretched-link

    ..  card:: Configuration

        How the plugins select, filter and sort, settings and TypoScript
        reference, templates.

        ..  card-footer:: :ref:`Configuration <configuration>`
            :button-style: btn btn-secondary stretched-link

    ..  card:: Upgrade

        Upgrade wizards and changes when coming from 2.x.

        ..  card-footer:: :ref:`Upgrade <upgrade>`
            :button-style: btn btn-secondary stretched-link

    ..  card:: For developers

        PSR-14 events, ViewHelpers and notifications.

        ..  card-footer:: :ref:`For developers <developer>`
            :button-style: btn btn-secondary stretched-link

..  toctree::
    :maxdepth: 2
    :titlesonly:
    :hidden:

    Introduction/Index
    Installation/Index
    Editors/Index
    Configuration/Index
    Upgrade/Index
    Developer/Index
    KnownProblems/Index
    Credits/Index
