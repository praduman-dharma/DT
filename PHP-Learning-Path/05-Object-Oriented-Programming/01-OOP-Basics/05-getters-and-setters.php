<?php
    # Getters and Setters
    # A setter saves a value in a property, a getter returns it.

    class Fruit{
        public $name;
        public $color;

        function set_name($name){
            $this->name = $name;
        }

        function get_name(){
            return $this->name;
        }

        function set_color($color){
            $this->color = $color;
        }

        function get_color(){
            return $this->color;
        }
    }

    $apple = new Fruit();
    $banana = new Fruit();

    $apple->set_name("Apple ");
    $apple->set_color("Red ");

    $banana->set_name("Banana ");
    $banana->set_color("Yellow ");

    echo "Name:" . $apple->get_name();
    echo "Color:" . $apple->get_color();

    echo "<br>";
    
    echo "Name:" . $banana->get_name();
    echo "Color:" . $banana->get_color();

    var_dump($apple instanceof Fruit);        // checks if $apple is an object of Fruit

?>