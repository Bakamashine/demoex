<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    require $_SERVER['DOCUMENT_ROOT'] . "/config.php";

    if (!isset($_POST['status_id'], $_POST['task_id']) || !is_numeric($_POST['status_id']) || !is_numeric($_POST['task_id'])) {
        http_response_code(400);
        echo "Invalid input data";
        exit;
    }

    $status_id = (int)$_POST['status_id'];
    $task_id = (int)$_POST['task_id'];

    $task_obj = new \Repository\TaskRepository();
    $task_obj->update($status_id, $task_id);
    \Traits\Redirect::DefaultRedirect("/admin.php");
}
