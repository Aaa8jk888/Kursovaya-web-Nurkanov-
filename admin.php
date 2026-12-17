<?php
// Подключение к базе данных
$servername = "localhost";
$username = "root";
$password = "root"; // Измени при необходимости
$dbname = "registeruser";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// Удаление пользователя
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id = $delete_id");
    header("Location: admin.php");
    exit();
}

// Поиск пользователей
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM users WHERE login LIKE '%" . $conn->real_escape_string($search) . "%'";
} else {
    $sql = "SELECT * FROM users";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Админ-панель</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #fafafa;
            color: #1e293b;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body.dark-theme {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            color: white;
        }

        .bg-animation {
            position: absolute;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            display: none;
        }

        body.dark-theme .bg-animation {
            display: block;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            animation: pulse 4s ease-in-out infinite;
        }

        .bg-circle-1 {
            top: -10rem;
            right: -10rem;
            width: 20rem;
            height: 20rem;
            background: linear-gradient(135deg, rgba(52, 211, 153, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
        }

        .bg-circle-2 {
            bottom: -10rem;
            left: -10rem;
            width: 20rem;
            height: 20rem;
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.2) 0%, rgba(236, 72, 153, 0.2) 100%);
            animation-delay: 1s;
        }

        .bg-circle-3 {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 24rem;
            height: 24rem;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(20, 184, 166, 0.1) 100%);
            animation-delay: 2s;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        header {
            background: linear-gradient(to right, #34d399, #3b82f6);
            padding: 1.25rem 2rem;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        body.dark-theme header {
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        header h1 {
            color: #ffffff; /* Всегда белый текст */
            font-size: 1.875rem;
            font-weight: 700;
            margin: 0;
        }

        .container, .container-main {
            max-width: 1000px;
            margin: 2rem auto;
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: relative;
            z-index: 10;
        }

        body.dark-theme .container,
        body.dark-theme .container-main {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h2 {
            margin: 0 0 1.25rem;
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 700;
        }

        body.dark-theme h2 {
            color: white;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .top-bar form {
            display: flex;
            gap: 0.75rem;
            flex: 1;
            max-width: 400px;
        }

        .top-bar .buttons {
            display: flex;
            gap: 0.75rem;
        }

        input[type="text"] {
            padding: 0.625rem;
            font-size: 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            color: #1e293b;
            transition: all 0.3s ease;
            width: 100%;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.2);
        }

        body.dark-theme input[type="text"] {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        input[type="text"]::placeholder {
            color: #6b7280;
        }

        body.dark-theme input[type="text"]::placeholder {
            color: #94a3b8;
        }

        input[type="submit"], .btn, .calculate {
            padding: 0.625rem;
            border: none;
            border-radius: 8px;
            background: linear-gradient(to right, #34d399, #3b82f6);
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        input[type="submit"]:hover, .btn:hover, .calculate:hover {
            background: linear-gradient(to right, #10b981, #2563eb);
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        body.dark-theme th, body.dark-theme td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        th {
            background-color: #eff6ff;
            color: #1e40af;
            font-weight: 600;
        }

        body.dark-theme th {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        body.dark-theme tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .delete-btn {
            color: #dc2626;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        body.dark-theme .delete-btn {
            color: #f87171;
        }

        .container-main .buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .calculate {
            width: 100%;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 3rem;
            color: #475569;
            position: relative;
            z-index: 10;
        }

        body.dark-theme .footer {
            color: #94a3b8;
        }

        .theme-toggle {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 1000;
            background: #34d399;
            border: none;
            border-radius: 50%;
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: #10b981;
            transform: scale(1.1);
        }

        body.dark-theme .theme-toggle {
            background: #3b82f6;
        }

        body.dark-theme .theme-toggle:hover {
            background: #2563eb;
        }

        .icon {
            width: 1.25rem;
            height: 1.25rem;
            fill: none;
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
    </div>

    <header class="fade-in">
        <h1>Админ-панель</h1>
    </header>

    <div class="container fade-in">
        <div class="top-bar">
            <form method="GET" action="admin.php">
                <input type="text" name="search" placeholder="Поиск по логину" value="<?= htmlspecialchars($search) ?>">
                <input type="submit" value="Найти">
            </form>
            <div class="buttons">
                <button class="btn toggle-passwords" id="togglePasswords">Отобразить пароли</button>
                <a href="index.php" class="btn">На главную</a>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Логин</th>
                        <th>Пароль</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['login']) ?></td>
                            <td class="password-cell" data-password="<?= htmlspecialchars($row['pass']) ?>">****</td>
                            <td>
                                <a class="delete-btn" href="admin.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Удалить пользователя?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Пользователи не найдены.</p>
        <?php endif; ?>
    </div>

    <div class="container-main fade-in">
        <h2>Очистить историю графиков</h2>
        <div class="buttons">
            <button id="clear-bmi" class="calculate">Удалить историю ИМТ</button>
            <button id="clear-steps" class="calculate">Удалить историю Шагов & Калорий</button>
            <button id="clear-sleep" class="calculate">Удалить историю Сна</button>
            <button id="clear-workout" class="calculate">Удалить историю Тренировок</button>
        </div>
    </div>

    <div class="footer">
        <p>© <?= date("Y") ?> FitLife. Все права защищены.</p>
    </div>

    <button class="theme-toggle" id="themeToggle" title="Переключить тему">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
    </button>

    <script>
        function showToast(title, message, type = 'success') {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'linear-gradient(to right, #34d399, #3b82f6)' : 'linear-gradient(to right, #ef4444, #dc2626)'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 0.5rem;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                z-index: 1000;
                font-weight: 600;
                animation: slideIn 0.3s ease-out;
            `;
            
            toast.innerHTML = `
                <div style="font-weight: 700; margin-bottom: 0.25rem;">${title}</div>
                <div style="font-weight: 400; opacity: 0.9;">${message}</div>
            `;
            
            if (!document.getElementById('toast-styles')) {
                const style = document.createElement('style');
                style.id = 'toast-styles';
                style.textContent = `
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                    @keyframes slideOut {
                        from { transform: translateX(0); opacity: 1; }
                        to { transform: translateX(100%); opacity: 0; }
                    }
                `;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }

        function clearKey(key) {
            localStorage.removeItem(key);
            showToast('Успех', `Очищена история: ${key}`, 'success');
        }

        document.getElementById('clear-bmi').addEventListener('click', () => clearKey('bmiHistory'));
        document.getElementById('clear-steps').addEventListener('click', () => clearKey('stepsHistory'));
        document.getElementById('clear-sleep').addEventListener('click', () => clearKey('sleepHistory'));
        document.getElementById('clear-workout').addEventListener('click', () => clearKey('workoutHistory'));

        function toggleTheme() {
            document.body.classList.toggle('dark-theme');
            const themeToggle = document.getElementById('themeToggle');
            if (document.body.classList.contains('dark-theme')) {
                themeToggle.innerHTML = `
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1" x2="12" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1" y1="12" x2="3" y2="12"/>
                        <line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                `;
            } else {
                themeToggle.innerHTML = `
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                `;
            }
        }

        document.getElementById('themeToggle').addEventListener('click', toggleTheme);

        let passwordsVisible = false;
        document.getElementById('togglePasswords').addEventListener('click', () => {
            passwordsVisible = !passwordsVisible;
            const passwordCells = document.querySelectorAll('.password-cell');
            passwordCells.forEach(cell => {
                cell.textContent = passwordsVisible ? cell.dataset.password : '****';
            });
            document.getElementById('togglePasswords').textContent = passwordsVisible ? 'Скрыть пароли' : 'Отобразить пароли';
        });

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelectorAll('.fade-in').forEach(el => el.classList.add('fade-in'));
            }, 100);
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>