<?php
# When Does the Destructor Run?
# The object is destroyed at the end of the script,
# so "Hello" is printed first and the destructor message after it.

class Fruit {
  public $name;
  public $color;

  function __construct($name) {
    $this->name = $name;
  }
  function __destruct() {
    echo "The fruit is {$this->name}.";
  }
}


$apple = new Fruit("Apple");
echo "Hello";
?>