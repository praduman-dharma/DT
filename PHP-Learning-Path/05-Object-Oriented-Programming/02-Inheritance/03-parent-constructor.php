<?php
    # Parent Constructor
    # If the child class has its own constructor, the parent constructor does not run by itself.
    class Father{
        function __construct(){
            echo "<br> Parent Constructor Called";
        }
    }

    class Son extends Father{
        function __construct(){
            parent::__construct();              // calls the parent constructor
            echo "<br> Child Constructor Called";
        }
    }

    $obj = new Son();
?>