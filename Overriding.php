<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "Budi";

$vcmanager = new ViceManager();
$vcmanager->name = "anom";

$manager->sayHello();
$vcmanager->sayHello();
