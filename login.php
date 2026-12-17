<?php
session_start(); // обязательно первым
require_once('db.php');

// Получаем данные из формы
$login = $_POST['login'];
$pass = $_POST['pass'];

// Подготовленный запрос
$stmt = $conn->prepare("SELECT * FROM users WHERE login = ? AND pass = ?");
$stmt->bind_param("ss", $login, $pass);
$stmt->execute();
$result = $stmt->get_result();

// Проверяем результат
if ($result->num_rows > 0) {
    // Успешный вход — сохраняем логин в сессию
    $_SESSION['login'] = $login;

    // Перенаправляем на main.php
    header("Location: main.php");
    exit();
} else {
    echo "<script>
            alert('Неверный логин или пароль');
            window.history.back();
          </script>";
    exit();
}

$stmt->close();
$conn->close();
?>
