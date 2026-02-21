<?php

require_once "data/SayGoodbye.php";

use Data\Traits\{Person, SayGoodbye, sayHello, HashName};

$person = new Person();
$person->goodBye("Bdui");
$person->hello("jamal");

$person->name = "ival";
var_dump($person);

$person->run();
