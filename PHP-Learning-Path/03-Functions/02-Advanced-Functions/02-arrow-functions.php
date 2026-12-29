<?php
    # Arrow functions (PHP 7.4+)
    // Syntax: fn(parameters) => expression;
    // The value of the expression is returned automatically, without "return".

    # Example 1 - the same function in both styles
    $double1 = function($x) { return $x * 2; };     // anonymous function
    $double2 = fn($x) => $x * 2;                    // arrow function
    echo $double1(5) . "<br>";      // 10
    echo $double2(5) . "<br>";      // 10

    # Example 2 - variables from outside are available without "use"
    $tax = 18;
    $withTax = fn($price) => $price + ($price * $tax / 100);
    echo $withTax(100) . "<br>";    // 118

    # Example 3 - useful with array functions
    $numbers = array(1, 2, 3, 4, 5, 6);
    $even = array_filter($numbers, fn($n) => $n % 2 == 0);
    $square = array_map(fn($n) => $n * $n, $numbers);
    echo implode(", ", $even) . "<br>";     // 2, 4, 6
    echo implode(", ", $square);            // 1, 4, 9, 16, 25, 36

    // The => in an array is a different thing,
    // see 02-Loops-and-Arrays/02-Arrays/11-double-arrow-operator.php
?>
