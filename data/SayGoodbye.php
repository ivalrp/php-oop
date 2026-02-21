<?php

namespace Data\Traits;

trait SayGoodbye
{
    public function goodBye(?string $name): void
    {
        if(is_null($name)){
            echo "Goodbye" . PHP_EOL;
        } else {
            echo "Goodbye $name". PHP_EOL;
        }
    }
}

trait sayHello
{
    public function hello(?string $name): void
    {
        if(is_null($name)){
            echo "Goodbye" . PHP_EOL;
        } else {
            echo "Goodbye $name". PHP_EOL;
        }
    }
}

trait HashName
{
    public string $name;
}

trait CanRun
{
    public abstract function run(): void;
}
class Person
{
    use SayGoodbye, sayHello, HashName, CanRun;

    public function run(): void
    {
        echo "Person $this->name run". PHP_EOL;
    }

}