<?php
    # Math Functions   sqrt(), abs(), round(), pow()
    // There are many math functions. You can use the others in the same way as below.

    # Example 1 - print the result directly

    $number = 64;

    echo "Square root: " . sqrt($number) . "<br>";       # sqrt() gives the square root, 8
    echo "Absolute value: " . abs(-$number) . "<br>";    # abs() removes the minus sign, 64
    echo "Rounded value: " . round(3.6) . "<br>";        # round() gives the nearest whole number, 4
    echo "Power: " . pow(2, 6) . "<br>";                 # pow(2, 6) is same as 2 ** 6, 64

    # Example 2 - save the result in a variable

    $result = sqrt(64);
    echo $result;
?>
