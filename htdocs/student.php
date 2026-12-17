<?php
$student = [
    "name" => "MD Zarif Azfar",
    "id" => "25-61065-1",
    "dept" => "CNCS",
    "cgpa" => 3.44
];

echo "Name: " . $student["name"] . "<br><br>";

foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}

$student["semester"] = "Fall 2026-27";
$student["cgpa"] = 3.85;

echo "<br>After update:<br>";
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}
