<?php
require $_SERVER['DOCUMENT_ROOT'] . "/layouts/AdminMiddleware.php";
require $_SERVER['DOCUMENT_ROOT'] . "/includes/header.php";
$task_obj = new \Repository\TaskRepository();
$status_obj = new \Repository\StatusRepository();
$tasks = $task_obj->getAll();
$status = $status_obj->getAll();

?>
<h1 class="text-center">Добро пожаловать на административную страницу</h1>

<table class="table">
    <thead>
    <tr>
        <th scope="col">#</th>
        <th scope="col">id_user</th>
        <th scope="col">id_category</th>
        <th scope="col">id_status</th>
        <th scope="col">Description</th>
        <th scope="col">-</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <th scope="row"><?= $task['id'] ?></th>
            <td><?= $task['id_user'] ?></td>
            <td><?= $task['id_category'] ?></td>
            <td><?= $task['id_status'] ?></td>
            <td><?= $task['description'] ?></td>

            <td>
                <form action="/scripts/update_task.php" method="post">
                    <label for="status_<?= $task['id'] ?>"></label>
                    <input type="hidden" value="<?= $task['id'] ?>" name="task_id">
                    <select name="status_id" id="status_<?= $task['id'] ?>" class="form-select">
                        <option>Выберите что-нибудь</option>
                        <?php foreach ($status as $st): ?>
                            <option value="<?= $st['id'] ?>"><?= $st['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-link">Update</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
