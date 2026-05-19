<?php

namespace Repository;

class TaskRepository extends Repository
{
    public function getAll(): array
    {
        return self::$con->query("select * from task")->fetchAll();
    }

    public function make(int $id_user, int $id_category, int $id_status, string $description): bool
    {
        $stmt = self::$con->prepare("insert into task (id_user, id_category, id_status, description) values (?, ?, ?, ?)");
        $stmt->execute([$id_user, $id_category, $id_status, $description]);
        return true;
    }

    public function update(int $id_status, int $task_id): bool
    {
        $stmt = self::$con->prepare("update task set id_status = ? where id = ?");
        $stmt->execute([$id_status, $task_id]);
        return true;
    }
}