<?php

namespace Repository;

use Traits\Redirect;

abstract class Repository extends \Core\DB
{
    use Redirect;

    public static function Create(): static
    {
        return new static();
    }
}
