<?php
    # if elseif else
    # PHP checks the conditions from top to bottom.
    # It runs the first block whose condition is true and skips the rest.

    # Example 1

    // $price = 10;
    // if ($price > 40)
    // {
    //     echo "If Condition is True <br>";
    // }
    // elseif ($price > 30)
    // {
    //     echo "1st Else If Condition is True <br>";
    // }
    // elseif ($price > 20)
    // {
    //     echo "2nd Else If Condition is True <br>";
    // }
    // else
    // {
    //     echo "All Conditions are False <br>";
    // }

    // echo "Rest of the code <br>";

    # Example 2 - Example 1 written in another format

    $price = 40;

    if ($price > 40):
        echo "If Condition is True <br>";
    elseif ($price > 30):
        echo "1st Else If Condition is True <br>";
    elseif ($price > 20):
        echo "2nd Else If Condition is True <br>";
    else:
        echo "All Conditions are False <br>";
    endif;

    echo "Rest of the code <br>";
?>
