<?php
# echo with Variables
# There are three ways to print text and a variable together:
//  1. , (comma)         echo "Value is",$value;
//  2. . (dot)           echo "Value is".$value;
//  3. in double quotes  echo "Value is $value";

$str = "This is a string";

$value = 10;

echo $str;
echo $value;

echo "Value is",$value;

echo "Value is".$value;

echo "Value is $value";
?>