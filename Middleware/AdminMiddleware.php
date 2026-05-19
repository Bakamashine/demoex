<?php

namespace Middleware;

use Contracts\IMiddleware;
use Traits\Redirect;

class AdminMiddleware extends Middleware implements IMiddleware
{

    public function Validate(): void
    {
        if (!isset($_SESSION['user'])) {
            Redirect::DefaultRedirect("/");
        }

        if ($_SESSION['user']['id_role'] != 2) {
            Redirect::DefaultRedirect("/");
        }
    }
}
