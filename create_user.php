<?php

require($_SERVER['DOCUMENT_ROOT'] . "/config.php");

use Auth\Authorization;
use Middleware\Middleware;

$auth = new Authorization();
//$auth->CreateUserSetValues();
//$auth->CreateUser();
Middleware::RedirectStatic("/admin.php");
