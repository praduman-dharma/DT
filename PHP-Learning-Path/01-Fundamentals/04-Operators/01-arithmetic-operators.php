<?php
    # Arithmetic Operators   +, -, *, /, %, **
    # They calculate a numeric result.

    //  +   Addition
    //  -   Subtraction
    //  *   Multiplication
    //  /   Division
    //  %   Modulus (remainder of a division)
    //  **  Exponentiation (power)

    # Example 1 - with values

    // echo 4 + 2 . "<br>";
    // echo 4 - 2 . "<br>";
    // echo 4 * 2 . "<br>";
    // echo 4 / 2 . "<br>";

    # Example 2 - with variables

    $num1 = 4;
    $num2 = 2;

    echo $num1 + $num2 . "<br>";     # 6
    echo $num1 - $num2 . "<br>";     # 2
    echo $num1 * $num2 . "<br>";     # 8
    echo $num1 / $num2 . "<br>";     # 2
    echo 5 % 2 . "<br>";             # 1, because 5 = 2 * 2 + 1
    echo $num1 ** $num2 . "<br>";    # 16, same as 4 * 4

    # Example 3 - variable and value together

    echo $num1 + 6;                  # 10
?>
