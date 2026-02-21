<?php

require_once "data/Person.php";

$person = new person();
$person->name = "ival";
$person->address = null;
$person->country = null;
$person->age = 27;

$person->sayHello("rahmat");
$person->sayHello(null);
