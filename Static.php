<?php

require_once "helper/MathHelper.php";

use Helper\MathHelper;

// ini tidak bisa
// $mathHelper = new MathHelper();
// $mathHelper->name . PHP_EOL;

// cara mengakses static
echo MathHelper::$name . PHP_EOL;
$result = MathHelper::sum(10,10,10,10,10);
echo "result : $result". PHP_EOL;