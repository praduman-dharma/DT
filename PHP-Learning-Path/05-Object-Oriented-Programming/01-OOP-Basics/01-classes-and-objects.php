<?php
    # Classes and Objects
    # A class is a template. An object is made from it with the new keyword.
    // Older code uses "var $model;". It still works and means the same as "public $model;".

    # Example 1 - with a global variable (not the usual way, see Example 2)
    // class Mobile{
    //     public $model;         // properties
    //     function showModel($number){
    //         global $model;
    //         $model = $number;
    //         echo "Model Number is : $model <br>";
    //     }
    // }
    // $samsung = new Mobile;          // you can also write brackets: $samsung = new Mobile();
    // $samsung -> showModel('J2');

    // $Gionee = new Mobile;
    // $Gionee -> showModel('P5W');

    # Example 2 - Example 1 written with $this

    // class Mobile{
    //     public $model;
    //     function showModel($number){
    //         $this->model = $number;
    //         echo "Model Number is : $this->model";
    //     }
    // }

    // $Apple = new Mobile;
    // $Apple -> showModel('iphone 12');

    # Example 3 

    class Mobile{
        public $model;
        function showModel(){
            echo "Model Number is: $this->model <br>";      // don't write a space: $this-> model
        }
    }

    $samsung = new Mobile;
    $samsung->model = "A8";
    $samsung->showModel();

    $lg = new Mobile;
    $lg->model = "G5";
    $lg->showModel();

    $nokia = new Mobile;
    $nokia->model = "Nokia 800";
    $nokia->showModel();


?>