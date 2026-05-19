<?php

namespace Middleware;

use Contracts\IMiddleware;


class GuestMiddleware extends Middleware implements IMiddleware
{

    public function Validate(): void
    {
        if (isset($_SESSION['user'])) {
            self::DefaultRedirect("/");
        }
    }
}
