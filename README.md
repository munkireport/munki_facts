Munki Conditions Module
=======================

Provides the results of [munki conditions](https://github.com/munki/munki/wiki/Conditional-Items), allowing admins to easily generate their own reportable datapoints without creating custom MunkiReport modules. Condition scripts are even easier to create using [munki-facts](https://github.com/munki/munki-facts).

Admin-Provided Condition scripts are found in `/usr/local/munki/conditions`.
The results of these scripts are stored in the 'Conditions' dictionary in `/Library/Managed Installs/ManagedInstallReport.plist`.

Both keys and values are truncated to 65,535 characters.

## Table Schema

* serial_number - VARCHAR(255) - Machine serial number
* fact_key - VARCHAR(255) - Condition / fact key
* fact_value - TEXT - Condition / fact value

This module is mostly based on work by clburlison, erikng, bochoven and more.
