<?php
    // $fees = ["Rahul","Sonam","Sumit"];  # both arrays are the same
    // $fees = ["Rahul",                  
    //               "Sonam",
    //               "Sumit"];     

    # A multidimensional array is an array that contains other arrays.
    # It can be 2D ,3D, 4D etc.

    # Multi D Numeric Array
    /*
    $laptop = [
        ["Rahul","dell",10],

        ["Sonam","hp",20],

        ["Sumit","zed",30]
    ];
    */
    // above array written in another way for explanation

    // $laptop[0][] = "Rahul";
    // $laptop[0][] = "dell";
    // $laptop[0][] = 10;

    // $laptop[1][0] = "Sonam";  # You can leave the second bracket empty, but not the first one
    // $laptop[1][1] = "hp";
    // $laptop[1][2] = 20;

    // $laptop[2][] = "Sumit";
    // $laptop[2][] = "zed";
    // $laptop[2][] = 30;

    // echo $laptop[2][2];     # to print a value, the brackets can't be empty

    # Multi D Associative array
    /*
    $fees = [
        "Rahul" => ["php" => 10,"java" => 20,"css" => 30],
        "Sonam" => ["php" => 30, "java"  => 40, "css" => 10],
        "Sumit" => ["php" => 50, "java" => 60, "css" => 40]
    ];
    */

    // above array written in another way for explanation
    $fees["Rahul"]["php"] = 10;
    $fees["Rahul"]["java"] = 20;
    $fees["Rahul"]["css"]  = 30;

    $fees["Sonam"]["php"] = 30;
    $fees["Sonam"]["java"] = 30;
    $fees["Sonam"]["css"] = 30;

    $fees["Sumit"]["php"] = 50;
    $fees["Sumit"]["java"] = 60;
    $fees["Sumit"]["css"] = 40;

    echo $fees["Sumit"]["java"];    # to print a value, the brackets can't be empty
?>