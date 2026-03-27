<?php
    session_start();
    include 'database.php';
    
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true){
        header('Location: chat.php');
        exit();
    }

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $login = trim($_POST['login'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $db = new DB_Handler();
        $user_id = $db->check_user($login, $password); 
        
        if ($user_id){
            $_SESSION['logged_in'] = true;
            $_SESSION['user'] = $login;
            $_SESSION['user_id'] = $user_id;
            header('Location: chat.php');
            exit();
        } else{
            $error = "Неверный логин или пароль";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Вход в аккаунт</title>
</head>
<header>
    <div class="top">
        <div class="logo">
            <h1>шиз.ai</h1>
            <h1 class="copy1">шиз.ai</h1>
            <h1 class="copy2">шиз.ai</h1>
        </div>
    </div>
</header>
<body>
    <div class="for_ramka">
        <h1 class="nadpis">Войдите в аккаунт</h1>
        
        <form class="forma" method="POST" action="">
            <div class="floating-input">
                <input type="text" name="login" placeholder=" ", required>
                <label>Имя пользователя</label>
            </div>
            <div class="floating-input">
                <input type="password" name="password" placeholder=" " required>
                <label class="p">Пароль</label>
            </div>
            <div class="ch-b">
                <input type="checkbox" required>
                <label>Запомнить меня</label>
            </div>
            
            <button type="submit" name="vhod">Войти</button>
            <p>Нет аккаунта? <a href="registr.php">Зарегистрироваться</a></p>

            <div class="error_text">
                <?php if ($error):?>
                    <p style="color: red"><?= htmlspecialchars($error)?></p>
                <?php endif; ?>
            </div>

        </form>
    </div>
    
    
    
</body>
</html>