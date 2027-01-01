<?php
    # Nested function - a function inside another function
    function outer_display()
    {
        echo "I am Outer function <br>";
        function inner_display()
        {
            echo "I am Inner function <br>";
        }
    }

    outer_display();
    inner_display();

    // The inner function exists only after the outer function has run,
    // so call the outer function first.
?>