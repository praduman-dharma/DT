<?php
    # foreach loop
    # It loops through each key/value pair of an array. It also works on objects.

    // Syntax 1
    //     foreach($array_name as $value){
    //         block of statements;
    //     }

    // Syntax 2
    //     foreach($array_name as $value):
    //         block of statements;
    //     endforeach;

    # foreach with Indexed array

    // $name = ["Rahul", "Sonam", "Sumit", "Rohan"];     # same array as below, written in one line

    // $name[0] = "Rahul";
    // $name[1] = "Sonam";
    // $name[2] = "Sumit";
    // $name[3] = "Rohan";

    // foreach($name as $value){
    //     echo $value . "<br>";
    // }

    // foreach($name as $value):              # above code written in another format
    //     echo $value . "<br>";
    // endforeach;

    // foreach($name as $key => $value):      # for printing keys/index and values
    //     echo $key . " " . $value . "<br>";
    // endforeach;

    # foreach with Associative array

    $fees = ["Rahul" => 500, "Sonam" => 300, "Sumit" => 600];

    // foreach($fees as $money){
    //     echo $money . "<br>";
    // }

    // foreach($fees as $key => $money){
    //     echo $key . "=" . $money . "<br>";
    // }

    foreach($fees as $key => $money):
        echo $key . "=" . $money . "<br>";
        // echo "Key:" . $key . " Value:" . $money . "<br>";
    endforeach;
?>
