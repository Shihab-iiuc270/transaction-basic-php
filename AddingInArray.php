<?php

//  [] - adds a single item to the end of an array
// array_push() - adds one or more items to the end of an array
// array_unshift() - adds one or more items to the beginning of an array
// array_splice() - removes a portion of an array and replaces it with new elements
// array_merge() - merges two or more arrays



//with push one or more can add
$fruits = array("Apple", "Banana", "Cherry");
array_push($fruits, "Orange", "Kiwi", "Lemon");
var_dump($fruits);

//associative  to add more than one
$cars = array("brand" => "Ford", "model" => "Mustang");
$cars += ["color" => "red", "year" => 1964];
var_dump($cars);


//unshift
$fruits = array("Apple", "Banana", "Cherry");
array_unshift($fruits, "Orange", "Kiwi", "Lemon");
var_dump($fruits);


//array_splice

//The array_splice() function is used remove a portion of an array and replace it with new items.

//If you specify an offset and a length of 0 (nothing to remove), you can insert an item at that position.

$fruits = array("Apple", "Banana", "Cherry");
$new_fruit = "Orange";
array_splice($fruits, 1, 0, $new_fruit); // insert "Orange" at index 1
var_dump($fruits);



?>