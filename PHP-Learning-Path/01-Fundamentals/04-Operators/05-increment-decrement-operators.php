<?php
    # Increment and Decrement Operators   ++, --

    //  $a++   post increment   use the value first, then add 1
    //  ++$a   pre increment    add 1 first, then use the value
    //  $a--   post decrement   use the value first, then subtract 1
    //  --$a   pre decrement    subtract 1 first, then use the value

    # Increment Operators

    $postIncrement = 3;
    $preIncrement = 3;

    echo $postIncrement++ . "<br>";     # post increment, prints 3
    echo $postIncrement . "<br>";       # now 4
    echo ++$preIncrement . "<br>";      # pre increment, prints 4

    # Decrement Operators

    $postDecrement = 3;
    $preDecrement = 3;

    echo $postDecrement-- . "<br>";     # post decrement, prints 3
    echo $postDecrement . "<br>";       # now 2
    echo --$preDecrement . "<br>";      # pre decrement, prints 2

    # Another way of increment

    $e = 3;
    // $e = $e + 1;
    $e += 1;
    echo $e . "<br>";                   # 4

    # Another way of decrement

    $f = 3;
    // $f = $f - 1;
    $f -= 1;
    echo $f;                            # 2
?>
