# Silverstripe datefield simplified module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-datefield_simplified.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-datefield_simplified)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-datefield_simplified/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-datefield_simplified/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-datefield_simplified/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-datefield_simplified?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/datefield_simplified/version)](https://packagist.org/packages/sunnysideup/datefield_simplified)
[![License](https://poser.pugx.org/sunnysideup/datefield_simplified/license)](https://packagist.org/packages/sunnysideup/datefield_simplified)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/datefield_simplified/d/monthly)](https://packagist.org/packages/sunnysideup/datefield_simplified)


## TL;DR

A simple date field.  It does not add a calendar (use DateField for this),
but you can type any date you like (e.g. today, yesterday, +2 weeks, 11/12/2014,11-23-2015, etc... )
and it is likely to understand what you mean.

This is great for dates that are not close to a particular default date (e.g. DOB) where using a calendar
is more hassle than purpose.

### Developer

Nicolaas Francken [at] sunnysideup.co.nz

### Installation Instructions

1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).

### Outstanding issues (Silverstripe 6 review)

- src/SimpleDateField_Editable.php: `Icon()` path `userforms/images/editabledatefield.png` is probably missing in userforms 7 (use `private static $icon`); minor.
- src/SimpleDateField_Editable.php: `getFieldConfiguration()` is likely not part of the userforms 7 API (settings should move to `getCMSFields()`), so extra date settings may not appear in the CMS; minor.
- tests/DatefieldSimplifiedTest.php: not reviewed or run; minor.


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/datefield_simplified
```

### Configuration



In the `_config` folder you will find the `datefield_simplified.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `datefield_simplified.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
