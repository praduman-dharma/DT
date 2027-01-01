<?php
    # Array Operators   +, ==, ===, !=, <>, !==

    # Union   +
    // It joins two arrays. If a key is in both arrays, the value of the left array is kept.

    // $a = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    // $b = ["Rahul" => "PHP", "Sonam" => "Java", "Sam" => "CSS", "JK" => "Book"];

    // // $result = $a + $b;      # all items of $a, then the items of $b whose keys are not in $a
    // $result = $b + $a;         # all items of $b, then the items of $a whose keys are not in $b
    // print_r($result);

    # Equality   ==
    // true if both arrays have the same key/value pairs. The order doesn't matter.

    // $a = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    // $x = ["Sonam" => 600, "Rahul" => 500, "Sumit" => 700];      # same pairs in another order
    // $b = ["Rahul" => "PHP", "Sonam" => "Java", "Sam" => "CSS", "JK" => "Book"];

    // if ($a == $x):             # try $a == $b also
    //     echo "Key/Value Pairs are the same";
    // else:
    //     echo "Key/Value Pairs are different";
    // endif;

    # Identity   ===
    // true if both arrays have the same key/value pairs, in the same order and of the same type.

    // $a = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    // // $x = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];   # identical
    // $x = ["Sonam" => 600, "Rahul" => 500, "Sumit" => 700];      # not identical, the order matters

    // if ($a === $x):
    //     echo "Arrays are identical";
    // else:
    //     echo "Arrays are not identical";
    // endif;

    # Inequality   != and <>
    // Both work the same. true if the key/value pairs are different. The order doesn't matter.

    // $a = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    // $x = ["Sonam" => 600, "Rahul" => 500, "Sumit" => 700];      # same pairs in another order
    // $b = ["Rahul" => "PHP", "Sonam" => "Java", "Sam" => "CSS", "JK" => "Book"];

    // // if ($a != $x):
    // if ($a <> $x):             # try $a <> $b also
    //     echo "Key/Value Pairs are different";
    // else:
    //     echo "Key/Value Pairs are the same";
    // endif;

    # Non-identity   !==
    // true if the key/value pairs, the order or the types are different.

    $a = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    $x = ["Rahul" => 500, "Sonam" => 600, "Sumit" => 700];
    // $x = ["Sonam" => 600, "Rahul" => 500, "Sumit" => 700];      # not identical, the order matters

    if ($a !== $x):
        echo "Arrays are not identical";
    else:
        echo "Arrays are identical";
    endif;
?>
