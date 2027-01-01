<?php
    # Anonymous functions, also known as closures or lambda functions,
    # are functions without a name.

        // Can be stored in a variable
        // Can be returned from a function
        // Can be passed to a function

    // Syntax - 
        // function(){
        //     block of statement;
        // };                          // don't forget the semicolon

    # Normal function
    // function show(){
    //     echo "Normal Function";
    // }
    // show();

    # Anonymous function
    // $a = function(){
    //         echo "Anonymous Function";
    //     };
    
    // $a();                   
    
    # 2
    # Anonymous function
    // $y = 10;                // global variable
    // $a = function($p){
    //         echo "Anonymous Function $p";
    //     };
    
    // $a($y);                   

    # 3
    # Anonymous function
    // $r = 10;                             // global variable
    // $a = function() use($r){            // the use keyword gives the function a copy of $r
    //         echo "Anonymous Function $r";
    //     };
    
    // $a();                   
    
    # 4
    # Anonymous function
    $y = 34;                // global variable
    $r = 10;                // global variable
    $a = function($p) use($r){              // the use keyword gives the function a copy of $r
            echo "Anonymous Function $r $p";
        };
    
    $a($y);                   
    
?>