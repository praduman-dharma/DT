<?php
    # Static Property Inside Static Method
    // class Father{
    //     public static $a = 10;
    //     public static function disp(){
    //         echo self::$a;
    //     }
    // }

    // Father::disp();

    # We can access static properties in a non-static method.
    # We can't access non-static properties in a static method, because there is no $this.

    # Static with Inheritance

    class Father{
        public static $a = 20;
    }

    class Son extends Father{
        function disp(){
            echo Father::$a;
        }
    }

    $obj = new Son;
    $obj->disp();
?>