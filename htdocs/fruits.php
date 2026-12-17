<?php
$fruits = ["Mango", "Banana", "Apple"];
echo "First: " . $fruits[0] . "<br>";
echo "Count: " . count($fruits) . "<br>";

$fruits[] = "Orange";
echo "Last: " . $fruits[3] . "<br>";

$fruits[1] = "Guava";
var_dump($fruits);
?>
