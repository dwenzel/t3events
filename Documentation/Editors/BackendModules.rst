..  _editors-modules:

===============
Backend modules
===============

The main module *Events* contains the modules *Events* and *Schedules*. They
have no page tree; which records they list depends on the TypoScript
configuration (see :ref:`typoscript-modules` and :ref:`known-problems`). The
*List* module on the storage folder is an alternative.

Events
    Lists events with ID, title, event type, genres and audience. Hidden
    events are not listed. The title and the edit icon open the event in the
    form. The button *New Event* in the doc header opens the form for a new
    event.

Schedules
    Lists performances with ID, date, location, event type and status. The
    edit icon opens the performance in the form.

Both modules have a filter form above the list:

Subject
    Search term, searched in the headline and subtitle of the event.

Period
    *upcoming*, *past* or *all*. Without a selection, the period is not
    restricted.

The module *Events* also has filter fields for genre, venue, audience and
event type, from the release after 3.0.2; in 3.0.2 they are missing with
the default configuration (see :ref:`known-problems`). The selection is
stored for each backend user and is still active after a new login; *reset*
clears it. Up to 3.0.2 the selection was lost with the next request.

Editors need access to the modules in their backend user group (Access
Lists > Modules). In t3events 3.0.0 the modules cannot be granted to groups;
this is fixed in 3.0.1.
