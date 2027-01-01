<?php
    # Local Variable
    // A variable created inside a function has LOCAL scope. It works only inside that function.

    // function display()
    // {
    //     $a = 10;        // Local Variable
    //     echo "Accessing Value inside Function = $a <br>";
    // }
    // display();
    
    // the code below will not work, because $a can't be used outside the function
    // echo "Accessing Value outside Function = $a <br>";

    # Global Variable
    // A variable created outside a function has GLOBAL scope.
    // It is not available inside a function by default.

    // To use it inside a function, write the global keyword in that function.

    // $a = 10;            // Global Variable
    // function display()
    // {
    //     global $a;      // use the global $a
    //     echo "Accessing Value Inside Function = $a <br>";
    // }
    // display();
    // echo "Accessing Value Outside Function = $a <br>";

    # Static Variable
    // A local variable starts again every time the function is called.
    // A static variable keeps its value between the calls. Its scope is still local.

    function disp()
    {
        static $a = 0;
        $a++;
        return $a;
    }
    echo disp() . "<br>";      // 1
    echo disp() . "<br>";      // 2
    echo disp() . "<br>";      // 3
?>
