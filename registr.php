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
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm = trim($_POST['confirm'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = "Неверный формат почты";
        }
        elseif (mb_strlen($password) < 6) {
            $error = "Пароль должен быть минимум 6 символов";
        }
        elseif ($password !== $confirm) {
            $error = "Пароли не совпадают";
        }
        else{
            $db = new DB_Handler();

            if ($db->validate_username($login)){
                $error = "Такой никнейм уже есть";
            }
            else{
                $db->add_user($login, $password, $email);
                
                header('Location: login.php');
                exit();
            } 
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
        <h1 class="nadpis">Зарегиструйтесь</h1>
        <form class="forma" method="POST" action="">
            <div class="floating-input">
                <input type="text" name="login" placeholder=" " required>
                <label>Имя пользователя</label>
            </div>
            <div class="floating-input">
                <input type="email" name="email" placeholder=" " required>
                <label>email</label>
            </div>
            <div class="floating-input">
                <input type="password" name="password" placeholder=" " required>
                <label class="p">Пароль</label>
            </div>
             <div class="floating-input">
                <input type="password" name="confirm" placeholder=" " required>
                <label class="p">Повторите пароль</label>
            </div>
            <div class="ch-b-reg">
                <input type="checkbox" required>
                <label>Я принимаю условия пользовательского соглашения</label>
            </div>
            
            <button type="submit" name="register" class="reg-b">Зарегистрироваться</button>
            <p>Есть аккаунт? <a href="login.php">Войти</a></p>

            <div class="error_text">
                <?php if ($error):?>
                    <p style="color: red"><?= htmlspecialchars($error)?></p>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
</body>

</html>