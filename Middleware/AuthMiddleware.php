<?php

namespace Middleware;

use Contracts\IMiddleware;
use Traits\Redirect;

class AuthMiddleware extends Middleware implements IMiddleware
{
    /**
     * Редирект если пользователь не авторизирован
     * @return void
     */
    public function Validate(): void
    {
        if (!isset($_SESSION['user'])) {
            Redirect::DefaultRedirect("/");
        }
    }

}
