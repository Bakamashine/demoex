<?php

namespace Controller;

use Traits\Redirect;

abstract class Controller
{
    use Redirect;

    public static function Create(): static
    {
        return new static();
    }
}
