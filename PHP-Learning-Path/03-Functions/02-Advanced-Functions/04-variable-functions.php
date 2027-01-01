<?php
    # Variable Function - call a function by the name stored in a variable.

    function one()
    {
        echo "I am One <br>";
    }
    function two()
    {
        echo "I am Two <br>";
    }
    function three()
    {
        echo "I am Three <br>";
    }

    // $f_variable = "one";  // assign the function name to a variable
    $f_variable = "two";    // assign the function name to a variable
    $f_variable();         // call it with the $ sign


?>