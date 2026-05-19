<?php

namespace Models;

class User
{
    public static function isAuth(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function getName()
    {
        return $_SESSION['user']['full_name'];
    }

    public static function getId()
    {
        return $_SESSION['user']['id'];
    }

    public static function isAdmin(): bool
    {
        return $_SESSION['user']['id_role'] == 2;
    }
}