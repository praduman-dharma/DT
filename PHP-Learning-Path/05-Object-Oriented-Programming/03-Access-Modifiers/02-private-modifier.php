<?php
    // A private property or method can be accessed only inside the same class.
    // It can't be accessed from outside the class or from a child class.

    class Father{
        private $a;
        public function displayParent(){
            $this->a = 30;
            echo "Parent Function $this->a";
        }
    }

    $obj = new Father;
    // $obj->a;     // Error, because you can't access a private property here

    $obj->displayParent();
?>