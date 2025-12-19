<?php
  //explode string to array
$fruits = "apple,banana,grape,orange";

$arr = explode(",", $fruits);

foreach ($arr as $fruit) {
    echo $fruit . "<br>";
}

$joined = implode(" | ", $arr);
echo $joined;
?>
