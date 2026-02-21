<?php

use const Helper\APPLICATION;

require_once "data/Person.php";
require_once "data/NameSpace.php";

$manager = new PersonDua();

$manager->name = "ival";
$manager->sayHello("tamrin");

$vcmanager = new Person();
$vcmanager->name = "korim";
$vcmanager->sayHello("jamal");

var_dump($manager);
var_dump($vcmanager);


// cara memanggil helper 
echo Helper\APPLICATION . PHP_EOL;

Helper\helpme();