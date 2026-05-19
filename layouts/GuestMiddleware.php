<?php
require($_SERVER['DOCUMENT_ROOT'] . "/config.php");

(new \Middleware\GuestMiddleware())->Validate();
