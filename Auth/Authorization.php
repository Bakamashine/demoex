<?php

namespace Auth;

use Core\DB;
use Service\PasswordHash;
use Traits\Redirect;

/**
 * Авторизация
 */
class Authorization
{
    use Redirect;

    /** @var string Имя таблицы для пользователя */
    public string $TableName = "user";
    /**
     * @var string  Почта пользователя
     */
    protected string $email;
    /**
     * @var string Пароль пользователя
     */
    protected string $password;
    /**
     * @var string   Телефон пользователя
     */
    protected string $phone;
    /** @var string Имя пользователя */
    protected string $name;
    /** @var string Департамент пользователя */
    protected string $department_id;
//    private static string $StaticTableName = "users";
    protected \Service\PasswordHash $passwordService;

    public function __construct()
    {
        $this->passwordService = new PasswordHash();
    }

    /**
     * Удаление сессии и редирект на главную страницу
     * @return void
     */
    public static function Logout(): void
    {
        session_start();
        unset($_SESSION['user']);
        session_destroy();
        Redirect::DefaultRedirect("/");
    }

//    public function setLoginValues(string $email, string $password): static
//    {
//        $this->email = $email;
//        $this->password = $password;
//        return $this;
//    }

    /**
     * Нахождение пользователя
     * @return ?string Вызывает метод Auth
     */
    public function Login(): ?string
    {
        try {
            $stmt = DB::$con->prepare("select * from $this->TableName where email = ?");
            $stmt->execute([$this->email]);
            $foundedUser = $stmt->fetch();
            if ($foundedUser && $this->passwordService->CheckPassword($this->password, $foundedUser['password'])) {
                $this->Auth($foundedUser);
                return null;
            }
            throw new \Exception();
        } catch (\Exception $e) {
            return "User not found!";
        }
    }




    /**
     * Сеттер для данных по умолчанию
     * $this->name = "ivan"
     * $this->password = md5("moredock1")
     * @return void
     */
//	public function CreateUserSetValues(): void
//	{
//		$this->name = "ivan";
////		$this->password = md5("moredock1");
//        $this->password = $this->passwordService->HashPassword('')
//	}

    /**
     * Создание пользователя и его авторизация
     * @return void
     */
//	public function CreateUser(): void
//	{
//
//	}

    /**
     * Сохранение пользователя в сессию
     * @param array $user
     * @return void
     */
    protected function Auth(array $user): void
    {
        session_start();
        $_SESSION['user'] = $user;
        Redirect::DefaultRedirect();
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDepartmentId(): string
    {
        return $this->department_id;
    }

    public function getPasswordService(): PasswordHash
    {
        return $this->passwordService;
    }

    public function setEmail(string $email): Authorization
    {
        $this->email = $email;
        return $this;
    }

    public function setDepartmentId(string $department_id): Authorization
    {
        $this->department_id = $department_id;
        return $this;
    }

    public function setName(string $name): Authorization
    {
        $this->name = $name;
        return $this;
    }

    public function setPhone(string $phone): Authorization
    {
        $this->phone = $phone;
        return $this;
    }
}
