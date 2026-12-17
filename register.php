<?php
require_once ('db.php');

$login = $_POST['login'];
$pass = $_POST['pass'];
$repeatpass = $_POST['repeatpass'];

if ($pass != $repeatpass) {
    echo "<script>
            alert('Пароли не совпадают');
            window.history.back();
          </script>";
} else {
    // Проверяем, существует ли пользователь с таким логином
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE login = ?");
    $checkStmt->bind_param("s", $login);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // Пользователь с таким логином уже есть
        echo "<script>
                alert('Логин уже занят. Попробуйте другой.');
                window.history.back();
              </script>";
    } else {
        // Регистрируем нового пользователя
        $insertStmt = $conn->prepare("INSERT INTO users (login, pass) VALUES (?, ?)");
        $insertStmt->bind_param("ss", $login, $pass);

        if ($insertStmt->execute()) {
            echo "<script>
                    alert('Регистрация прошла успешно');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Ошибка регистрации: " . addslashes($conn->error) . "');
                    window.history.back();
                  </script>";
        }

        $insertStmt->close();
    }

    $checkStmt->close();
}

$conn->close();
?>
