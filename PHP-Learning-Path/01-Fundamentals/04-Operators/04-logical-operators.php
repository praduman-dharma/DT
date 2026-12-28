<?php
$age = 25;
$hasMembership = true;

var_dump($age >= 18 && $hasMembership);
echo "<br>";
var_dump($age < 18 || $hasMembership);
echo "<br>";
var_dump(!$hasMembership);
echo "<br>";
var_dump((($age >= 18) and $hasMembership));
echo "<br>";
var_dump((($age < 18) or $hasMembership));
echo "<br>";
var_dump((true xor false));
?>