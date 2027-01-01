<?php
    # string interpolation
    
    // $str = "This 
    //         is
    //         string";
    // echo $str;

    $num1 = 10;
    $name = "Geeky";
    echo "Value is: ",$num1,"<br>";
    // echo "Value is: $num1";
    echo "$name Shows <br>";
    echo "{$name}Shows <br>";     # for printing without spaces
    echo '$name shows <br>';      # in a single-quoted string interpolation doesn't work
    echo "$name \$ten";           # for printing $ten 
?>