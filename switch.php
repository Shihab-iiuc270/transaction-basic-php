<?php
$favcolor = "green";

switch ($favcolor) {
  case "red":
    echo "Your favorite color is red!";
    break;
  case "blue":
    echo "Your favorite color is blue!";
    break;
  case "green":
    echo "Your favorite color is green!";
    break;
  default:
    echo "Your favorite color is neither red, blue, nor green!";
}
$favcolor = 100;

switch (true) {
    case ($favcolor > 100):
        echo "Your favorite color is red!";
        break;
    case ($favcolor < 100):
        echo "Your favorite color is blue!";
        break;
    case ($favcolor == 100):
        echo "Your favorite color is green!";
        break;
    default:
        echo "Your favorite color is neither red, blue, nor green!";
}
?>