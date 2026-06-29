<!-- array_splice() - removes a portion of the array starting from a start position and length
unset() - removes the element associated with a specific key
array_diff() - remove items from an associative array
array_pop() - removes the last array item
array_shift() - removes the first array item -->

<?php
$cars = array("brand" => "Ford", "model" => "Mustang", "year" => 1964);
unset($cars["model"]);
var_dump($cars);


$cars = array("Volvo", "BMW", "Toyota");
unset($cars[0], $cars[1]);
var_dump($cars);



// Note: The array_diff() function takes values as parameters, and not keys.
$cars = array("brand" => "Ford", "model" => "Mustang", "year" => 1964);
$newarray = array_diff($cars, ["Mustang", 1964]);
var_dump($newarray);

?>