<?php
    # $this Keyword
    # $this means the current object. It is used inside a class
    # to access the properties and methods of that object.
    // Syntax: $this->propertyName   (no $ before the property name)

    class Mobile{
        public $model;
        function showModel(){
            $this->model;
            echo $this->model;
        }
    }

    $samsung = new Mobile;
    $samsung ->model = "A8+";
    $samsung ->showModel();
 
?>