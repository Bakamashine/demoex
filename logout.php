<?php
require $_SERVER['DOCUMENT_ROOT'] . "/config.php";

(new \Auth\Authorization())->Logout();