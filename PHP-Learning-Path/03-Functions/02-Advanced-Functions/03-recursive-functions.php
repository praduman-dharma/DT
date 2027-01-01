<?php
    # Recursive function - a function that calls itself.
    # It needs a condition that stops it, here $a <= 10.

    function recur($a)
    {
        if($a<=10)
        {
            echo "$a <br>";
            recur($a + 1);      // the function calls itself
        }
    }

    recur(1);                   // calling the function
?>