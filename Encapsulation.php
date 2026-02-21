<?php

require_once "data/Category.php";

$category = new Category();
$category->setName("Jamal");
$category->setExpensive(true);

echo "Nama : {$category->getName()}" . PHP_EOL;
echo "Expensive : {$category->isExpensive()}". PHP_EOL;