<?php
    # Static Properties and Methods
    # They belong to the class, so we can use them without an object: ClassName::name

    # Example 1
    // class Father{
    //     public static $a = 10;
    //     public function disp(){
    //         echo self::$a;
    //     }
    // }

    // // Father::$a = 20;        // to access a static property, use this
    // $obj = new Father;
    // $obj->disp();

    # Example 2
    // class Father{
    //     public static function disp(){
    //         echo "Hello GeekyShows";
    //     }
    // }

    // Father::disp();         // you don't have to create an object

    # Example 3
    class Father{
        public static function disp($name){
            echo "Hello $name";
        }
    }

    Father::disp("Praduman");


?>