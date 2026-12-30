<?php
    # Assignment Operators   =, +=, -=, *=, /=, %=
    # They are used to assign a value to a variable.

    # Example 1 - simple assignment

    $price = 25.36;
    $name = "Praduman";

    echo $price . "<br>";
    echo $name . "<br>";

    # Example 2 - give the same value to many variables

    // $ram = 10;
    // $shyam = 10;
    // $rohan = 10;
    $ram = $shyam = $rohan = 10;     # same as the three lines above

    echo $ram . "<br>";
    echo $shyam . "<br>";
    echo $rohan . "<br>";

    # Example 3 - shorthand operators

    $total = 15;
    $total += 10;       # shorthand of $total = $total + 10;    now 25
    $total -= 5;        # shorthand of $total = $total - 5;     now 20
    $total *= 2;        # shorthand of $total = $total * 2;     now 40
    $total /= 4;        # shorthand of $total = $total / 4;     now 10
    $total %= 6;        # shorthand of $total = $total % 6;     now 4
    echo $total;
?>
