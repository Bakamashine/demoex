<?php

namespace Repository;

use Auth\Authorization;
use Core\DB;

class UserRepository extends Repository
{
    private string $name;
    private string $password;
    private string $email;
    private string $phone;
    private string $TableName;
    private string $department_id;


    private Authorization $auth;

    public function __construct(Authorization $auth)
    {
        $this->auth = $auth;
        $email = $this->auth->getEmail();
        $password = $this->auth->getPassword();
        $phone = $this->auth->getPhone();
        $name = $this->auth->getName();
        $department_id = $this->auth->getDepartmentId();
        if (isset($email, $password)) {
            $this->setValues($email, $password, $name, $phone, $department_id);
        }
    }

    public function setValues(string $email, string $password, string $name, string $phone, string $department_id): self
    {
        $this->name = $name;
        $this->password = $password;
        $this->email = $email;
        $this->phone = $phone;
        $this->TableName = $this->auth->TableName;
        $this->department_id = $department_id;
        return $this;
    }

    public function make(): bool
    {
        $stmt = DB::$con->prepare("insert into $this->TableName (full_name, password, email, phone, id_department)
		values (?, ?, ?, ?,?)");
        $stmt->execute([$this->name, $this->auth->getPasswordService()->HashPassword($this->password), $this->email, $this->phone, $this->department_id]);
        echo "User Created!";
        return true;
//       $this->auth->Auth($stmt->fetch());
    }
}