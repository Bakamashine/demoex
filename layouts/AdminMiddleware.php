<?php
require($_SERVER['DOCUMENT_ROOT'] . "/config.php");

use Middleware\AdminMiddleware;
use Middleware\AuthMiddleware;

(new AuthMiddleware())->Validate();
(new AdminMiddleware())->Validate();
