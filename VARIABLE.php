<?php

//Static Declaration
 function myTest() {
  static $x = 0; // static scope
  echo $x ,PHP_EOL;
  $x++;
}

myTest();
myTest();
myTest();
//print --> 0 1 2

//-------------

//LOCAL VARIAL 

// function myTest() {
//   $x = 5; // local scope
//   echo "Variable x inside function is: $x";
// }
// myTest();

// // using x outside the function will not work
// echo "Variable x outside function is: $x";

//---------

// GLOBAL VARIABLE
// $x = 5; // global scope

// function myTest() {
//   // using x inside this function will not work
//   echo "Variable x inside function is: $x";
// }
// myTest();

// echo "Variable x outside function is: $x";

//------------------

//global Keyword PHP
// $x = 5;
// $y = 10;

// function myTest() {
//   global $x, $y;
//   $y = $x + $y;

// }

// myTest();
// echo $y; // outputs 15
    
?>