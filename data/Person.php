<?php

class Person
{
    const AUTHOR = "Jugon in Programming";
    var string $name;
    var ?string $address = null;
    var ?string $country;
    var int $age;

    function sayHello(?string $name){
        if (is_null($name)){
            echo "Halloo my name is $this->name".PHP_EOL;
        } else {
            echo "My name is $name".PHP_EOL;
        }
    }

    function info(){
        echo "AUTHOR :  ". self::AUTHOR . PHP_EOL;
    }
}

class User{
    var string $name;
    var string $status;

    function __construct(string $name,string $status)
    {
        $this->name = $name;
        $this->status = $status;
    }

    function sayHello(?string $name){
            if (is_null($name)){
                echo "Halloo my name is $this->name".PHP_EOL;
            } else {
                echo "My name is $name".PHP_EOL;
            }
        }
}

class PersonDua extends Person
{
    
}