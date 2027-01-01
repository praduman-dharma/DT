<?php
    # Multi D Numeric Array access using foreach loop.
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

    // for accessing values

    // foreach($laptop as $values)  
    // {
    //     foreach($values as $detail)    
    //     {
    //         echo $detail ."  " ;
    //     }
    //     echo "<br>";
    // }

    // for accessing keys and values

    // foreach($laptop as $keys => $values)
    // {
    //     foreach($values as $key => $detail)
    //     {
    //         echo $keys . " " . $key . " " . $detail . " ";
    //     }
    //     echo "<br>";
    // }


    # Multi D Associative Array access using foreach loop.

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

    // foreach($fees as $values)
    // {
    //     foreach($values as $data)
    //     {
    //         echo $data ." ";
    //     }
    //     echo "<br>";
    // }

    // for accessing keys and values

    foreach($fees as $keys => $values)
    {
        foreach($values as $key => $data)
        {
            echo $keys. " " . $key ." = ". $data . " ";
        }
        echo "<br>";
    }

?>