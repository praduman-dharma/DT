<?php
    // $fees ["Rahul"] = 500;
    // echo $fees ["Rahul"];
    // echo "Rahul fees:" . $fees["Rahul"];
    // echo "Rahul fees:" , $fees["Rahul"];
    // echo "Rahul fees: {$fees['Rahul']}";  # to print an associative array value inside a string, write it between { }

    # Example 1

    // $fees["Rahul"] = 500;
    // $fees["Sonam"] = 300;
    // $fees["Sumit"] = 600;
    // $fees["Rohan"] = 700;
    // echo $fees ["Rahul"];

    # Example 2 - Example 1 written in one line
    $fees = ["Rahul" => 500, "Sonam" => 300, "Sumit" => 600];
    echo $fees["Rahul"];

?>