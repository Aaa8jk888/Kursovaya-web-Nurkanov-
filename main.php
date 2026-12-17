<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit();
}
$login = htmlspecialchars($_SESSION['login']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Главная</title>
    <meta name="description" content="FitLife - Ваш путь к идеальной форме продолжается здесь">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            min-height: 100vh;
            color: #1f2937;
            overflow-x: hidden;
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
            animation: fadeIn 0.6s ease-out forwards;
        }

        .header {
            position: relative;
            z-index: 10;
            padding: 1.5rem;
            background: #f9fafb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        body.dark-theme .header {
            background: none;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo {
            width: 2.5rem;
            height: 2.5rem;
            background: linear-gradient(135deg, #34d399 0%, #3b82f6 100%);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #34d399, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-container {
            display: flex;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
        }

        .nav-links a {
            width: 100%;
            background: linear-gradient(to right, #34d399, #3b82f6);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 1rem;
            text-decoration: none;
        }

        .nav-links a:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(52, 211, 153, 0.3);
        }

        .container {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            min-height: calc(100vh - 200px);
        }

        .main-content-wrapper {
            text-align: center;
            margin-bottom: 3rem;
        }

        .slogan {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: #1f2937;
        }

        body.dark-theme .slogan {
            color: white;
        }

        @media (min-width: 1024px) {
            .slogan {
                font-size: 3.75rem;
            }
        }

        .spanred {
            background: linear-gradient(to right, #34d399, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .description {
            font-size: 1.25rem;
            color: #4b5563;
            line-height: 1.6;
            max-width: 32rem;
            margin: 0 auto 2rem;
        }

        body.dark-theme .description {
            color: #cbd5e1;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        @media (min-width: 768px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .dashboard-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        body.dark-theme .dashboard-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: #cbd5e1;
        }

        .dashboard-card .icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #34d399;
        }

        body.dark-theme .dashboard-card .icon {
            color: #34d399;
        }

        .dashboard-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .dashboard-card p {
            font-size: 0.875rem;
            color: #4b5563;
        }

        body.dark-theme .dashboard-card p {
            color: #94a3b8;
        }

        .container-main {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .navigation {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .nav-arrow {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        body.dark-theme .nav-arrow {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .nav-arrow:hover {
            background: #e5e7eb;
            transform: scale(1.05);
        }

        body.dark-theme .nav-arrow:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(52, 211, 153, 0.3);
        }

        #page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
        }

        body.dark-theme #page-title {
            color: white;
        }

        .page {
            display: none;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        body.dark-theme .page {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .page.active {
            display: block;
            animation: fadeIn 0.6s ease-out;
        }

        .page label {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 0.5rem;
            display: block;
        }

        body.dark-theme .page label {
            color: #cbd5e1;
        }

        .page input,
        .page select {
            width: 100%;
            padding: 0.75rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            color: #1f2937;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        body.dark-theme .page input,
        body.dark-theme .page select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        body.dark-theme #page-workout select#body-type {
            background: rgba(0, 0, 0, 0.3);
            color: white;
        }

        body.dark-theme #page-workout select#body-type option {
            background: rgba(0, 0, 0, 0.7);
            color: white;
        }

        .page input:focus,
        .page select:focus {
            outline: none;
            border-color: #34d399;
            box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.1);
        }

        .page input[type="radio"] {
            width: auto;
            margin-right: 0.5rem;
        }

        .quality-group,
        .intensity-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .calculate,
        .export {
            width: 100%;
            background: linear-gradient(to right, #34d399, #3b82f6);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .calculate:hover,
        .export:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(52, 211, 153, 0.3);
        }

        .result {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 1rem;
            display: none;
            padding: 1rem;
            border-radius: 0.5rem;
            background: rgba(52, 211, 153, 0.1);
        }

        body.dark-theme .result {
            color: #cbd5e1;
            background: rgba(52, 211, 153, 0.2);
        }

        .result.visible {
            display: block;
        }

        .result.blue { background: rgba(59, 130, 246, 0.1); }
        body.dark-theme .result.blue { background: rgba(59, 130, 246, 0.2); }
        .result.green { background: rgba(34, 197, 94, 0.1); }
        body.dark-theme .result.green { background: rgba(34, 197, 94, 0.2); }
        .result.orange { background: rgba(245, 158, 11, 0.1); }
        body.dark-theme .result.orange { background: rgba(245, 158, 11, 0.2); }
        .result.red { background: rgba(239, 68, 68, 0.1); }
        body.dark-theme .result.red { background: rgba(239, 68, 68, 0.2); }

        .result.blue { color: #3b82f6; }
        .result.green { color: #34d399; }
        .result.orange { color: #f59e0b; }
        .result.red { color: #ef4444; }

        body.dark-theme .result.blue { color: #93c5fd; }
        body.dark-theme .result.green { color: #6ee7b7; }
        body.dark-theme .result.orange { color: #fcd34d; }
        body.dark-theme .result.red { color: #f87171; }

        #body-image {
            max-width: 100%;
            height: auto;
            margin-bottom: 1rem;
            border-radius: 0.5rem;
        }

        canvas {
            max-width: 100%;
            margin-top: 2rem;
        }

        .site-footer {
            position: relative;
            z-index: 10;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            margin-top: 5rem;
        }

        body.dark-theme .site-footer {
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .footer-section h3 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        body.dark-theme .footer-section h3 {
            color: white;
        }

        .footer-section p {
            color: #4b5563;
            font-size: 0.875rem;
            line-height: 1.6;
        }

        body.dark-theme .footer-section p {
            color: #cbd5e1;
        }

        .footer-bottom {
            border-top: 1px solid #e5e7eb;
            padding-top: 2rem;
            text-align: center;
        }

        body.dark-theme .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            color: #4b5563;
            font-size: 0.875rem;
        }

        body.dark-theme .footer-bottom p {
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
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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
            fill: currentColor;
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
    </div>

    <header class="header">
        <div class="logo-container">
            <div class="logo">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                </svg>
            </div>
            <h1 class="logo-text" onclick="window.location.href='core.html'" >FitLife</h1>
        </div>
        <nav class="nav-container">
            <ul class="nav-links">
                <li><a href="chat.html">AI</a></li>
                <li><a href="info.html">Инфо</a></li>
                <li><a href="index.php">Выйти</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="main-content-wrapper fade-in">
            <div class="text-container">
                <h2 id="main" class="slogan">
                    Добро пожаловать в FitLife, <span class="spanred"><?php echo $login; ?></span>!
                </h2>
                <p class="description">
                    Ваш путь к идеальной форме начинается здесь. Присоединяйтесь к нашему сообществу и откройте для себя мир фитнеса, здоровья и безграничных возможностей.
                </p>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="icon">📈</div>
                <h3>Отслеживание активности</h3>
                <p>Мониторинг ваших тренировок и прогресса</p>
            </div>
            <div class="dashboard-card">
                <div class="icon">🎯</div>
                <h3>Персональные цели</h3>
                <p>Устанавливайте и достигайте целей</p>
            </div>
            <div class="dashboard-card">
                <div class="icon">⚡</div>
                <h3>Быстрые результаты</h3>
                <p>Видимый прогресс уже через неделю</p>
            </div>
            <div class="dashboard-card">
                <div class="icon">👥</div>
                <h3>Соревновательность</h3>
                <p>Превосходите других в результатах</p>
            </div>
        </div>
    </div>

    <div class="container-main">
        <div class="navigation">
            <button id="prev" class="nav-arrow">←</button>
            <h2 id="page-title">ИМТ</h2>
            <button id="next" class="nav-arrow">→</button>
        </div>

        <section class="page active" id="page-bmi">
            <label for="gender">Пол:</label>
            <select id="gender">
                <option value="male">♂️ Мужчина</option>
                <option value="female">♀️ Женщина</option>
            </select>

            <label for="weight">Вес, кг:</label>
            <input type="number" id="weight" placeholder="Введите ваш вес">

            <label for="height">Рост, см:</label>
            <input type="number" id="height" placeholder="Введите ваш рост">

            <button id="calculate-bmi" class="calculate">✅ Рассчитать ИМТ</button>
            <button id="export-bmi" class="export">📤 Экспорт ИМТ</button>

            <div id="result-bmi" class="result"></div>
            <div id="advice-bmi" class="result"></div>
            <div id="ideal-bmi" class="result"></div>
            <div id="target-bmi" class="result"></div>

            <canvas id="bmiChart"></canvas>
        </section>

        <section class="page" id="page-steps">
            <label for="steps-weight">Вес, кг:</label>
            <input type="number" id="steps-weight" placeholder="Ваш вес">

            <label for="steps-count">Шаги за день:</label>
            <input type="number" id="steps-count" placeholder="Количество шагов">

            <label for="calories-intake">Потребленные калории:</label>
            <input type="number" id="calories-intake" placeholder="Калории">

            <button id="calculate-steps" class="calculate">📊 Рассчитать</button>
            <button id="export-steps" class="export">📤 Экспорт</button>

            <div id="result-steps" class="result"></div>
            <div id="advice-steps" class="result"></div>

            <canvas id="stepsChart"></canvas>
        </section>

        <section class="page" id="page-sleep">
            <label for="sleep-bed">Время засыпания:</label>
            <input type="time" id="sleep-bed">

            <label for="sleep-wake">Время пробуждения:</label>
            <input type="time" id="sleep-wake">

            <div class="quality-group">
                <label><input type="radio" name="sleep-quality" value="Отлично"> Отлично</label>
                <label><input type="radio" name="sleep-quality" value="Хорошо"> Хорошо</label>
                <label><input type="radio" name="sleep-quality" value="Плохо"> Плохо</label>
            </div>

            <button id="calculate-sleep" class="calculate">😴 Рассчитать сон</button>
            <button id="export-sleep" class="export">📤 Экспорт</button>

            <div id="result-sleep" class="result"></div>
            <div id="advice-sleep" class="result"></div>

            <canvas id="sleepChart"></canvas>
        </section>

        <section class="page" id="page-workout">
            <img id="body-image" src="img/telo1.png" alt="Телосложение">
            <label for="body-type">Телосложение:</label>
            <select id="body-type">
                <option value="ectomorph">Эктоморф</option>
                <option value="mesomorph">Мезоморф</option>
                <option value="endomorph">Эндоморф</option>
            </select>

            <div class="intensity-group">
                <label><input type="radio" name="intensity" value="low"> Лёгкая</label>
                <label><input type="radio" name="intensity" value="medium"> Средняя</label>
                <label><input type="radio" name="intensity" value="high"> Интенсивная</label>
            </div>

            <button id="calculate-workout" class="calculate">🏋️‍♂️ Рассчитать тренировку</button>
            <button id="export-workout" class="export">📤 Экспорт</button>

            <div id="result-workout" class="result"></div>
            <div id="advice-workout" class="result"></div>

            <canvas id="workoutChart"></canvas>
        </section>
    </div>

    <button class="theme-toggle" id="themeToggle" title="Переключить тему">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
    </button>

    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>О нас</h3>
                    <p>FitLife — это ваша персональная платформа для отслеживания здоровья, физической активности и сна. Мы стремимся сделать заботу о себе простой и вдохновляющей.</p>
                </div>
                <div class="footer-section">
                    <h3>Рекомендации по улучшению здоровья</h3>
                    <p>Старайтесь спать не менее 7–8 часов в сутки, делайте 10 000 шагов ежедневно и следите за сбалансированным питанием. Регулярные тренировки помогут достичь наилучших результатов.</p>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p>По вопросам и предложениям: fitlife.support@gmail.com<br>Мы всегда рады обратной связи!</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 FitLife. Все права защищены. | Разработано Nurkanov A.R.</p>
            </div>
        </div>
    </footer>

    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme');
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
        });

        // Original main.js functionality
        document.addEventListener('DOMContentLoaded', () => {
            const pages = Array.from(document.querySelectorAll('.page'));
            const titles = ['🏅 ИМТ', '🚶‍♂️ Шаги & Калории', '💤 Сон', '💪 Тренировка'];
            let idx = 0;

            function showPage(i) {
                pages[idx].classList.remove('active');
                idx = (i + pages.length) % pages.length;
                pages[idx].classList.add('active');
                document.getElementById('page-title').textContent = titles[idx];
                if (idx === 0) renderBMIChart();
                if (idx === 1) renderStepsChart();
                if (idx === 2) renderSleepChart();
                if (idx === 3) renderWorkoutChart();
            }

            document.getElementById('prev').addEventListener('click', () => showPage(idx - 1));
            document.getElementById('next').addEventListener('click', () => showPage(idx + 1));

            function saveHistory(key, entry) {
                const hist = JSON.parse(localStorage.getItem(key) || '[]');
                hist.push(entry);
                localStorage.setItem(key, JSON.stringify(hist));
            }

            function loadHistory(key) {
                return JSON.parse(localStorage.getItem(key) || '[]');
            }

            function exportText(filename, text) {
                const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }

            function getChartName() {
                return "<?php echo $login; ?>"; // Используем PHP для динамического имени
            }

            let lastBMI = '';
            const bmiCtx = document.getElementById('bmiChart').getContext('2d');
            let bmiChart;

            document.getElementById('calculate-bmi').addEventListener('click', () => {
                const wVal = parseFloat(document.getElementById('weight').value);
                const hVal = parseFloat(document.getElementById('height').value);
                const gender = document.getElementById('gender').value;
                if (!wVal || !hVal) return alert('Пожалуйста, введите вес и рост 🙏!');

                const chartName = getChartName();
                const m = hVal / 100;
                const bmi = wVal / (m * m);
                const bmiFixed = bmi.toFixed(1);

                lastBMI = `📊 ИМТ [${chartName}]: ${bmiFixed}`;

                let category, color, advice;
                if (bmi <= 16) {
                    category = "Выраженный дефицит";
                    color = "blue";
                    advice = "😟 Ваш ИМТ указывает на выраженный дефицит веса. Это серьёзный сигнал: увеличьте калорийность питания, включите больше белков и полезных жиров, и обязательно проконсультируйтесь с врачом 🩺.";
                } else if (bmi <= 18.5) {
                    category = "Недостаточная масса";
                    color = "orange";
                    advice = "😊 Вы чуть ниже нормы. Рекомендую добавить в рацион белковые продукты, орехи и цельнозерновые изделия 🍞. Регулярные приёмы пищи помогут стабилизировать вес.";
                } else if (bmi <= 25) {
                    category = "Норма";
                    color = "green";
                    advice = "🎉 Отличный результат! Ваш вес в норме. Продолжайте сбалансированное питание, не забывайте про физическую активность и наслаждайтесь жизнью! 💚";
                } else if (bmi <= 30) {
                    category = "Избыточная масса";
                    color = "orange";
                    advice = "🤔 Ваш вес немного выше нормы. Добавьте регулярные физические нагрузки, скорректируйте рацион, отдавая предпочтение овощам и нежирным продуктам 🥦.";
                } else {
                    category = "Ожирение";
                    color = "red";
                    advice = "🚨 Ваш ИМТ указывает на ожирение. Это серьёзный сигнал, который требует внимания специалиста. Пересмотрите рацион, постарайтесь добавить умеренную активность и проконсультируйтесь с врачом 🏃‍♂️.";
                }

                const broca = gender === 'male' ? hVal - 100 : hVal - 110;
                const devine = gender === 'male'
                    ? 50 + 2.3 * ((hVal / 2.54) - 60)
                    : 45.5 + 2.3 * ((hVal / 2.54) - 60);
                const lorentz = gender === 'male'
                    ? hVal - 100 - (hVal - 150) / 4
                    : hVal - 100 - (hVal - 150) / 2;
                const avgIdeal = ((broca + devine + lorentz) / 3).toFixed(1);

                const diff = (wVal - avgIdeal).toFixed(1);
                let personalEval;
                if (Math.abs(diff) < 0.5) {
                    personalEval = "💫 Ваш вес почти идеально сбалансирован!";
                } else if (diff > 0) {
                    personalEval = `⚖️ Рекомендуется сбросить ${diff} кг. Маленькие шаги ведут к большим переменам!`;
                } else {
                    personalEval = `⚖️ Рекомендуется набрать ${Math.abs(diff)} кг. Постепенность — залог успеха!`;
                }

                document.getElementById('result-bmi').textContent = `${lastBMI} — ${category}`;
                document.getElementById('result-bmi').className = `result visible ${color}`;
                document.getElementById('advice-bmi').textContent = advice;
                document.getElementById('advice-bmi').className = `result visible ${color}`;
                document.getElementById('ideal-bmi').innerHTML = `📝 Идеальный вес:<br>
                    • Брока: ${broca.toFixed(1)} кг<br>
                    • Девин: ${devine.toFixed(1)} кг<br>
                    • Лоренц: ${lorentz.toFixed(1)} кг<br>
                    — Средний: ${avgIdeal} кг`;
                document.getElementById('ideal-bmi').className = 'result visible blue';
                document.getElementById('target-bmi').textContent = personalEval;
                document.getElementById('target-bmi').className = `result visible ${color}`;

                saveHistory('bmiHistory', { date: new Date().toLocaleDateString('ru-RU'), value: +bmiFixed, name: chartName });
                renderBMIChart();
            });

            document.getElementById('export-bmi').addEventListener('click', () => {
                if (!lastBMI) return alert('Сначала рассчитайте ИМТ 🙏!');
                const text = [
                    lastBMI,
                    `Рекомендации: ${document.getElementById('advice-bmi').textContent}`,
                    `Идеальный вес: ${document.getElementById('ideal-bmi').textContent}`,
                    `Персонально: ${document.getElementById('target-bmi').textContent}`
                ].join('\n\n');
                exportText('FitLife_BMI.txt', text);
            });

            function renderBMIChart() {
                const hist = loadHistory('bmiHistory');
                if (bmiChart) bmiChart.destroy();
                bmiChart = new Chart(bmiCtx, {
                    type: 'line',
                    data: {
                        labels: hist.map(e => e.date),
                        datasets: [{
                            label: 'ИМТ',
                            data: hist.map(e => e.value),
                            fill: false,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                ticks: {
                                    stepSize: 0.5
                                }
                            }
                        },
                        plugins: {
                            title: { display: true, text: `📈 ИМТ` },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const idx = context.dataIndex;
                                        const record = hist[idx];
                                        return `ИМТ [${record.name}]: ${context.formattedValue}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            let lastSteps = '';
            const stepsCtx = document.getElementById('stepsChart').getContext('2d');
            let stepsChart;

            document.getElementById('calculate-steps').addEventListener('click', () => {
                const weight = +document.getElementById('steps-weight').value;
                const steps = +document.getElementById('steps-count').value;
                const intake = +document.getElementById('calories-intake').value;
                if (!weight || !steps || !intake) return alert('Пожалуйста, заполните все поля 🙏!');

                const chartName = getChartName();
                const burned = +(weight * 0.0005 * steps).toFixed(1);
                const balance = +(intake - burned).toFixed(1);

                lastSteps = `🚶‍♂️ Шаги & Калории [${chartName}]:\n💪 Сожжено: ${burned} ккал\n🌟 Баланс: ${balance} ккал`;

                document.getElementById('result-steps').textContent = lastSteps;
                document.getElementById('result-steps').className = 'result visible blue';

                let advice = "";
                if (balance > 0) {
                    advice = "⚠️ Вы набрали небольшое количество лишних калорий. Отличный повод для активного отдыха — попробуйте вечернюю прогулку или легкую растяжку, чтобы зарядиться энергией и улучшить кровообращение! 🚴‍♀️";
                } else if (balance < 0) {
                    advice = "🍏 Замечен дефицит калорий. Это может быть сигналом к тому, что пора позаботиться о себе — небольшой питательный перекус или полноценный прием пищи помогут сохранить силы и настроение. 🥗";
                } else {
                    advice = "🌟 Ваш баланс калорий идеален! Это отличный результат — продолжайте в том же духе, наслаждайтесь каждым днем и собой! 👏";
                }

                document.getElementById('advice-steps').textContent = advice;
                document.getElementById('advice-steps').className = 'result visible green';

                saveHistory('stepsHistory', {
                    date: new Date().toLocaleDateString('ru-RU'),
                    burned,
                    intake,
                    name: chartName
                });

                renderStepsChart();
            });

            document.getElementById('export-steps').addEventListener('click', () => {
                if (!lastSteps) return alert('Сначала рассчитайте шаги и калории 🙏!');
                const text = [
                    lastSteps,
                    `Рекомендации: ${document.getElementById('advice-steps').textContent}`
                ].join('\n\n');
                exportText('FitLife_Steps.txt', text);
            });

            function renderStepsChart() {
                const hist = loadHistory('stepsHistory');
                if (stepsChart) stepsChart.destroy();
                stepsChart = new Chart(stepsCtx, {
                    type: 'bar',
                    data: {
                        labels: hist.map(e => e.date),
                        datasets: [
                            { label: 'Сожжено', data: hist.map(e => e.burned) },
                            { label: 'Потреблено', data: hist.map(e => e.intake) }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: { display: true, text: `Шаги & Калории` },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const idx = context.dataIndex;
                                        const record = hist[idx];
                                        if (context.dataset.label === 'Сожжено') {
                                            return `🔥 Сожжено [${record.name}]: ${context.formattedValue} ккал`;
                                        } else if (context.dataset.label === 'Потреблено') {
                                            return `🍽️ Потреблено [${record.name}]: ${context.formattedValue} ккал`;
                                        } else {
                                            return context.dataset.label;
                                        }
                                    }
                                }
                            }
                        }
                    }
                });
            }

            let lastSleep = '';
            const sleepCtx = document.getElementById('sleepChart').getContext('2d');
            let sleepChart;

            document.getElementById('calculate-sleep').addEventListener('click', () => {
                const bed = document.getElementById('sleep-bed').value;
                const wake = document.getElementById('sleep-wake').value;
                const qual = document.querySelector('input[name="sleep-quality"]:checked');
                if (!bed || !wake || !qual) return alert('Пожалуйста, заполните все поля 🙏!');

                const chartName = getChartName();
                let t1 = new Date(`1970-01-01T${bed}`);
                let t2 = new Date(`1970-01-01T${wake}`);
                if (t2 <= t1) t2.setDate(t2.getDate() + 1);
                const diffMs = t2 - t1;
                const hrs = Math.floor(diffMs / 3600000);
                const mins = Math.floor((diffMs % 3600000) / 60000);
                const total = +(hrs + mins / 60).toFixed(2);

                lastSleep = `🌙 Сон [${chartName}]:\nВы спали ${hrs} ч ${mins} мин.\nКачество сна: ${qual.value} 💫`;
                document.getElementById('result-sleep').textContent = lastSleep;
                document.getElementById('result-sleep').className = 'result visible green';

                let advice = "";
                if (total < 7) {
                    advice = "😴 Недостаточно сна! Постарайтесь ложиться пораньше и создать расслабляющий вечерний ритуал, чтобы обеспечить себе 7–9 часов полноценного отдыха.";
                } else if (total <= 9) {
                    advice = "😊 Отличный сон! Ваш режим сна оптимален. Продолжайте так, и энергия будет сопровождать вас в течение всего дня!";
                } else {
                    advice = "😵‍💫 Вы спите слишком много. Возможно, вашему организму не хватает активности. Попробуйте установить регулярное время подъема и добавить лёгкие физические упражнения.";
                }

                document.getElementById('advice-sleep').textContent = advice;
                document.getElementById('advice-sleep').className = 'result visible blue';

                saveHistory('sleepHistory', { date: new Date().toLocaleDateString('ru-RU'), hours: total, name: chartName });
                renderSleepChart();
            });

            document.getElementById('export-sleep').addEventListener('click', () => {
                if (!lastSleep) return alert('Сначала рассчитайте сон 🙏!');
                const text = [
                    lastSleep,
                    `Рекомендации: ${document.getElementById('advice-sleep').textContent}`
                ].join('\n\n');
                exportText('FitLife_Sleep.txt', text);
            });

            function renderSleepChart() {
                const hist = loadHistory('sleepHistory');
                if (sleepChart) sleepChart.destroy();
                sleepChart = new Chart(sleepCtx, {
                    type: 'line',
                    data: {
                        labels: hist.map(e => e.date),
                        datasets: [{ label: 'Часы сна', data: hist.map(e => e.hours), fill: false, tension: 0.3 }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                ticks: {
                                    stepSize: 0.5
                                }
                            }
                        },
                        plugins: {
                            title: { display: true, text: `💤 Сон` },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const idx = context.dataIndex;
                                        const record = hist[idx];
                                        return `💤 Сон [${record.name}]: ${context.formattedValue} ч`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            let lastWorkout = '';
            const workCtx = document.getElementById('workoutChart').getContext('2d');
            let workChart;

            document.getElementById('calculate-workout').addEventListener('click', () => {
                const body = document.getElementById('body-type').value;
                const intv = document.querySelector('input[name="intensity"]:checked');
                if (!body || !intv) return alert('Пожалуйста, заполните форму 🙏!');

                const bodyMapping = {
                    ectomorph: 'Эктоморф',
                    mesomorph: 'Мезоморф',
                    endomorph: 'Эндоморф'
                };

                const intensityMapping = {
                    low: 'Низкая',
                    medium: 'Средняя',
                    high: 'Высокая'
                };

                const bodyRu = bodyMapping[body] || body;
                const intensityRu = intensityMapping[intv.value] || intv.value;

                const chartName = getChartName();
                const { plan, personalTip, extraAdvice } = getWorkoutPlan(body, intv.value);

                lastWorkout = `🏋️‍♂️ Тренировка [${chartName}]:\nРекомендация: ${plan}`;
                document.getElementById('result-workout').textContent = lastWorkout;
                document.getElementById('result-workout').className = 'result visible orange';

                const adv = `🔹 Тип тела: ${bodyRu}\n🔹 Интенсивность: ${intensityRu}\n${personalTip}\n${extraAdvice}`;
                document.getElementById('advice-workout').textContent = adv;
                document.getElementById('advice-workout').className = 'result visible green';

                saveHistory('workoutHistory', { date: new Date().toLocaleDateString('ru-RU'), intensity: intv.value, name: chartName });
                renderWorkoutChart();
            });

            document.getElementById('export-workout').addEventListener('click', () => {
                if (!lastWorkout) return alert('Сначала рассчитайте тренировку 🙏!');
                const textContent = [
                    lastWorkout,
                    `Детали:\n${document.getElementById('advice-workout').textContent}`
                ].join('\n\n');
                exportText('FitLife_Workout.txt', textContent);
            });

            function getWorkoutPlan(body, intensity) {
                const plans = {
                    ectomorph: { low: "Кардио 20 мин", medium: "Силовая 3×8", high: "Круговой тренинг 15 мин" },
                    mesomorph: { low: "Йога 30 мин", medium: "Тренажёры + кардио", high: "HIIT 25 мин" },
                    endomorph: { low: "Ходьба 40 мин", medium: "Бег + базовые упражнения", high: "Кроссфит 20 мин" }
                };

                const tips = {
                    ectomorph: "💡 Добавьте в рацион больше калорий и белка для набора мышечной массы.",
                    mesomorph: "🔥 Ваше тело отлично реагирует на тренировки, комбинируйте кардио и силу!",
                    endomorph: "💪 Регулярная активность и правильное питание помогут улучшить форму."
                };

                const extraAdvice = {
                    low: "👌 Лёгкая тренировка поможет подготовить мышцы.",
                    medium: "⚡ Баланс нагрузки и восстановления - залог успеха!",
                    high: "🚀 Интенсивная тренировка требует хорошего отдыха."
                };

                return {
                    plan: plans[body][intensity],
                    personalTip: tips[body],
                    extraAdvice: extraAdvice[intensity]
                };
            }

            function renderWorkoutChart() {
                const hist = loadHistory('workoutHistory');
                if (workChart) workChart.destroy();
                workChart = new Chart(workCtx, {
                    type: 'bar',
                    data: {
                        labels: hist.map(e => e.date),
                        datasets: [{
                            label: 'Сессии',
                            data: hist.map((_, i) => i + 1),
                            backgroundColor: "#36a2eb"
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: { display: true, text: `🏋️‍♂️ Тренировка` },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const idx = context.dataIndex;
                                        const record = hist[idx];
                                        return `Тренировка [${record.name}]: Сессия ${idx + 1}, интенсивность: ${record.intensity}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            showPage(0);
        });
    </script>
</body>
</html>