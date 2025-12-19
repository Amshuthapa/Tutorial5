<?php
$globalVar = "I am global";

function testScope1() {
    // Will not be working – $globalVar not accessible
   // echo $globalVar; 
}

function testScope2() {
    global $globalVar; // now accessible
    echo $globalVar;
}

testScope1(); 
echo "<br>";
testScope2(); 
?>
