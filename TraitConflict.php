<?php

trait A
{
    function doA(){
        echo "a" .PHP_EOL;
    }

    function doB()
    {
        echo "b" . PHP_EOL;
    }
} 

trait B{
        function doA(){
        echo "A" .PHP_EOL;
    }

    function doB()
    {
        echo "B" . PHP_EOL;
    }
}


class Sample
{
    use A,B{
        A::doA insteadof A;
        B::doB insteadof B;
    }
}

$sampe = new Sample();
$sample->doA();
$sample->doB();