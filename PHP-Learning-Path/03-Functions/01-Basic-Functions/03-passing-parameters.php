<?php
    # Pass by value

    // $n = 2;
    // echo "Value of n is $n";
    // function add($a)            // $a = 2, $a is a copy of $n
    // {
    //     echo "Value inside function $a <br>";
    //     $a = 4;                 // changes only the copy
    //     echo "Value inside function $a <br>";
    // }
    // add($n);                    // $n is still 2
    // echo "Value of n = $n <br>";

    # Pass by Reference
    
    $n = 2;
    echo "Value of n is $n <br>";
    function add(&$a)                        // & (ampersand) means pass by reference
    {
        echo "Value inside function $a <br>";
        $a = 4;
        echo "Value inside function $a <br>";
    }
    add($n);
    echo "Value of n is $n";                 // 4, the function changed $n itself
?>