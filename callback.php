<?php
   $sum = function(callable $c,...$numbers){
    return $c(array_sum($numbers),23);
   };

   echo $sum('foo',1,2,3,4);
   function foo($element,$x){
    return $element *2 +$x;
   }



   $a = array(1,2,3,4);
   $x = array_map(fn($item) => $item *2,$a);
   print_r($x);
?>