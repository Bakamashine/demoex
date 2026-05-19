# DnevnikRu Vanilla PHP

Система управления заявками на чистом PHP с ролевой моделью доступа, регистрацией, авторизацией и панелью администратора для модерации задач.

## Требования

- PHP 8.2+
- MariaDB / MySQL
- Composer
- Веб-сервер с поддержкой PHP (Apache, Nginx и т.д.)

## Установка

1. Клонируйте репозиторий в корневую директорию веб-сервера.
2. Установите зависимости Composer:
   ```bash
   composer install
   ```
3. Создайте директорию `session/` и убедитесь, что она доступна для записи:
   ```bash
   mkdir -p session && chmod 777 session
   ```
4. Настройте учётные данные базы данных в `config.php`:
   ```php
   $host     = "localhost";
   $db_name  = "exam";
   $user     = "root";
   $password = "ваш_пароль";
   ```
5. Импортируйте схему базы данных:
   ```bash
   mysql -u root -p < v2.sql
   ```
   Или позвольте приложению автоматически создать базу данных и таблицы при первом запросе через `Core\DB::connect()`.
6. Укажите корневую директорию веб-сервера на папку проекта.
7. Перейдите по адресу `http://localhost/index.php` в браузере.

## Структура проекта

```
├── Auth/
│   ├── Authorization.php        # Вход, выход, управление сессиями
│   └── Register.php             # Регистрация пользователя с валидацией
├── Contracts/
│   └── IMiddleware.php          # Интерфейс для классов промежуточной обработки
├── Controller/
│   ├── Controller.php           # Абстрактный базовый контроллер
│   └── SubjectController.php    # CRUD-контроллер для предметов
├── Core/
│   └── DB.php                   # Менеджер PDO-подключений (статический)
├── Middleware/
│   ├── Middleware.php           # Абстрактная базовая промежуточная обработка
│   ├── AuthMiddleware.php       # Требует авторизованного пользователя
│   ├── AdminMiddleware.php      # Требует роль администратора (id_role = 2)
│   └── GuestMiddleware.php      # Требует неавторизованного пользователя
├── Models/
│   └── User.php                 # Статический хелпер пользователя (isAuth, isAdmin и т.д.)
├── Repository/
│   ├── Repository.php           # Абстрактный базовый репозиторий (extends DB)
│   ├── CategoryRepository.php   # Доступ к данным категорий
│   ├── DepartmentRepository.php # Доступ к данным департаментов
│   ├── StatusRepository.php     # Доступ к данным статусов
│   ├── TaskRepository.php       # CRUD-операции с задачами
│   └── UserRepository.php       # Создание пользователей
├── Service/
│   └── PasswordHash.php         # Обёртка для хеширования паролей bcrypt
├── Trait/
│   └── Redirect.php             # Методы редиректа (JS и HTTP header)
├── Validation/
│   └── BasicValidation.php      # Валидация длины строк
├── layouts/                     # Файлы-обёртки middleware для страниц
│   ├── AuthMiddleware.php
│   ├── AdminMiddleware.php
│   └── GuestMiddleware.php
├── scripts/
│   └── update_task.php          # Обработчик формы/AJAX для обновления статуса задач
├── includes/
│   └── header.php               # Общий HTML-заголовок + навигация
├── css/                         # Таблицы стилей (Bootstrap + кастомные)
├── session/                     # Директория хранения PHP-сессий
├── vendor/                      # Автозагрузка Composer
├── config.php                   # Учётные данные БД, настройки сессии, автозагрузка
├── index.php                    # Целевая страница (редирект гостей)
├── login.php                    # Форма входа + обработчик
├── register.php                 # Форма регистрации + обработчик
├── home.php                     # Страница создания задач для авторизованных
├── admin.php                    # Панель администратора для управления задачами
├── logout.php                   # Обработчик выхода
├── create_user.php              # Утилита для создания начальных пользователей
├── v2.sql                       # Схема БД и начальные данные
└── composer.json                # Конфигурация автозагрузки PSR-4
```

## Схема базы данных

### `role`

| Столбец | Тип          | Ограничения            | Описание                    |
|---------|--------------|------------------------|-----------------------------|
| id      | INT(11)      | PK, AUTO_INCREMENT     | ID роли                     |
| code    | VARCHAR(255) | NOT NULL               | Машинный код роли           |
| name    | VARCHAR(255) | NOT NULL               | Отображаемое имя            |

Начальные данные: `(1, 'user', 'Зарегистрированный пользователь')`, `(2, 'admin', 'Администратор')`

### `department`

| Столбец | Тип          | Ограничения            | Описание                    |
|---------|--------------|------------------------|-----------------------------|
| id      | INT(11)      | PK, AUTO_INCREMENT     | ID департамента             |
| code    | VARCHAR(255) | NOT NULL               | Машинный код департамента   |
| name    | VARCHAR(255) | NOT NULL               | Отображаемое имя            |

Начальные данные: `(1, 'sales', 'Отдел продаж')`, `(2, 'repair', 'Отдел ремонта')`

### `category`

| Столбец | Тип          | Ограничения            | Описание                    |
|---------|--------------|------------------------|-----------------------------|
| id      | INT(11)      | PK, AUTO_INCREMENT     | ID категории                |
| name    | VARCHAR(255) | NOT NULL               | Название категории          |

Начальные данные: `(1, 'Пример категории')`

### `status`

| Столбец | Тип          | Ограничения            | Описание                    |
|---------|--------------|------------------------|-----------------------------|
| id      | INT(11)      | PK, AUTO_INCREMENT     | ID статуса                  |
| code    | VARCHAR(255) | NOT NULL               | Машинный код статуса        |
| name    | VARCHAR(255) | NOT NULL               | Отображаемое имя            |

Начальные данные: `(1, 'new', 'Новое')`, `(2, 'progress', 'В процессе')`, `(3, 'canceled', 'Отменено')`, `(4, 'done', 'Выполнено')`

### `user`

| Столбец       | Тип           | Ограничения                  | Описание                             |
|---------------|---------------|------------------------------|--------------------------------------|
| id            | INT(11)       | PK, AUTO_INCREMENT           | ID пользователя                      |
| id_role       | INT(11)       | NOT NULL, DEFAULT 1, FK      | FK -> role.id                        |
| id_department | INT(11)       | NOT NULL, FK                 | FK -> department.id                  |
| password      | VARCHAR(255)  | NOT NULL                     | bcrypt-хеш пароля                    |
| full_name     | VARCHAR(255)  | NOT NULL                     | Полное имя                           |
| phone         | VARCHAR(255)  | NOT NULL                     | Номер телефона                       |
| email         | VARCHAR(100)  | NOT NULL                     | Электронная почта (используется для входа) |

Внешние ключи:
- `id_role` -> `role(id)` ON DELETE CASCADE ON UPDATE CASCADE
- `id_department` -> `department(id)` ON DELETE CASCADE ON UPDATE CASCADE

### `task`

| Столбец     | Тип          | Ограничения                  | Описание                             |
|-------------|--------------|------------------------------|--------------------------------------|
| id          | INT(11)      | PK, AUTO_INCREMENT           | ID задачи                            |
| id_user     | INT(11)      | NOT NULL, DEFAULT 1, FK      | FK -> user.id                        |
| id_category | INT(11)      | NOT NULL, FK                 | FK -> category.id                    |
| id_status   | INT(11)      | NOT NULL, FK                 | FK -> status.id                      |
| description | TEXT         | NOT NULL                     | Описание задачи/проблемы             |

Внешние ключи:
- `id_user` -> `user(id)` ON DELETE CASCADE ON UPDATE CASCADE
- `id_category` -> `category(id)` ON DELETE CASCADE ON UPDATE CASCADE
- `id_status` -> `status(id)` ON DELETE CASCADE ON UPDATE CASCADE

## Архитектура

### Пространства имён (PSR-4)

| Пространство имён | Директория   |
|-------------------|--------------|
| `Core\`           | `Core/`      |
| `Repository\`     | `Repository/`|
| `Middleware\`     | `Middleware/`|
| `Auth\`           | `Auth/`      |
| `Controller\`     | `Controller/`|
| `Traits\`         | `Trait/`     |
| `Validation\`     | `Validation/`|
| `Service\`        | `Service/`   |
| `Contracts\`      | `Contracts/` |
| `Models\`         | `Models/`    |

### Основные классы

#### `Core\DB`

Статический менеджер PDO-подключений. Отвечает за создание базы данных, автоматическую миграцию из `v2.sql` и предоставляет общее подключение.

| Метод                      | Параметры                                           | Возврат     | Описание                                 |
|----------------------------|-----------------------------------------------------|-------------|------------------------------------------|
| `setValueDB()`             | `$host, $charset, $db_name, $user, $password`       | `void`      | Устанавливает параметры подключения      |
| `setOptDB()`               | `$opt` (массив)                                     | `void`      | Устанавливает опции PDO                  |
| `connect()`                | нет                                                 | `void`      | Подключается к MySQL, создаёт БД/таблицы при отсутствии |
| `getConnection()`          | нет                                                 | `PDO|null`  | Возвращает активный экземпляр PDO        |
| `Migrate()` *(private)*    | нет                                                 | `void`      | Зарезервирован для логики миграций       |

Статическое свойство: `public static PDO $con`

#### `Auth\Authorization`

Управление входом, выходом и сессиями пользователей. Использует fluent builder паттерн для установки учётных данных.

| Метод              | Параметры            | Возврат          | Описание                                     |
|--------------------|----------------------|------------------|----------------------------------------------|
| `__construct()`    | нет                  | `void`           | Инициализирует сервис PasswordHash           |
| `Login()`          | нет                  | `?string`        | Проверяет учётные данные, запускает сессию при успехе. Возвращает строку ошибки или `null` |
| `Logout()`         | нет (статический)    | `void`           | Уничтожает сессию и выполняет редирект       |
| `Auth()`           | `$user` (массив)     | `void`           | Сохраняет данные пользователя в `$_SESSION`, редирект |
| `setEmail()`       | `$email` (строка)    | `Authorization`  | Fluent setter                                |
| `setPassword()`    | `$password` (строка) | `static`         | Fluent setter                                |
| `setName()`        | `$name` (строка)     | `Authorization`  | Fluent setter                                |
| `setPhone()`       | `$phone` (строка)    | `Authorization`  | Fluent setter                                |
| `setDepartmentId()`| `$id` (строка)       | `Authorization`  | Fluent setter                                |
| `getEmail()`       | нет                  | `строка`         | Геттер                                       |
| `getPassword()`    | нет                  | `строка`         | Геттер                                       |
| `getName()`        | нет                  | `строка`         | Геттер                                       |
| `getPhone()`       | нет                  | `строка`         | Геттер                                       |
| `getDepartmentId()`| нет                  | `строка`         | Геттер                                       |
| `getPasswordService()` | нет              | `PasswordHash`   | Возвращает сервис хеширования                |

Свойство: `public string $TableName = "user"`

#### `Auth\Register` *(наследуется от Authorization)*

Расширяет `Authorization` функциями регистрации и валидации.

| Метод              | Параметры | Возврат        | Описание                                     |
|--------------------|-----------|----------------|----------------------------------------------|
| `__construct()`    | нет       | `void`         | Вызывает конструктор родителя                |
| `setUserRepository()` | нет    | `static`       | Создаёт UserRepository, связанный с этим экземпляром |
| `Register()`       | нет       | `array|string` | Запускает валидацию, создаёт пользователя, выполняет вход. Возвращает массив ошибок или результат входа |
| `Validate()`       | нет       | `array`        | Валидирует email и пароль через BasicValidation |
| `setValues()`      | `$email, $password, $name, $phone, $department_id` | `Authorization` | Массовый сеттер всех полей |

#### `Models\User`

Статический хелпер для чтения данных сессии.

| Метод       | Параметры | Возврат  | Описание                               |
|-------------|-----------|----------|----------------------------------------|
| `isAuth()`  | нет       | `bool`   | Проверяет наличие `$_SESSION['user']`  |
| `getName()` | нет       | `string` | Возвращает `full_name` из сессии       |
| `getId()`   | нет       | `mixed`  | Возвращает `id` из сессии              |
| `isAdmin()` | нет       | `bool`   | Проверяет `id_role == 2`               |

#### `Service\PasswordHash`

Обёртка над встроенными `password_hash` / `password_verify` PHP.

| Метод            | Параметры                           | Возврат  | Описание                                 |
|------------------|-------------------------------------|----------|------------------------------------------|
| `__construct()`  | нет                                 | `void`   | Устанавливает алгоритм `PASSWORD_BCRYPT` |
| `HashPassword()` | `$password`                         | `string` | Возвращает bcrypt-хеш                    |
| `CheckPassword()`| `$password, $stored_hash`           | `bool`   | Проверяет пароль по хешу                 |

#### `Validation\BasicValidation`

Fluent-валидатор длины строк.

| Метод            | Параметры           | Возврат        | Описание                                 |
|------------------|---------------------|----------------|------------------------------------------|
| `setValues()`    | `$value, $key`      | `static`       | Устанавливает значение и его метку       |
| `checkMinSize()` | `$min` (по умолч. 1)| `static`       | Добавляет ошибку, если strlen < $min     |
| `checkMaxSize()` | `$max` (по умолч. 255)| `static`     | Добавляет ошибку, если strlen > $max     |

Свойство: `public array $errorBag = []`

### Репозитории

Все репозитории наследуются от `Repository\Repository` (который наследует `Core\DB`). Используют `self::$con` для выполнения запросов.

| Класс                   | Методы                               | Описание                         |
|-------------------------|--------------------------------------|----------------------------------|
| `Repository\Repository` | `Create()` (статический)             | Фабрика: возвращает `new static()`|
| `TaskRepository`        | `getAll()`, `make()`, `update()`     | CRUD задач                       |
| `UserRepository`        | `__construct(Authorization)`, `setValues()`, `make()` | Создание пользователей с хешированными паролями |
| `CategoryRepository`    | `getAll()`                           | Получение всех категорий         |
| `DepartmentRepository`  | `getAll()`                           | Получение всех департаментов     |
| `StatusRepository`      | `getAll()`                           | Получение всех статусов          |

#### `TaskRepository`

| Метод     | Параметры                                           | Возврат | Описание                   |
|-----------|-----------------------------------------------------|---------|----------------------------|
| `getAll()`| нет                                                 | `array` | SELECT * FROM task         |
| `make()`  | `$id_user, $id_category, $id_status, $description`  | `bool`  | INSERT новой задачи        |
| `update()`| `$id_status, $task_id`                              | `bool`  | UPDATE статуса задачи      |

#### `UserRepository`

| Метод         | Параметры                                         | Возврат | Описание                           |
|---------------|---------------------------------------------------|---------|------------------------------------|
| `__construct()`| `$auth` (Authorization)                          | `void`  | Извлекает значения из Authorization|
| `setValues()` | `$email, $password, $name, $phone, $department_id`| `self`  | Устанавливает внутренние поля      |
| `make()`      | нет                                               | `bool`  | INSERT пользователя с хешем пароля |

### Middleware (Промежуточная обработка)

Все middleware реализуют `Contracts\IMiddleware`.

#### `Contracts\IMiddleware`

| Метод        | Параметры | Возврат | Описание                         |
|--------------|-----------|---------|----------------------------------|
| `Validate()` | нет       | `void`  | Валидирует текущий запрос        |

#### `Middleware\AuthMiddleware`

Перенаправляет неавторизованных пользователей на `/`.

#### `Middleware\AdminMiddleware`

Требует авторизованного пользователя с `id_role == 2`. При отсутствии — редирект на `/`.

#### `Middleware\GuestMiddleware`

Перенаправляет авторизованных пользователей на `/` (предотвращает доступ вошедших к формам входа/регистрации).

#### `Middleware\Middleware` *(абстрактный базовый)*

Предоставляет трейт `Redirect` всем конкретным классам middleware.

### Контроллеры

#### `Controller\Controller` *(абстрактный базовый)*

Фабричный паттерн со статическим методом `Create()` и трейтом `Redirect`.

#### `Controller\SubjectController` *(наследуется от Controller)*

| Метод      | Параметры                                            | Возврат | Описание                     |
|------------|------------------------------------------------------|---------|------------------------------|
| `delete()` | `$id` (int)                                          | `void`  | Удаляет предмет, редирект    |
| `edit()`   | `$id` (int)                                          | `mixed` | Возвращает предмет по ID     |
| `update()` | `$id, $name, $mark, $session, $endAssessment`        | `void`  | Обновляет предмет, редирект  |
| `store()`  | `$name, $mark`                                       | `void`  | Создаёт предмет, редирект    |

### Трейты

#### `Traits\Redirect`

| Метод             | Параметры                     | Возврат | Описание                                     |
|-------------------|-------------------------------|---------|----------------------------------------------|
| `RedirectJS()`    | `$path` (по умолч. `/admin.php`) | `void` | Выводит тег `<script>` с `window.location.href` |
| `DefaultRedirect()`| `$path` (по умолч. `/admin.php`)| `void` | Отправляет `header("Location: $path")` и вызывает `exit` |

### Точки входа (страницы)

| Файл            | Применяемый middleware        | Назначение                             |
|-----------------|-------------------------------|----------------------------------------|
| `index.php`     | нет                           | Целевая страница (редирект через header)|
| `login.php`     | `GuestMiddleware`             | Форма входа и аутентификация           |
| `register.php`  | `GuestMiddleware`             | Форма регистрации с выбором департамента|
| `home.php`      | `AuthMiddleware`              | Страница создания задач                |
| `admin.php`     | `AdminMiddleware`             | Панель управления статусами задач      |
| `logout.php`    | нет                           | Уничтожение сессии и редирект          |
| `create_user.php`| нет                          | Утилита для создания начальных пользователей|

### Поток запросов

**Вход:**
1. `login.php` загружает `header.php` -> `config.php` (инициализация БД, старт сессии)
2. `GuestMiddleware` перенаправляет, если пользователь уже авторизован
3. При POST: `Authorization` проверяет учётные данные через `PasswordHash`
4. При успехе: пользователь сохраняется в `$_SESSION`, редирект через `DefaultRedirect`

**Регистрация:**
1. `register.php` загружает департаменты через `DepartmentRepository`
2. При POST: класс `Register` валидирует, создаёт пользователя через `UserRepository`, затем вызывает `Login()`
3. `UserRepository` хеширует пароль bcrypt перед INSERT

**Создание задачи:**
1. `home.php` требует `AuthMiddleware`
2. При POST: `TaskRepository->make()` вставляет задачу с `User::getId()`

**Обновление статуса задачи:**
1. `admin.php` рендерит таблицу задач с формами выбора статуса
2. Форма отправляет POST на `scripts/update_task.php`
3. Скрипт валидирует входные данные, вызывает `TaskRepository->update()`, редирект обратно

## Сессии

Сессии хранятся в директории `session/` (настроено через `session_save_path()` в `config.php`). Ключ `$_SESSION['user']` содержит полную строку пользователя из базы данных.

## Примечания по безопасности

- Пароли хешируются алгоритмом `PASSWORD_BCRYPT`
- PDO использует подготовленные выражения для всех пользовательских запросов
- `PDO::ATTR_EMULATE_PREPARES` установлен в `false`
- Учётные данные базы хранятся в открытом виде в `config.php` — в продакшене используйте переменные окружения
- CSRF-защита не реализована
- Пароль начального пользователя в `v2.sql` является заполнителем — замените его на валидный bcrypt-хеш перед развёртыванием
