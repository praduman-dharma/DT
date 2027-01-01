<?php
    // isset() checks if a variable exists and is not null.
    // It returns true if the variable has a value.
    // It returns false if the variable does not exist or is null.
    // echo prints true as 1 and false as an empty string.

    // Example 1
    // $a = "GeekyShows";
    // echo isset($a);
    
    // Example 2
    $a = "GeekyShows";
    if(isset($a))
    {
        echo "Data is Set";
    }
    else{
        echo "Data is not Set";
    }
?>