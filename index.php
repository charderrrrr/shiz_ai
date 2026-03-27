<?php
    session_start();
    include "database.php";
    $db = new DB_Handler();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нейросеть Шизоид</title>
    <link rel="stylesheet" href="css/style_main.css">
</head>

<header>
    <div class="top">
        <div class="logo">
            <h1>шиз.ai</h1>
            <h1 class="copy1">шиз.ai</h1>
            <h1 class="copy2">шиз.ai</h1>
        </div>
        <div class="knopki">
                <a href="#features" class="nav-link"><h2>Возможности</h2></a>
            <div class="contacts-wrapper">
                <h2>Контакты ▼</h2>
            <div class="dropdown">
                    <div class="tg">
                        <a href="https://t.me/awoo_wo">
                            <div class="profile">
                                <img src="image/lika.png" alt="">
                                <div class="log">
                                    <h2>awoo</h2>
                                    <p>Фронт-эндер :3</p>
                                </div>
                            </div>
                        </a>
                        <a href="https://t.me/charderr">
                            <div class="profile">
                                <img src="image/nastya.png" alt="">
                                <div class="log">
                                    <h2>charder</h2>
                                    <p>Бэк-эндер уфффф</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</header>

<body>
    <div class="main">
            <h1>Нейросеть Шизоид на русском языке</h1>
        <div class="text">
            <p>Устали от скучных ИИ, которые отвечают как роботы-отличники?</p>
            <p><span>Шиз.ai</span> — ваш персональный генератор безумных идей.
            Никакой логики, только хаос и вдохновение.</p>
        </div>
        
        <a href="login.php"><button>Попробовать бесплатно →</button></a>
    </div>

    <section id="features" class="features-section">
        <div class="text">
            <h1>ШИЗ.ai стоит вашего внимания</h1>
            <div class="haip">
                <p class="robot">А робот создаст шедевр искусства?</p>
                <p class="slogan">Хотите стать лучшей версией себя? Красивее, моложе... <br> Добро пожаловать, Шиз.ai вам не поможет.</p>
            </div>
        </div>
        <div class="image">
            <img src="image/laptop.png" alt="">
        </div>
        
    </section>
</body>

<footer>
    <hr>
    <p>© 2026 Шизоид. Прав нет</p>
</footer>
</html>