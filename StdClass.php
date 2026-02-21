<?php

$array = [
    "firstName" => "Ival",
    "midleName" => "Racha",
    "lastName" => "Pratama"
];

$object = (object)$array;

// var_dump($object);
echo "firstName : $object->firstName". PHP_EOL;
echo "midleName : $object->midleName". PHP_EOL;
echo "lastname : $object->lastName". PHP_EOL;

// back to array
$backToArray = (array)$object;
var_dump($backToArray);