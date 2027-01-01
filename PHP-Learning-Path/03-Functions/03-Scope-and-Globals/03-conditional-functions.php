<?php
    # Conditional Function - a function defined inside an if block.
    # It can't be called before its definition.

    // if(TRUE)
    // {
    //     function display()
    //     {
    //         echo "Conditional Function";
    //     }
    // }

    // display();

    # Calling the function with a condition

    if(TRUE)
    {
        function display()
        {
            echo "Conditional Function";
        }
    }

    if(TRUE)            // Calling the function with a condition
    {
        display();
    }

?>