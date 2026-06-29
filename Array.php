<?php
//count the array items
$cars = array("Volvo", 15, "Toyota");
echo count($cars);
echo "\n", $cars[0] ,"\n";
$cars[1] = "tata";
var_dump($cars);


// foreach loop
foreach($cars as $x){
    echo $x,"\n";
}

//loop through an associative Array
$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
foreach ($car as $x => $y) {
  echo "$x: $y \n";
}


// funtion in array items

function myFunction() {
  echo "I come from a function!";
}

$myArr = array("Volvo", 15, "myFunction");

$myArr[2]();

echo "\n";
//for assocaite array
function myFunction2() {
  echo "I come from a function!";
}

$myArr = array("car" => "Volvo", "age" => 15, "message" => "myFunction2");

$myArr["message"]();


// forEach and pass ny reference also
// use unset to destroy the reference
$cars = array("Volvo", "BMW", "Toyota");
foreach ($cars as &$x) {
  $x = "Ford";
}
unset($x);
var_dump($cars);

?>