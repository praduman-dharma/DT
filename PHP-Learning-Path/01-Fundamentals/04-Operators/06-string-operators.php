<?php
    # String Operators   . and .=
    //  1. .  (dot)        Concatenation, joins two strings
    //  2. .= (dot equal)  Combined Concatenation, adds a string to the end of a variable

    # 1. . (dot) Concatenation

    $firstName = "Geeky ";
    $lastName = "Shows";

    echo $firstName . $lastName . "<br>";
    // echo $firstName . $lastName . " Good" . "<br>";

    # 2. .= (dot equal) Combined Concatenation

    $message = "Good";
    $message .= " Site";      # shorthand of $message = $message . " Site";
    echo $message;
?>
