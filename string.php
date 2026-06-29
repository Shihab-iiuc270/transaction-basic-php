<?php
//  echo strlen('bismillah');
$txt = "I am Shihab";

 echo str_word_count($txt),PHP_EOL;

 echo str_contains($txt,'am'),PHP_EOL;

 echo strpos($txt,'am'),PHP_EOL;

 echo str_starts_with($txt,'I'),PHP_EOL;

 echo str_ends_with($txt,"b"),PHP_EOL;

 echo strtoupper($txt),PHP_EOL;

 echo strtolower($txt),PHP_EOL;

 echo str_replace("Shihab","MSU",$txt),PHP_EOL;

 echo $txt,PHP_EOL;

 echo strrev($txt),PHP_EOL;

 echo trim($txt),PHP_EOL;

$x = explode(" ", $txt);

print_r($x);
 $x = "Hello";
$y = "World";
$z = $x ." ". $y;
echo $z,PHP_EOL;
echo "$x $y",PHP_EOL;

$x = "Hello World!";
echo substr($x, -5, 3),PHP_EOL;

?>
