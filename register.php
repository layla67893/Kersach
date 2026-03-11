<?php
session_start();

/* === ПОДКЛЮЧЕНИЕ К БАЗЕ === */
$servername = "localhost";
$username   = "maks";
$password   = "maks"; // или пусто ""
$dbname     = "praktik";

$conn = new mysqli("localhost", "maks", "maks", "praktik");
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $pass  = trim($_POST["password"]);

    if (strlen($pass) < 6) {
        $error = "Пароль должен быть не менее 6 символов";
    } else {

        // Проверка на существование пользователя
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ? OR phone = ?"
        );
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Пользователь с таким email или телефоном уже существует";
        } else {

            // Хэширование пароля
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            // Добавление пользователя
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $name, $email, $phone, $hash);

            if ($stmt->execute()) {
                $success = "Регистрация прошла успешно!";
            } else {
                $error = "Ошибка при регистрации";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            width: 380px;
            background: #121212;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 25px rgba(0,0,0,0.6);
            color: #fff;
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .register-box input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 6px;
            background: #1e1e1e;
            color: #fff;
            font-size: 14px;
        }

        .register-box input::placeholder {
            color: #aaa;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #0d6efd;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .register-box button:hover {
            background: #0b5ed7;
        }

        .message {
            margin-top: 15px;
            text-align: center;
        }

        .error {
            color: #ff6b6b;
        }

        .success {
            color: #4cd137;
        }

        .login-link {
            margin-top: 15px;
            text-align: center;
        }

        .login-link a {
            color: #0d6efd;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Регистрация</h2>

    <form method="post">
        <input type="text" name="name" placeholder="Имя" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Телефон" required>
        <input type="password" name="password" placeholder="Пароль" required>

        <button type="submit">Зарегистрироваться</button>
    </form>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="login-link">
        <a href="login.php">Уже есть аккаунт? Войти</a>
    </div>
</div>

</body>
</html>
