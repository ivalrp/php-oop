<?php

class Student
{
    public string $id;
    public string $name;
    public int $value;
    private string $sample;

    function setSample(string $sample): void{
        $this->sample = $sample;
    }

    function __clone()
    {
        unset($this->sample);
    }

    function __toString()
    {
        return "Student id: $this->id, name : $this->name, value : $this->value";
    }

}