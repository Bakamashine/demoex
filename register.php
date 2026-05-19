<?php
require $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
require $_SERVER['DOCUMENT_ROOT'] . "/layouts/GuestMiddleware.php";

use Auth\Register;

$department = (new \Repository\DepartmentRepository())->getAll();
?>
<h1 class="text-center">Регистрация</h1>
<form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
    <div class="mb-3">
        <label for="exampleInputName" class="form-label">Имя</label>
        <input type="text" class="form-control" id="exampleInputName" name="name" required>
    </div>
    <div class="mb-3">
        <label for="exampleInputName" class="form-label">Телефон</label>
        <input type="text" class="form-control" id="exampleInputName" name="phone" required>
    </div>
    <div class="mb-3">
        <label for="exampleInputName" class="form-label">Почта</label>
        <input type="email" class="form-control" id="exampleInputName" name="email" required>
    </div>
    <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Пароль</label>
        <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>
    </div>
    <div class="mb-3">
        <label for="exampleInputPassword2" class="form-label">Подтверждение пароля</label>
        <input type="password" class="form-control" id="exampleInputPassword2" name="password_confirm" required>
    </div>
    <div class="mb-3">
        <label for="department" class="form-label">Департамент</label>
        <select id="department" class="form-select" name="department_id">
            <option>Выберите департамент</option>
            <?php foreach ($department as $dep): ?>
                <option value="<?= $dep['id'] ?>"><?= $dep['name'] ?> | <?= $dep['code'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
    <a href="/login.php" class="btn btn-link">Уже есть аккаунт?</a>
</form>

<?php
if (isset($_POST['name'], $_POST['password'], $_POST['password_confirm'], $_POST['email'], $_POST['phone'], $_POST['department_id']) && $_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department_id = $_POST['department_id'];

    if ($password !== $password_confirm) {
        http_response_code(422);
        echo "Пароли не совпадают!";
        return;
    }

    $register = new Register();
    $result = $register->setEmail($email)
            ->setPassword($password)
            ->setName($name)
            ->setPhone($phone)
            ->setDepartmentId($department_id)
            ->setUserRepository()
            ->Register();


    if ($result && is_array($result)) {
        http_response_code(422);
        foreach ($result as $error) {
            foreach ($error as $key => $message) {
                echo $message . "<br>";
            }
        }
    }
}
?>

</body>
</html>
