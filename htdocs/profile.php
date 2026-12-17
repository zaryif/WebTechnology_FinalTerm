<?php
// Student profile card mini project
/*
   Stores student details in variables and prints them
   using both double-quoted interpolation and dot concatenation.
*/
$name = "MD Zarif Azfar";
$id = "25-61065-1";
$dept = "CNCS";
$lang = "PHP";

echo "<h1>$name</h1>";
echo "ID: $id<br>";
echo 'Department: ' . $dept . '<br>';
echo 'Favourite language: ' . $lang . '<br>';
echo "Your name has " . strlen($name) . " characters";
?>
