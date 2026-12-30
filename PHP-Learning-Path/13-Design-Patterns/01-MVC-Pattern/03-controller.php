<?php
    # Controller (the C in MVC)
    # It takes the data from the view (02-view.php), gives it to
    # the model (01-model.php), and returns true or false to the view.

    include("01-model.php");
    class controller{
        public function create($fname,$lname,$email,$gender,$age){
            $obj = new model();
            $res = $obj->create($fname,$lname,$email,$gender,$age);
            if($res){
                return true;
           }else{
               return false;
           }
        }
    }
?>