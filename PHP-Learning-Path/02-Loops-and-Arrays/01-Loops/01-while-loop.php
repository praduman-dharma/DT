<?php
    # while loop
    # We mostly use a while loop when we don't know in advance how many times it will run.

    # Example 1

    // $num = 1;
    // while ($num <= 5)
    // {
    //     echo "GeekyShows Count: $num <br>";
    //     $num++;
    // }
    // echo "Rest of the code";

    # Example 2 - Example 1 written in another format

    // $num = 1;
    // while ($num <= 5):                  # first { (curly bracket) is replaced by : (colon)
    //     echo "GeekyShows Count: $num <br>";
    //     $num++;
    // endwhile;                           # and } (ending curly bracket) is replaced by endwhile;
    // echo "Rest of the code";

    # Example 3

    // $num = 1;
    // while (true)
    // {
    //     echo "GeekyShows Count: $num <br>";
    //     $num++;
    //     if ($num == 5)
    //         break;
    // }
    // echo "Rest of the code";

    # Nested while loop

    # Example 1

    // $num = 1;
    // while ($num <= 2)
    // {
    //     echo "GeekyShows Count: $num <br>";
    //     $num++;
    //     $val = 1;
    //     while ($val <= 3)
    //     {
    //         echo "Val: $val <br>";
    //         $val++;
    //     }
    // }

    # Example 2 - Example 1 written in another format

    $num = 1;
    while ($num <= 2):
        echo "GeekyShows Count: $num <br>";
        $num++;
        $val = 1;
        while ($val <= 3):
            echo "Val: $val <br>";
            $val++;
        endwhile;
    endwhile;
?>
