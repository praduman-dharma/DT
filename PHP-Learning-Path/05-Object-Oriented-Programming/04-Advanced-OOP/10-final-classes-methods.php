<?php
    // Final method
    class Father{
        function disp(){
            echo "You can override me because I am not final";
        }
        final function show(){ // Child class cannot redefine this method
            echo "I am final so you cannot override me";
        }
    }

    class Son extends Father{
        function disp(){
            echo "Yeh I Overrided";
        }
    }

    $obj = new Son;
    $obj->show();

    // final class 

    final class FinalFather{    // you can't extend a final class
        function disp(){
            echo "Final";
        }
    }
?>