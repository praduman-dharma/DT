<?php
    # for loop with Numeric array
    // $name = ["Rahul","Sonam","Sumit","Rohan"];  # same array as below, written in one line

    $name[0] = "Rahul";
    $name[1] = "Sonam";
    $name[2] = "Sumit";
    $name[3] = "Rohan";

    // for ($i=0;$i<=3;$i++)
    // {
    //     echo "$name[$i] <br>";
    //     // echo $name[$i] . "<br>";        # both echo lines print the same
    // }

    for ($i=0;$i<count($name);$i++)         # use count() if you don't know
                                            # how many elements the array has.
    {
        // echo $name[$i] . "<br>";
        echo "\$name[$i] = " .$name[$i] . "<br>";  # shows the index and the value
    }

    
?>