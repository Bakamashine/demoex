<?php
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
require $_SERVER['DOCUMENT_ROOT'] . "/layouts/GuestMiddleware.php";

use Auth\Authorization;

$error = null;

?>
<h1 class="text-center">Auth</h1>
<form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email"
               required>
    </div>
    <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>

    </div>
    <button type="submit" class="btn btn-primary">Auth</button>
</form>

<?php
if (isset($_POST['email'], $_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $auth = new Authorization();

    $result = $auth->setEmail($email)
            ->setPassword($password)
            ->Login();

    if ($result !== null) {
        echo "<div class='alert alert-danger mt-3'>$result</div>";
    }
}
?>
