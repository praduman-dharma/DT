<?php
    # switch statement
    # It compares one value with many cases and runs the matching block.

    # Example 1 

    // $date = 24;

    // switch($date)
    // {
    //     case 10:
    //         echo "C Programming";
    //         break;

    //     case 15:
    //         echo "C++ Programming";
    //         break;

    //     case 20:
    //         echo "Python Programming";
    //         break;
        
    //     case 25:                        # many cases can run the same code
    //     case 26:
    //     case 28:
    //     case 30:
    //         echo "Java Programming";
    //         break;

    //     default :
    //         echo "No Exam";     # runs if no case matches

    // }

    # Example 2 - string expression

    // $day = "Mon";

    // switch($day)
    // {
    //     case "Mon":
    //     case "mon":                 # two cases with the same code
    //         echo "C Programming";
    //         break;
        
    //     case "Tue":
    //         echo "C++ Programming";
    //         break;

    //     case "Sun" :
    //         echo "Holiday";
    //         break;
        
    //     default :
    //         echo  "No Exam";
    // }

    # Example 3 - Example 2 written in another format

    $day = "Tue";

    switch($day):                        # first { (curly bracket) is replaced by : (colon)
        case "Mon":
        case "mon":
            echo "C Programming";
            break;
        
        case "Tue":
            echo "C++ Programming";
            break;
        
        case "Sun":
            echo "Holiday";
            break;
        
        default:
            echo "No Exam";
    endswitch;                           # and } (ending curly bracket) is replaced by endswitch;

    echo "<br>";

    # Example 4 - match (PHP 8+)
    // match is a shorter way to get a value. It needs no break.
    // It compares with === (value and type), switch compares with == (only value).
    // If nothing matches and there is no default, PHP shows an error.

    $subject = match($day) {
        "Mon", "mon" => "C Programming",
        "Tue" => "C++ Programming",
        "Sun" => "Holiday",
        default => "No Exam",
    };
    echo $subject;                       # C++ Programming
?>