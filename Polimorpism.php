<?php

require_once "data/Programmer.php";

$company = new Company();
$company->programmer = new Programmer("ival");
var_dump($company);
$company->programmer = new BackendDev("juni");
var_dump($company);

sayHelloProgrammer(new BackendDev("Ival"));
sayHelloProgrammer(new FrontendDev("Dede"));
sayHelloProgrammer(new Programmer("Jamals"));