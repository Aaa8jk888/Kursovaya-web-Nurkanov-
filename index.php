<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Добро пожаловать</title>
    <meta name="description" content="FitLife - Ваш путь к идеальной форме начинается здесь">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff; /* Белая тема по умолчанию */
            min-height: 100vh;
            color: #1f2937; /* Тёмный текст для светлой темы */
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
            background: #f9fafb; /* Светлый фон для шапки */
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

        .container {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            min-height: calc(100vh - 200px);
        }

        .main-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            align-items: center;
            min-height: calc(100vh - 200px);
        }

        @media (min-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .content-section {
            space-y: 2rem;
        }

        .main-title {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: #1f2937; /* Тёмный текст для светлой темы */
        }

        body.dark-theme .main-title {
            color: white;
        }

        @media (min-width: 1024px) {
            .main-title {
                font-size: 3.75rem;
            }
        }

        .gradient-text {
            background: linear-gradient(to right, #34d399, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            opacity: 1; /* Начальная непрозрачность */
        }

        .subtitle {
            font-size: 1.25rem;
            color: #4b5563; /* Серый текст для светлой темы */
            line-height: 1.6;
            max-width: 32rem;
            margin-bottom: 2rem;
        }

        body.dark-theme .subtitle {
            color: #cbd5e1;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 640px) {
            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .feature-card {
            padding: 1rem;
            border-radius: 0.75rem;
            background: #f9fafb; /* Светлый фон карточек */
            border: 1px solid #e5e7eb; /* Светлая граница */
            transition: all 0.3s ease;
        }

        body.dark-theme .feature-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .feature-card:hover {
            background: #e5e7eb; /* Лёгкое затемнение при наведении */
            transform: translateY(-2px);
        }

        body.dark-theme .feature-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(52, 211, 153, 0.3);
        }

        .feature-icon {
            color: #34d399;
            margin-bottom: 0.75rem;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #1f2937;
        }

        body.dark-theme .feature-title {
            color: white;
        }

        .feature-description {
            font-size: 0.875rem;
            color: #4b5563;
        }

        body.dark-theme .feature-description {
            color: #94a3b8;
        }

        .stats {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1f2937;
        }

        body.dark-theme .stat-number {
            color: white;
        }

        .stat-label {
            color: #4b5563;
            font-size: 0.875rem;
        }

        body.dark-theme .stat-label {
            color: #94a3b8;
        }

        .form-section {
            display: flex;
            justify-content: center;
        }

        @media (min-width: 1024px) {
            .form-section {
                justify-content: flex-end;
            }
        }

        .form-card {
            width: 100%;
            max-width: 28rem;
            background: #ffffff; /* Белый фон карточки */
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body.dark-theme .form-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        body.dark-theme .form-title {
            color: white;
        }

        .form-subtitle {
            color: #4b5563;
        }

        body.dark-theme .form-subtitle {
            color: #cbd5e1;
        }

        .form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            width: 1.25rem;
            height: 1.25rem;
        }

        body.dark-theme .input-icon {
            color: #94a3b8;
        }

        .input {
            width: 100%;
            padding: 0.75rem 0.75rem 0.75rem 3rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            color: #1f2937;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        body.dark-theme .input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .input:focus {
            outline: none;
            border-color: #34d399;
            box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.1);
        }

        .input::placeholder {
            color: #6b7280;
        }

        body.dark-theme .input::placeholder {
            color: #94a3b8;
        }

        .password-toggle {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 0.25rem;
            transition: color 0.3s ease;
        }

        body.dark-theme .password-toggle {
            color: #94a3b8;
        }

        .password-toggle:hover {
            color: #1f2937;
        }

        body.dark-theme .password-toggle:hover {
            color: white;
        }

        .submit-btn {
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
        }

        .submit-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(52, 211, 153, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .form-footer {
            margin-top: 2rem;
            text-align: center;
        }

        .toggle-mode {
            background: none;
            border: none;
            color: #4b5563;
            cursor: pointer;
            transition: color 0.3s ease;
            margin-bottom: 1rem;
        }

        body.dark-theme .toggle-mode {
            color: #cbd5e1;
        }

        .toggle-mode:hover {
            color: #1f2937;
        }

        body.dark-theme .toggle-mode:hover {
            color: white;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .footer-link {
            color: #34d399;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: #10b981;
        }

        .secondary-link {
            color: #6b7280;
        }

        body.dark-theme .secondary-link {
            color: #94a3b8;
        }

        .secondary-link:hover {
            color: #1f2937;
        }

        body.dark-theme .secondary-link:hover {
            color: #cbd5e1;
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

        .hidden {
            display: none;
        }

        .icon {
            width: 1.25rem;
            height: 1.25rem;
            fill: currentColor;
        }

        .icon-lg {
            width: 1.5rem;
            height: 1.5rem;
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
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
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
            <h1 class="logo-text">FitLife</h1>
        </div>
    </header>

    <div class="container">
        <div class="main-grid">
            <div class="content-section">
                <div>
                    <h2 class="main-title">
                        Ваш путь к
                        <span class="gradient-text">идеальной форме</span>
                    </h2>
                    <p class="subtitle">
                        Присоединяйтесь к тысячам людей, которые уже изменили свою жизнь с FitLife. 
                        Отслеживайте прогресс, достигайте целей и вдохновляйтесь каждый день.
                    </p>
                </div>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        </div>
                        <h3 class="feature-title">Отслеживание активности</h3>
                        <p class="feature-description">Мониторинг ваших тренировок и прогресса</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <circle cx="12" cy="12" r="6"/>
                                <circle cx="12" cy="12" r="2"/>
                            </svg>
                        </div>
                        <h3 class="feature-title">Персональные цели</h3>
                        <p class="feature-description">Устанавливайте и достигайте целей</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="13,2 3,14 12,14 11,22 21,10 12,10 13,2"/>
                            </svg>
                        </div>
                        <h3 class="feature-title">Быстрые результаты</h3>
                        <p class="feature-description">Видимый прогресс уже через неделю</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <h3 class="feature-title">Сообщество</h3>
                        <p class="feature-description">Поддержка единомышленников</p>
                    </div>
                </div>

                <div class="stats">
                    <div class="stat">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Активных пользователей</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">50M+</div>
                        <div class="stat-label">Отслеженных тренировок</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">4.9</div>
                        <div class="stat-label">Рейтинг приложения</div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-card fade-in">
                    <div class="form-header">
                        <h3 class="form-title" id="formTitle">Вход</h3>
                        <p class="form-subtitle" id="formSubtitle">Войдите в свой аккаунт</p>
                    </div>

                    <form class="form" id="authForm" action="login.php" method="post">
                        <div class="input-group">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input type="text" class="input" placeholder="Логин" name="login" id="loginInput" required autocomplete="off" />
                        </div>

                        <div class="input-group">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <circle cx="12" cy="16" r="1"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input type="password" class="input" placeholder="Пароль" name="pass" id="passwordInput" required autocomplete="off" />
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span id="submitText">Войти</span>
                            <svg class="icon" id="submitIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12,5 19,12 12,19"/>
                            </svg>
                        </button>
                    </form>

                    <div class="form-footer">
                        <button class="toggle-mode" id="toggleMode">Нет аккаунта? Регистрация</button>
                        <div class="footer-links">
                            <a href="adminlogin.html" class="footer-link">Админ панель</a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                    <p>
                        FitLife — это ваша персональная платформа для отслеживания здоровья, 
                        физической активности и достижения целей. Мы делаем заботу о себе 
                        простой и вдохновляющей.
                    </p>
                </div>
                <div class="footer-section">
                    <h3>Рекомендации</h3>
                    <p>
                        Спите 7-8 часов, делайте 10 000 шагов ежедневно, следите за питанием. 
                        Регулярные тренировки — ключ к успеху!
                    </p>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p>
                        Поддержка: fitlife.support@gmail.com<br>
                        Мы всегда рады обратной связи!
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 FitLife. Все права защищены. | Разработано Nurkanov A.R.</p>
            </div>
        </div>
    </footer>

    <script>
        let isLogin = true;
        let isLoading = false;
        let showPassword = false;
        let showConfirmPassword = false;

        const formTitle = document.getElementById('formTitle');
        const formSubtitle = document.getElementById('formSubtitle');
        const toggleModeBtn = document.getElementById('toggleMode');
        const authForm = document.getElementById('authForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitIcon = document.getElementById('submitIcon');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('passwordInput');
        const themeToggle = document.getElementById('themeToggle');

        function toggleMode() {
            isLogin = !isLogin;
            
            if (isLogin) {
                formTitle.textContent = 'Вход';
                formSubtitle.textContent = 'Войдите в свой аккаунт';
                authForm.innerHTML = `
                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input type="text" class="input" placeholder="Логин" name="login" id="loginInput" required autocomplete="off" />
                    </div>
                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <circle cx="12" cy="16" r="1"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password" class="input" placeholder="Пароль" name="pass" id="passwordInput" required autocomplete="off" />
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span id="submitText">Войти</span>
                        <svg class="icon" id="submitIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12,5 19,12 12,19"/>
                        </svg>
                    </button>
                `;
                authForm.action = 'login.php';
                toggleModeBtn.textContent = 'Нет аккаунта? Регистрация';
                submitText.textContent = 'Войти';
            } else {
                formTitle.textContent = 'Регистрация';
                formSubtitle.textContent = 'Присоединяйтесь к FitLife';
                authForm.innerHTML = `
                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input type="text" class="input" placeholder="Логин" name="login" id="loginInput" required autocomplete="off" />
                    </div>
                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <circle cx="12" cy="16" r="1"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password" class="input" placeholder="Пароль" name="pass" id="passwordInput" required autocomplete="off" />
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <div class="input-group">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <circle cx="12" cy="16" r="1"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password" class="input" placeholder="Повторите пароль" name="repeatpass" id="confirmPasswordInput" required autocomplete="off" />
                        <button type="button" class="password-toggle" id="confirmPasswordToggle">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span id="submitText">Зарегистрироваться</span>
                        <svg class="icon" id="submitIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12,5 19,12 12,19"/>
                        </svg>
                    </button>
                `;
                authForm.action = 'register.php';
                toggleModeBtn.textContent = 'Уже есть аккаунт? Войти';
                submitText.textContent = 'Зарегистрироваться';
            }

            authForm.reset();
            rebindEventListeners();
        }

        function rebindEventListeners() {
            const newPasswordToggle = document.getElementById('passwordToggle');
            const newPasswordInput = document.getElementById('passwordInput');
            const newConfirmPasswordToggle = document.getElementById('confirmPasswordToggle');
            const newConfirmPasswordInput = document.getElementById('confirmPasswordInput');

            if (newPasswordToggle) {
                newPasswordToggle.addEventListener('click', () => {
                    showPassword = !showPassword;
                    togglePasswordVisibility(newPasswordInput, newPasswordToggle, showPassword);
                });
            }

            if (newConfirmPasswordToggle && newConfirmPasswordInput) {
                newConfirmPasswordToggle.addEventListener('click', () => {
                    showConfirmPassword = !showConfirmPassword;
                    togglePasswordVisibility(newConfirmPasswordInput, newConfirmPasswordToggle, showConfirmPassword);
                });
            }
        }

        function togglePasswordVisibility(input, button, show) {
            if (show) {
                input.type = 'text';
                button.innerHTML = `
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                        <line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                `;
            } else {
                input.type = 'password';
                button.innerHTML = `
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;
            }
        }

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

        function handleSubmit(e) {
            e.preventDefault();
            
            if (isLoading) return;
            
            const formData = new FormData(authForm);
            const login = formData.get('login');
            const password = formData.get('pass');
            const confirmPassword = formData.get('repeatpass');
            
            if (!isLogin && password !== confirmPassword) {
                showToast('Ошибка', 'Пароли не совпадают', 'error');
                return;
            }
            
            if (!isLogin && password.length < 6) {
                showToast('Ошибка', 'Пароль должен содержать минимум 6 символов', 'error');
                return;
            }
            
            isLoading = true;
            submitBtn.disabled = true;
            submitText.textContent = 'Загрузка...';
            submitIcon.innerHTML = '<div class="loading-spinner"></div>';
            
            setTimeout(() => {
                authForm.submit();
            }, 1000);
        }

        function toggleTheme() {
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
        }

        toggleModeBtn.addEventListener('click', toggleMode);
        authForm.addEventListener('submit', handleSubmit);
        themeToggle.addEventListener('click', toggleTheme);

        passwordToggle.addEventListener('click', () => {
            showPassword = !showPassword;
            togglePasswordVisibility(passwordInput, passwordToggle, showPassword);
        });

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelector('.form-card').classList.add('fade-in');
            }, 100);
        });


const phrases = ["идеальной форме", "силе и грации", "своей гармонии", "стройной цели"];
const textElement = document.querySelector(".gradient-text");
let currentIndex = 0;
let isFirstLoad = true;

function changeText() {
  if (isFirstLoad) {
    textElement.textContent = phrases[currentIndex];
    textElement.style.transition = "none"; // Отключаем анимацию для первого рендера
    isFirstLoad = false;
    currentIndex = (currentIndex + 1) % phrases.length;
    setTimeout(() => {
      textElement.style.transition = "opacity 0.5s ease"; // Включаем анимацию для последующих изменений
    }, 0);
  } else {
    textElement.style.opacity = 0;
    setTimeout(() => {
      textElement.textContent = phrases[currentIndex];
      textElement.style.opacity = 1;
      currentIndex = (currentIndex + 1) % phrases.length;
    }, 500); // Задержка для завершения затухания
  }
}

setInterval(changeText, 4000);

// Начальный рендер
changeText();
    </script>
</body>
</html>