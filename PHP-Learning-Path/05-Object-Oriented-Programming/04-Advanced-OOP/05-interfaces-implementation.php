<?php
    # A class implements an interface with the implements keyword.
    # It must define all methods of the interface.

    interface Father{
        const mark = 101;
        function disp();
        function getValue();
    }

    class Son implements Father{
        public $a;
        public function disp(){
            echo Father::mark;
        }
        // if you don't need a method of the interface, you still have to write it with an empty body
        public function getValue(){}
    }

    $obj = new Son;
    $obj->disp();
?>