<?php
    # A class can implement more than one interface.

    interface Father{
        const sci = 101;
        function disp();
        function getValue();
    }

    interface Mother{
        const math = 102;
    }

    class Son implements Father, Mother{
        public $a;
        public function disp(){
            echo Father::sci;
            echo Mother::math;
        }
        // if you don't need a method of the interface, you still have to write it with an empty body
        public function getValue(){}
    }

    $obj = new Son;
    $obj->disp();
?>