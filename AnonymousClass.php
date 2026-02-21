<?php

interface Helloworld
{
    function sayHello():void;
}

// cara biasa

// class Sample implements Helloworld
// {
//     function sayHello(): void
//     {
//         echo "Hello World" . PHP_EOL;
//     }
// }

// $helloworld = new Sample(); // cara biasa


// pakai anonymous class

$helloworld = new class implements Helloworld {
    public function sayHello(): void
    {
        echo "Hello World" . PHP_EOL;
    }
}; // cara membuat anonymous class
$helloworld->sayHello();