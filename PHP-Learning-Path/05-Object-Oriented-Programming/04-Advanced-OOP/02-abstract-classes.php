<?php
    # Abstract Class
    # Example 1
    // abstract class Father{
    //     function disp(){
    //         echo "Normal Method";
    //     }
    // }                                

    // $obj = new Father;      // Error, we can't create an object of an abstract class
    // $obj->disp();

    # Example 2
    abstract class Father{
        function disp(){
            echo "Normal Method";
        }
        abstract function absmethod();      // The child class must define this method.
                                // Only an abstract class can have abstract methods.
                                // An abstract method has no body { } here.
    }

    class Son extends Father{
        public function absmethod(){       // defining the abstract method
            echo "Abstract Method";
        }
    }

    $obj = new Son;
    $obj->absmethod();

?>