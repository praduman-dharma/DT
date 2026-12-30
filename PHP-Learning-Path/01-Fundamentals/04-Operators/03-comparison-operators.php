<?php
    # Comparison Operators   <, >, <=, >=, ==, ===, !=, <>, !==, <=>
    # They compare two values. The result is true or false (except <=>).

    //  <    less than
    //  >    greater than
    //  <=   less than or equal to
    //  >=   greater than or equal to
    //  ==   equal (checks only the value)
    //  ===  identical (checks the value and the data type)
    //  !=   not equal
    //  <>   not equal, same as !=
    //  !==  not identical (checks the value and the data type)
    //  <=>  spaceship operator

    # Example 1 - echo shows true as 1 and false as "" (empty string)

    // echo (10 > 5);     # condition is true, it will print 1
    // echo (10 < 5);     # condition is false, it will print nothing

    # Example 2 - var_dump() shows true and false clearly

    $number = 10;
    $numericString = "10";

    var_dump($number == $numericString);     # true, the values are equal
    echo "<br>";
    var_dump($number === $numericString);    # false, int and string are different types
    echo "<br>";
    var_dump($number != 5);                  # true
    echo "<br>";
    var_dump($number != $numericString);     # false, the values are equal
    echo "<br>";
    var_dump($number !== $numericString);    # true, the types are different
    echo "<br>";

    # Example 3 - spaceship operator (PHP 7+)
    // $a <=> $b returns -1, 0 or 1 when $a is less than, equal to, or greater than $b

    var_dump($number <=> 20);                # -1
    echo "<br>";
    var_dump($number <=> 10);                # 0
    echo "<br>";
    var_dump($number <=> 5);                 # 1
    echo "<br>";

    # Example 4 - comparison in an if statement. Try the other conditions one by one.

    // if (10 < 20)
    // if (10 > 20)
    // if (10 >= 20)
    // if (10 == 20)
    // if (20 == 20)
    // if (20 == "20")
    if (10 <= 20)            # true if one of them (< or =) is true
    {
        echo "Condition is True <br>";
    }
    else
    {
        echo "Condition is False <br>";
    }
    echo "Rest of the code";

    // echo PHP_VERSION;     # shows your PHP version
?>
