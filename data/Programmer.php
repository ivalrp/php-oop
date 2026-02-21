<?php

class Programmer{

    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}

class FrontendDev extends Programmer{

}

class BackendDev extends Programmer{

}

class Company{
    public Programmer $programmer;
}

function sayHelloProgrammer(Programmer $programmer)
{
    if ($programmer instanceof BackendDev){
        echo "Hallo backend programmer $programmer->name". PHP_EOL;
    } elseif ($programmer instanceof FrontendDev){
        echo "Hallo frontend Programmer $programmer->name". PHP_EOL;
    } else {
        echo "Hallo Programmer $programmer->name" . PHP_EOL;
    }
}