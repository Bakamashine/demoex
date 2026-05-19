<?php

namespace Repository;

class DepartmentRepository extends Repository
{
    public function getAll(): array
    {
        return self::$con->query("SELECT * FROM department")->fetchAll();
    }
}