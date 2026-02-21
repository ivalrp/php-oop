<?php

require_once "data/Person.php";
echo Person::AUTHOR . PHP_EOL;

$jamal = new Person();
$rohimat = new Person();

$jamal->name = "jamal";
$rohimat->name = "rohimat";

var_dump($jamal);
var_dump($rohimat);

echo $jamal->info();
echo $rohimat->info();
