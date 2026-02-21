<?php
require_once "data/NameSpace.php";
require_once "data/Person.php";

use One\{Conflict as conflict1,Sample as sample, Dummy as dummy};
use Two\Conflict as conflict2;
use function Helper\helpme as help;

help();