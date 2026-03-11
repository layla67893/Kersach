<?php
session_start();

/* ---------- ПОДКЛЮЧЕНИЕ К БД ---------- */
$conn = new mysqli("localhost", "maks", "maks", "praktik");
if ($conn->connect_error) {
    die("Ошибка подключения к БД");
}

/* ---------- ЛОГИН ---------- */
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["auth_login"] ?? "");
    $password = trim($_POST["auth_password"] ?? "");

    if ($login !== "" && $password !== "") {

        $sql = "SELECT id, password FROM users WHERE email = ? OR phone = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                header("Location: data.php");
                exit;
            } else {
                $error = "Неверный email/телефон или пароль";
            }

        } else {
            $error = "Неверный email/телефон или пароль";
        }
    } else {
        $error = "Заполните все поля";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход</title>
<style>
body {
    margin: 0;
    height: 100vh;
    background: #0f172a;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
    color: #fff;
}
.form-box {
    background: #020617;
    padding: 30px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0 0 30px rgba(0,0,0,0.6);
}
.form-box h2 {
    text-align: center;
    margin-bottom: 20px;
}
.form-box input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: none;
    background: #020617;
    color: #fff;
    border: 1px solid #334155;
}
.form-box input:focus {
    outline: none;
    border-color: #38bdf8;
}
.form-box button {
    width: 100%;
    padding: 12px;
    background: #38bdf8;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
}
.form-box button:hover {
    background: #0ea5e9;
}
.error {
    text-align: center;
    color: #f87171;
    margin-top: 10px;
}
.link {
    text-align: center;
    margin-top: 15px;
}
.link a {
    color: #38bdf8;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="form-box">
    <h2>Вход</h2>

    <form method="post" autocomplete="off">
        <input type="text"
               name="auth_login"
               placeholder="Email или телефон"
               autocomplete="off"
               required>

        <input type="password"
               name="auth_password"
               placeholder="Пароль"
               autocomplete="new-password"
               required>

        <button type="submit">Войти</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="link">
        <a href="register.php">Нет аккаунта? Регистрация</a>
    </div>
</div>

</body>
</html>
