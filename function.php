<?php

// function sum($x, $y) {
//   $z = $x + $y;
//   return $z;
// }
// $sum1 = sum(3,4);
// echo "\"5+10\" = $sum1\n";
// echo "5 + 10 = ", sum(5, 10),"\n";
// echo "7 + 13 = " . sum(7, 13) . "<br>";
// echo "2 + 4 = " . sum(2, 4);


// variadic funtion
function sumMyNumbers(...$x) {
  $n = 0;
  $len = count($x);
  echo $len,PHP_EOL;
  for($i = 0; $i < $len; $i++) {
    $n += $x[$i];
  }
  return $n;
}

$a = sumMyNumbers(5, 2, 6, 2, 7, 7);
echo $a;

?>