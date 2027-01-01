<?php
    # extends and implements together
    # A class can extend only one class, but it can also implement interfaces.

   class Father{
        public $sci = 101;
   }

   interface Mother{
        const math = 102;
        public function disp();
   }

   class Son extends Father implements Mother{
        public function disp(){
            echo $this->sci;
            echo Mother::math;
        }
   }

   $obj = new Son;
   $obj->disp();