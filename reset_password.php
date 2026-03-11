<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $newPass = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $newPass, $email);
    $stmt->execute();

    echo "Пароль обновлён";
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Новый пароль" required><br><br>
    <button>Сбросить пароль</button>
</form>
