<?php
    # Ternary Operator / Conditional Operator   ? :
    # It is a short way to write an if-else statement that gives a value.
    // Syntax: condition ? value if true : value if false;

    # This lesson has:
    //  1.  ? :    ternary operator
    //  2.  ?:     short ternary (Elvis operator)
    //  3.  ??     null coalescing operator (PHP 7+)
    //  4.  ??=    null coalescing assignment operator (PHP 7.4+)

    # Example 1 - if-else statement

    $number = 1;

    if ($number > 2)
    {
        echo "Greater <br>";
    }
    else
    {
        echo "Less <br>";                                  # Less
    }

    # Example 2 - Example 1 written with the ternary operator

    $result = ($number > 2) ? "Greater" : "Less";
    echo $result . "<br>";                                 # Less

    # Example 3 - directly in echo
    // The brackets are needed, because . (dot) runs before ? :

    $age = 20;
    echo "You are " . ($age >= 18 ? "an adult" : "a child") . "<br>";    # You are an adult

    # Example 4 - nested ternary (one ternary inside another)
    // PHP 8 needs brackets around the inner ternary. Without them it shows an error.
    // For more than two choices, if-elseif or match is easier to read.

    $marks = 65;
    $grade = ($marks >= 80) ? "A" : (($marks >= 50) ? "B" : "C");
    echo "Grade: $grade <br>";                             # Grade: B

    # Example 5 - short ternary   ?:   (Elvis operator)
    // Syntax: value ?: default;
    // It returns the value if it is true, otherwise the default.
    // $name ?: "Guest" is same as $name ? $name : "Guest"

    $name = "";
    echo ($name ?: "Guest") . "<br>";                      # Guest, "" counts as false

    $name = "Rahul";
    echo ($name ?: "Guest") . "<br>";                      # Rahul

    # Example 6 - null coalescing operator   ??
    // Syntax: value ?? default;
    // It returns the value if it exists and is not null, otherwise the default.
    // It shows no warning for a missing variable or array key.
    // $user["city"] ?? "Unknown" is same as isset($user["city"]) ? $user["city"] : "Unknown"

    $user = ["name" => "Sonam"];
    echo ($user["name"] ?? "Unknown") . "<br>";            # Sonam
    echo ($user["city"] ?? "Unknown") . "<br>";            # Unknown

    // We can write many in one line. The first value that is not null is used.
    echo ($user["nickname"] ?? $user["name"] ?? "Guest") . "<br>";    # Sonam

    // It is often used to read form data:
    // $page = $_GET["page"] ?? 1;

    # Example 7 - null coalescing assignment operator   ??=
    // It sets the variable only if it does not exist or is null.
    // $color ??= "Blue" is same as $color = $color ?? "Blue"

    $color = null;
    $color ??= "Blue";
    echo $color . "<br>";                                  # Blue

    $color ??= "Green";                                    # not used, $color already has a value
    echo $color . "<br>";                                  # Blue

    # Example 8 - difference between ?: and ??
    //                                     $value ?: "default"     $value ?? "default"
    //  $value = "Hello"                   Hello                   Hello
    //  $value = 0, "", "0", false, []     default                 $value
    //  $value = null                      default                 default
    //  $value does not exist              default with a warning  default, no warning

    $stock = 0;
    echo ($stock ?: "No data") . "<br>";                   # No data, because 0 counts as false
    echo ($stock ?? "No data") . "<br>";                   # 0, because 0 is not null

    // Use ??  when the value may be missing.
    // Use ?:  when empty values such as "" or 0 should also get the default.
?>
