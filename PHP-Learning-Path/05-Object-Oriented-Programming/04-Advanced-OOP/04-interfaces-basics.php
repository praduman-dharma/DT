<?php
    # Interface
    // An interface is a list of methods that a class must have. It has no code for them.
    // All methods of an interface must be public.
    // An interface can also have a constructor and constants.
    // Before PHP 8.1 a class could not override an interface constant. Since PHP 8.1 it can.

    ## Defining an Interface
    # Syntax
    /*
    interface interface_name{
        const NAME = value;
        public function methodName();
    }
    */

    ## Extending an Interface
    // An interface can extend (inherit) another interface with the extends keyword.
    // An interface can't extend a class.

    ## One interface can extend more than one interface

    interface Father{
        const a = 101;
        function disp();
    }

    interface Mother{
        const b = 102;
        function showvalue();
    }

    interface Son extends Father, Mother{
        const s = 103;
        function display();
    }

    // Son now has the constants a, b and s.
    echo Son::a . "<br>";       // 101, from Father
    echo Son::b . "<br>";       // 102, from Mother
    echo Son::s;                // 103

    // A class that implements Son must define disp(), showvalue() and display().
    // The next lesson shows how a class implements an interface.
?>
