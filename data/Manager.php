<?php

class Manager{

public string $name;

function sayHello(){
    echo "Hello im Manager $this->name" .PHP_EOL;
    }
}

class ViceManager extends Manager{

function sayHello()
{
    echo "Hello im ViceManager $this->name" .PHP_EOL;
}
}