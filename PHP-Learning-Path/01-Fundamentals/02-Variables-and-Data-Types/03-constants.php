<?php
    # Constants
    # A constant is a name for a value that can't be changed while the script runs.
    # Constant names have no $ sign and are written in UPPERCASE by convention.
    # They are case-sensitive: TAX and tax are two different names.

    # Example 1 - const (the usual way)
    // Syntax: const NAME = value;

    const PI = 3.141592;
    echo PI . "<br>";                     # 3.141592

    // const PI = 3.14;                   # Warning, a constant can't be defined again
    // PI = 3.14;                         # Error, a constant can't be changed

    # Example 2 - define()
    // Syntax: define("NAME", value);

    define("SITE_NAME", "GeekyShows");
    echo SITE_NAME . "<br>";              # GeekyShows

    # Example 3 - when do we need define()?
    // const works only at the top level of a file (or inside a class).
    // It can't be used inside an if block, a loop or a function. define() can.

    if (!defined("DEBUG_MODE")) {         # defined() checks if a constant exists
        define("DEBUG_MODE", "on");
    }
    echo DEBUG_MODE . "<br>";             # on

    // define() also accepts a value that is known only when the script runs.
    define("START_YEAR", date("Y"));
    echo START_YEAR . "<br>";             # the current year

    # Example 4 - a constant can hold an array

    const COLORS = ["Red", "Green", "Blue"];
    echo COLORS[1] . "<br>";              # Green

    # Example 5 - constants that PHP already has

    echo M_PI . "<br>";                   # 3.1415926535898, so PI is only an example here
    echo PHP_VERSION;                     # your PHP version

    # Note - older code
    // define("PI", 3.14, true) made a name that was not case-sensitive.
    // This was deprecated in PHP 7.3 and does not work in PHP 8.

    // For constants inside a class, see
    // 05-Object-Oriented-Programming/04-Advanced-OOP/03-class-constants.php
?>
