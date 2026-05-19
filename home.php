<?php
require $_SERVER['DOCUMENT_ROOT'] . "/layouts/AuthMiddleware.php";
require $_SERVER['DOCUMENT_ROOT'] . "/includes/header.php";
$task_obj = new \Repository\TaskRepository();
$category_obj = new \Repository\CategoryRepository();
$status_obj = new \Repository\StatusRepository();
$categories = $category_obj->getAll();
$status = $status_obj->getAll();
?>
    <h1 class="text-center">Домашняя страница</h1>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
        <div class="mb-3">
            <label for="category" class="form-label">Выберите категорию</label>
            <select id="category" class="form-select" name="category_id">
                <option>Выберите что-нибудь</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="status">Статус</label>
            <select id="status" name="status_id" class="form-select">
                <option>Выберите что-нибудь</option>
                <?php foreach ($status as $st): ?>
                    <option value="<?= $st['id'] ?>"><?= $st['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Описание</label>
            <textarea id="description" name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <button class="btn btn-secondary">Создать заявку</button>
        </div>
    </form>
    </body>
    </html>

<?php

if ($_SERVER['REQUEST_METHOD'] == "POST"
        &&
        isset($_POST['category_id'], $_POST['status_id'], $_POST['description'])) {
    $category_id = $_POST['category_id'];
    $status_id = $_POST['status_id'];
    $description = $_POST['description'];

    if ($task_obj->make(\Models\User::getId(), $category_id, $status_id, $description)) {
        echo "Заявка была успешно создана";
    }
}