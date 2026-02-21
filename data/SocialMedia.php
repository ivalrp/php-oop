<?php

class SocialMedia
{
    public string $name;

    //final function tidak bisa diturunkan lagi
    final public function login(string $username, string $password):bool
    {
        return true;
    }
}

final class Facebook extends SocialMedia
{
    //final class tidak bisa diturunkan lagi
}

class FakeFacebook extends SocialMedia
{
    // public function login(string $username, string $password):bool
    // {
    //     return false;
    // }
}