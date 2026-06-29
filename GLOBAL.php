<?php
$x = 75;

function myfunction() {
  echo $GLOBALS['x'];
}

myfunction();


// Variables created inside a function only belongs to that function, but you can create global variables inside a function by using the $GLOBALS syntax.

// Example
// Create a global variable (z) inside a function, and use it outside of the function:

$x = 10;
$y = 20;

function result() {
  $GLOBALS['z'] = $GLOBALS['x'] + $GLOBALS['y'];
}

result();
echo $z;
?>