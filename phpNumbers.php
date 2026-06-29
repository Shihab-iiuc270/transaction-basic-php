<?php
$x = 10.365;
var_dump(is_float($x));
$x = 5985;
var_dump(is_numeric($x));

echo "<br>";

$x = "5985";
var_dump(is_numeric($x));

echo "<br>";

$x = "59.85" + 100;
var_dump($x);
var_dump(is_numeric($x));

echo "<br>";

$x = "Hello";
var_dump(is_numeric($x));

// ==  Intval to find the int value

$x = 23465.768;
echo intval($x);
  

$x = "23465.768";
echo intval($x);


//casting object
$a = array("Volvo", "BMW", "Toyota"); // indexed array
$b = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43"); // associative array

$a = (object) $a;
$b = (object) $b;

var_dump($a);
var_dump($b);

echo __FILE__;
echo PHP_EOL;
echo __LINE__;
?>
?>