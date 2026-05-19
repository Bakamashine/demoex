<?php require $_SERVER['DOCUMENT_ROOT'] . '/config.php';

use Models\User;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <title>Help!!</title>
</head>
<body>
<header>
    <nav>
        <?php if (!\Models\User::isAuth()): ?>
            <a href="/login.php" class="btn btn-dark">Авторизация</a>
            <a href="/register.php" class="btn btn-dark">Регистрация</a>
        <?php else: ?>
            <a href="/logout.php" class="btn btn-dark">Выход</a>
            <a href="/home.php" class="btn btn-dark">Домашняя страница</a>
            <?php if (User::isAdmin()): ?>
                <a href="/admin.php" class="btn btn-dark">Административная страница</a>
            <?php endif; ?>
        <?php endif; ?>
    </nav>
</header>
<p class="text-center">Вы авторизированы как: <?= User::getName() ?></p>
