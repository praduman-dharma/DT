<?php
    // A protected property or method can be accessed inside the same class
    // and inside its child and grandchild classes.
    // It can't be accessed from outside the class.

    class Father{
        protected $a = 30;
    }
    class Son extends Father{
        protected $b = 20;
    }

    class GrandSon extends Son{
        public function displayGrandSon(){
            echo $this->a ."<br>" . $this->b;
        }
    }
    $obj = new GrandSon;
    $obj->displayGrandSon();

?>