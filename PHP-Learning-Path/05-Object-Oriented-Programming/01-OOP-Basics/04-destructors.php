<?php
    # Destructor   __destruct()
    # It runs automatically when an object is destroyed
    # or when the script ends. It can't take parameters.

    class Student{
        public $roll;
        function __construct($enroll){
            echo "Para Constructor Called <br>";
            $this->roll = $enroll;
            echo $this->roll;
        }
        function __destruct(){
            echo "<br>Object Trashed";
        }
    }

    $stu = new Student(10);
?>