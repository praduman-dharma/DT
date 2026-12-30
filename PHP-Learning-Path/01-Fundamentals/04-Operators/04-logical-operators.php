<?php
    # Logical Operators   &&, ||, !, and, or, xor
    # They combine conditions. The result is true or false.

    //  &&   (logical AND)    true if both conditions are true
    //  ||   (logical OR)     true if at least one condition is true
    //  !    (logical NOT)    changes true to false and false to true
    //  and  (logical AND)
    //  or   (logical OR)
    //  xor  (Exclusive OR)   same, same = false
    //                        different, different = true

    # && and "and" do the same work, but && has higher precedence.
    # || and "or" do the same work, but || has higher precedence.
    # "and", "or" and "xor" have lower precedence than =, so use brackets with them:
    //  $result = true and false;      # $result is true, because = runs first
    //  $result = (true and false);    # $result is false

    # Example 1

    $age = 25;
    $hasMembership = true;

    var_dump($age >= 18 && $hasMembership);       # true
    echo "<br>";
    var_dump($age < 18 || $hasMembership);        # true
    echo "<br>";
    var_dump(!$hasMembership);                    # false
    echo "<br>";
    var_dump((($age >= 18) and $hasMembership));  # true
    echo "<br>";
    var_dump((($age < 18) or $hasMembership));    # true
    echo "<br>";
    var_dump((true xor false));                   # true, they are different
    echo "<br>";
    var_dump((true xor true));                    # false, they are the same
    echo "<br>";

    # Example 2 - in an if statement. Try the other conditions one by one.

    // if ((5 > 3) and (5 > 2))
    // if ((5 > 3) || (5 < 3))       # OR
    // if ((5 > 3) or (5 < 3))
    // if ((5 > 3) xor (5 > 3))      # XOR
    // if (!(5 > 3))                 # NOT - condition true hoga to false,
    // if (!(5 < 3))                 #       condition false hoga to true
    if ((5 > 3) && (5 > 2))          # AND
    {
        echo "Condition is True <br>";
    }
    else
    {
        echo "Condition is False <br>";
    }
?>
