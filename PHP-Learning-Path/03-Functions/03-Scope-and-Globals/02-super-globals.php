<?php
    # Super Global Variables
    # They are built into PHP and are available everywhere, also inside functions.

    // $GLOBALS - an array that holds every global variable.
    // The name of the variable is the key, so $a is $GLOBALS['a'].

    $a = 10;
    $b = 20;

    function display()
    {
        echo $GLOBALS['a'] . "<br>";         # With $GLOBALS we can use a global variable
                                             # inside a function, without the global keyword
        echo $GLOBALS['b'];
    }

    display();

    // Names of the Super Global Variables
    # $GLOBALS
    # $_SERVER
    # $_REQUEST
    # $_POST
    # $_GET
    # $_FILES
    # $_ENV
    # $_COOKIE
    # $_SESSION
?>
