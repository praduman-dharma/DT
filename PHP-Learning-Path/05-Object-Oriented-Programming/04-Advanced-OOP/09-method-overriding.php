<?php
    # Method Overriding
    # The child class writes its own version of a parent method.

    class Father{
        function disp(){
            echo "Super Class <br>";
        }
    }

    class Son extends Father{
        function disp(){            // redefines the parent method. If the parent method has
                                    // parameters, the child method must accept them too
            echo "Son Class <br>";
        }
    }


    $obj = new Son;
    $obj->disp();

    $obj = new Father;
    $obj->disp();       


?>