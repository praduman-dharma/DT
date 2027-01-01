<?php
    # Constructor that Sets Properties
    # The values given in new Fruit(...) go to __construct(),
    # which saves them in the properties of the object.
    # get_name() and get_color() return the saved values.

    class Fruit {
        public $name;
        public $color;

        function __construct($name,$color){
            $this->name = $name;
            $this->color = $color;
        }

        function get_name(){
            return $this->name;
        }

        function get_color(){
            return $this->color;
        }
    }

    $apple = new Fruit("Apple","Red");
    echo $apple->get_name();
    echo "<br>";

    echo $apple->get_color();
    echo "<br>";

    # Constructor promotion (PHP 8+)
    # Write public (or private/protected) in the brackets of __construct().
    # PHP then creates the property and saves the value for you.

    class Vegetable {
        function __construct(public $name, public $color){
        }
    }

    $carrot = new Vegetable("Carrot","Orange");
    echo $carrot->name . " " . $carrot->color;
?>