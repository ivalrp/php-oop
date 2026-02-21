<?php

require_once "data/Animal.php";

use Data\{Animal, Cat, Dog};

$cat = new Cat();
$cat->name = "luna";

$dog = new Dog();
$dog->name = "jamal";

$cat->run();
$dog->run();