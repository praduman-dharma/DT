<?php
    # Class Constants
    # Use self:: inside the class and ClassName:: outside it.

    class Father{
        const MARK = 101;
        // const MARK = 102;       // Error, a constant can't be defined again
        function disp(){
            echo self::MARK . "<br>";
        }
    }

    $obj = new Father;
    $obj->disp();

    echo Father::MARK . "<br>";     // accessing the constant outside the class

    # Newer features
    // PHP 7.1+  constants can be public, protected or private
    // PHP 8.1+  final const can't be changed by a child class
    // PHP 8.3+  constants can have a type:  public const int MARK = 101;

    class School{
        public const NAME = "GeekyShows School";
        private const CODE = 50;            // can be used only inside this class
        function showCode(){
            echo self::CODE;
        }
    }

    echo School::NAME . "<br>";
    $school = new School;
    $school->showCode();
?>