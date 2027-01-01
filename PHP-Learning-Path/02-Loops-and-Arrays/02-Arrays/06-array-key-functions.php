<?php
    # array_keys() Function - It returns a new array that contains the keys of an array.
    // Syntax: array_keys(array, value, strict)

    $fees = ["Rahul" => 500, "Sonam" => 300, "Sumit" => 600];
    $keys = array_keys($fees);       # $keys stores the keys like below
                                         // $keys[0] = "Rahul";
                                         // $keys[1] = "Sonam";
                                         // $keys[2] = "Sumit";
    // echo $keys[0] . "<br>";

    # Example 1 - print the keys with a loop

    // for($i = 0; $i < count($keys); $i++)
    // {
    //     echo $keys[$i] . "<br>";
    // }

    # Example 2 - find the keys that have a given value

    // $keys = array_keys($fees, 500);     # returns only the keys whose value is 500
    // echo $keys[0];                      # Rahul

    # Example 3 - for loop with an associative array

    // echo $fees["Rahul"];          # prints the value of Rahul
    // echo $fees[$keys[0]];         # also prints the value of Rahul, because $keys[0] is "Rahul"

    for($i = 0; $i < count($keys); $i++)
    {
        # $keys[$i]        - the key of the element
        # $fees[$keys[$i]] - the value of the element
        echo $keys[$i] . " = " . $fees[$keys[$i]] . "<br>";
    }
?>
