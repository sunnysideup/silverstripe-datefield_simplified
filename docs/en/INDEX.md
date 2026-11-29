datefield simplified
================================================================================

A simple date field.  It does not add a calendar (use DateField for this),
but you can type any date you like (e.g. today, yesterday, +2 weeks, 11/12/2014,11-23-2015, etc... )
and it is likely to understand what you mean.

This is great for dates that are not close to a particular default date (e.g. DOB) where using a calendar
is more hassle than purpose.


Developer
-----------------------------------------------
Nicolaas Francken [at] sunnysideup.co.nz


Requirements
-----------------------------------------------
see composer.json


Installation Instructions
-----------------------------------------------
1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).

## Outstanding issues (Silverstripe 6 review)
- src/SimpleDateField_Editable.php: `Icon()` path `userforms/images/editabledatefield.png` is probably missing in userforms 7 (use `private static $icon`); minor.
- src/SimpleDateField_Editable.php: `getFieldConfiguration()` is likely not part of the userforms 7 API (settings should move to `getCMSFields()`), so extra date settings may not appear in the CMS; minor.
- tests/DatefieldSimplifiedTest.php: not reviewed or run; minor.
