<?php
    # Array - a collection of data items.

    # Types of Array
    // 1. Indexed (Numeric) Array  - The index is a number. By default it starts from 0.
    //    Example: $name[0] = "Praduman";

    // 2. Associative Array        - The index/key is a string.
    //    Example: $fees["Price"] = 500;

    // 3. Multidimensional Array   - An array that contains other arrays.

    # Two ways to write an array
    // $name = ["Rahul", "Sonam"];             # short syntax (PHP 5.4+), used in these lessons
    // $name = array("Rahul", "Sonam");        # older syntax, does exactly the same
    // array() still works and is not deprecated. You will see it in older code.

    # Example 1 - create an array in one line

    $name = ["Praduman", "Rajan", "Sumit"];
    echo $name[0] . "<br>";          # Praduman

    # Example 2 - add the items one by one
    // Syntax: $array_name[index] = value;

    // $name[0] = "Praduman";
    // $name[1] = "Rajan";
    // $name[2] = "Sumit";
    // echo $name[0];
    // echo $name[1];
    // echo $name[2];

    # Example 3 - without an index
    // PHP uses the next free index. In an empty array that is 0.

    $num[] = 25;
    echo $num[0] . "<br>";           # 25
    // echo $num[];                  # Error, we have to write the index when we read a value

    # These three lines print the same text
    // echo "Value is $num[0]";      # don't write $num [0] with a space inside a string
    // echo "Value is " . $num[0];
    // echo "Value is ", $num[0];
?>
