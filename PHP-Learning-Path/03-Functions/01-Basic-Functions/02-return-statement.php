<?php
    # Example 1
    // function add($a,$b)
    // {
    //     return $a + $b;
    // }
    // // add(2,4);
    // echo add(2,4);       // return only gives the value back, so print it with echo
                            // or save it in a variable

    # Example 2 - improved version of Example 1
    function add($a,$b)
    {
        $sum = $a + $b;
        return $sum;
    }
    // echo add(2,4);
    $a = add(4,6);
    echo $a;

?>