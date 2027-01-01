<?php
    # print_r() shows the content of a variable in a way that is easy to read.
    # Syntax - print_r($array_name, return);

    // return can be true or false. The default is false.
    // When it is true, print_r() returns the information and does not print it.
    // It is mostly used to check the keys and values of an array.

    # Example 

    $name = ["Rahul","Sonam","Sumit","Rohan"];

    // print_r($name);         // prints the information
    
    $results = print_r($name,TRUE); // returns the information, so we can
                                    // save it in a variable.
    echo $results;
?>