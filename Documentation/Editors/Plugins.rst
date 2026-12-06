..  _editors-plugins:

=======
Plugins
=======

t3events provides its plugins as plugins of the content element *General
Plugin*. In the page module, click *Create new content*, open the tab
*Plugins* and choose *General Plugin*. In the tab *Plugin* of the new content
element, select the plugin in the field *Selected Plugin*.

..  list-table::
    :header-rows: 1
    :widths: 25 75

    *   -   Plugin
        -   Use
    *   -   Events: List
        -   One entry per event, with the date range of its performances.
            Also renders the detail view of an event: insert it on the
            detail page, too.
    *   -   Performances: List
        -   One entry per performance (date). Links to the detail view of the
            event, so its detail page needs an *Events: List* plugin.
    *   -   Events
        -   Combined plugin of earlier versions. It has no plugin options and
            always shows an event list. Use *Events: List* instead (see
            :ref:`upgrade`).

The plugin titles may be shown without a label in the backend (see
:ref:`known-problems`).

Configuring a plugin
====================

The settings are in the tab *Plugin*, field *Plugin Options*, divided into
four sheets. Both list plugins use the same form; some fields only apply to
one of them. :ref:`flexform-reference` lists every field with its exact
effect.

Once a plugin has been saved, its empty fields replace the TypoScript
settings of the same name (see :ref:`plugin-settings`).

Settings
--------

*sort by*
    Order of the list: by date (ascending or descending) or by title.
    *Title* only works for performance lists.

*Items count (max)*
    Maximum number of items. Empty means 100. In paginated event lists this
    is the maximum number of items of all pages together.

*Plugin Namespace*
    Leave empty. Changing it breaks the links between list and detail view.

*Don't cache plugin contents*
    Has no effect.

Constraints
-----------

*Status*, *exclude selected statuses*
    Show only performances with the selected statuses, or all except them.
    Only performance lists; event lists ignore these fields.

*Period*
    *all*, *future only*, *past only* or *specific*. The graphic below the
    field shows which dates are included. With *specific*, choose whether the
    range is given in days, months, years (relative to today) or as fixed
    dates.

*respect end date*
    Takes the end date of performances into account, so an event that has
    started but not ended counts as upcoming.

*Conjunction*
    Whether a record must match one (*Or*) or all (*And*) of the selected
    values. In performance lists this applies within each field (venues,
    genres, event types, categories), and the fields are combined with *And*.
    In event lists the values of all these fields form one group: with *Or*
    an event is listed if it matches any selected value of any field.

*Venues*, *Genres*, *Event types*, *Categories*
    Restrict the list to records with these values. Empty means no
    restriction.

Template
--------

*Template Layout*
    Alternative layout of the list, if the integrator provides one.

*Hide plugin content if empty result*
    In event lists, no message is shown if nothing is found. Performance
    lists ignore the field.

Pages
-----

*List Page*
    Target of the "back to list" link in the detail view of an event.

*Detail Page*
    Page with an *Events: List* plugin that renders the detail view. Required
    for links from the list.

*Back Page*
    Has no effect.

Which records are shown
=======================

The plugin shows records from the folder selected in *Record Storage Page*
(tab *Plugin*, with *Recursive* also from its subfolders) or, if the field is
empty, from the storage folder configured by the integrator in TypoScript
(see :ref:`plugin-storage`). Performance lists only respect the storage folder
if the extension setting ``respectPerformanceStoragePage`` is on. Hidden
records and records outside their start and stop time are never shown.
