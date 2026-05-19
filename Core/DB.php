<?php

namespace Core;

use PDO;
use PDOException;

// require "config.php";

class DB
{

    /**
     * Переменная для подключения к БД
     * @var PDO
     */
    public static PDO $con;
    /**
     * Имя хоста
     * @var string
     */
    private static string $host;
    /**
     * Кодировка для БД
     * @var string
     */
    private static string $charset;
    /**
     * Название БД
     * @var string
     */
    private static string $db_name;
    /**
     * Имя пользователя БД
     * @var string
     */
    private static string $user;
    /**
     * Пароль от БД
     * @var string
     */
    private static string $password;
    /**
     * Опции для PDO
     * @var array
     */
    private static array $opt;

    /**
     * Сеттер для значений
     * @param string $host
     * @param string $charset
     * @param string $db_name
     * @param string $user
     * @param string $password
     * @return void
     */
    public static function setValueDB(
        string $host,
        string $charset,
        string $db_name,
        string $user,
        string $password,
    )
    {
        self::$host = $host;
        self::$charset = $charset;
        self::$db_name = $db_name;
        self::$user = $user;
        self::$password = $password;
    }

    /**
     * Сеттер для опций PDO
     * @param array $opt
     * @return void
     */
    public static function setOptDB(array $opt)
    {
        self::$opt = $opt;
    }

    /**
     * Подключение к БД
     * @return void
     */
    public static function connect()
    {
        try {
            global $tables_count;
            $dsn = "mysql:host=" . self::$host . ";charset=" . self::$charset;
            self::$con = new PDO($dsn, self::$user, self::$password, self::$opt);
            $db_name = self::$db_name;
            $query = self::$con->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db_name'");
            if ($query->rowCount() === 0) {
                self::$con->exec("CREATE DATABASE $db_name CHARACTER SET " . self::$charset . " COLLATE " . self::$charset . "_general_ci");
            }
            self::$con->exec("USE `$db_name`");
            $tables = self::$con->query("show tables")->fetchAll();
            if (count($tables) < $tables_count) {
                $sql_query = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/v2.sql");
                if (is_string($sql_query)) {
                    $queries = array_filter(array_map("trim", explode(";", $sql_query)));
                    foreach ($queries as $query) {
                        self::$con->query($query);
                    }
                }
            }


        } catch (PDOException $e) {
            echo "Ошибка подключения к БД: " . $e->getMessage();
            die(1);
        }
    }

    public static function getConnection(): PDO|null
    {
        if (self::$con == null) {
            throw new \RuntimeException("Соединение с БД не инициализировано.");
        }
        return self::$con;
    }

    private static function Migrate()
    {

    }
}
