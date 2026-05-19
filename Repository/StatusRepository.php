<?php

namespace Repository;

class StatusRepository extends Repository
{
    public function getAll(): array
    {
        return self::$con->query("select * from status")->fetchAll();
    }
}