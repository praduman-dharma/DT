<?php
    # Create, Change, Delete and Copy an Array

    // $name[0] = "Rahul";
    // $name[1] = "Sumit";
    // $name[2] = "Suman";
    // $name[3] = "Rohan";

    # same array as above, written in one line

    // $name = ["Rahul", "Sumit", "Suman", "Rohan"];
    // echo $name[0];

    # Example 1 - change and delete an array element

    // $name[0] = "Rahul";
    // $name[1] = "Sonam";
    // $name[2] = "Sumit";

    // echo $name[1] . "<br>";

    // $name[1] = "PHP";        // to change an element, give it a new value
    // echo $name[1];

    // unset($name[1]);         // unset() deletes an array element
    // echo $name[1];           // shows a warning, because the element no longer exists

    # We can change and delete elements of other array types, like associative arrays, in the same way.

    # Example 2 - copy an array

    $name = ["Rahul", "Sonam", "Sumit"];
    $student = $name;                // = makes a separate copy of the whole array

    echo $name[1] . "<br>";          // Sonam
    echo $student[2] . "<br>";       // Sumit

    $student[1] = "PHP";             // this changes only the copy
    echo $name[1] . "<br>";          // Sonam, the first array is not changed
    echo $student[1];                // PHP

    // To make both names use the same array, write $student = &$name; (reference)
?>
