<?php

namespace Auth;

use Repository\UserRepository;
use Validation\BasicValidation;

class Register extends Authorization
{
    private UserRepository $userRepository;

    public function __construct()
    {
        parent::__construct();
//        $this->setUserRepository();
    }

    public function setUserRepository(): static
    {
        $this->userRepository = new UserRepository($this);
        return $this;
    }

    /**
     * Регистрация
     * @return array|string
     */
    public function Register(): array|string
    {
        $result = $this->Validate();
        if ($result) return $result;
        if ($this->userRepository->make()) {
            return $this->Login();
        }
        echo "Произошла неизвестная ошибка";
        die(1);
    }

    protected function Validate(): array
    {

        $result_name = (new BasicValidation())->setValues($this->email, "name")
            ->checkMinSize();
        $result_password = (new BasicValidation())->setValues($this->password, "password")
            ->checkMinSize();

        return array_merge($result_name->errorBag, $result_password->errorBag);
    }

    /**
     * Сеттер для данных
     * @param string $email
     * @param string $password
     * @param string $name
     * @param string $phone
     * @param string $department_id
     * @return Authorization
     */
    public function setValues(string $email, string $password, string $name, string $phone, string $department_id): Authorization
    {
        $this->email = $email;
        $this->password = $password;
        $this->name = $name;
        $this->phone = $phone;
        $this->department_id = $department_id;
        return $this;
    }
}