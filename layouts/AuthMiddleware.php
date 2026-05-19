<?php
require($_SERVER['DOCUMENT_ROOT'] . "/config.php");

use Middleware\AuthMiddleware;

(new AuthMiddleware())->Validate();
