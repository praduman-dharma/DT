<?php
    # Single Inheritance
    # One child class extends one parent class and gets its properties and methods.
    class Father{                   // Parent Class
        public $a;
        public $b;
        function getvalue($x,$y){
            $this->a = $x;
            $this->b = $y;
        }
    }
    class Son extends Father{          // Child Class
        function display(){
            echo "Value of A : $this->a <br>";
            echo "Value of B : $this->b";
        }
    }

    $obj = new Son;
    $obj->getvalue(30,20);
    $obj->display();

    # Multilevel Inheritance
    # Son extends Father, and GrandSon extends Son.
    # To try it, comment out the example above, because a class name can be used only once.
    // class Father{
    //     public $a;
    //     public $b;
    //     function getValue($x,$y){
    //         $this->a = $x;
    //         $this->b = $y;
    //     }
    // }
    // class Son extends Father{
    //     public $c = 30;
    //     public $sum;
    //     function add(){
    //         $this->sum = $this->a + $this->b + $this->c;
    //         return $this->sum;
    //     }
    // }
    // class GrandSon extends Son{
    //     function display(){
    //         echo "Value of A : $this->a <br>";
    //         echo "Value of B : $this->b <br>";
    //         echo "Value of C : $this->c <br>";
    //         echo "Value of Sum :". $this->add() . "<br>";
    //     }
    // }

    // $obj = new GrandSon;
    // $obj->getValue(10,20);
    // $obj->display();
?>
