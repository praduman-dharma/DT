<?php
    # Access Modifier with Constructor
    class Father{
        private function __construct(){
            echo "Parent Constructor Called";
        }
    }
    // A private constructor cannot be called from outside the class,
    // so "new Father" throws an Error. We catch it to show the message.
    try {
        $obj = new Father;
    } catch (Error $e) {
        echo $e->getMessage();
    }
?>