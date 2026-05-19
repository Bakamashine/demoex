<?php

namespace Repository;

class CategoryRepository extends Repository
{
    public function getAll(): array
    {
        return self::$con->query("select * from category")->fetchAll();
    }
}