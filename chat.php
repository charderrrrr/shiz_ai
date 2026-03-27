<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
$user_id = $_SESSION['user_id'];


function logout(){
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant</title>
    <link rel="stylesheet" href="css/style-chat.css">
</head>
<body>
    <div id="user-data" data-user-id="<?php echo $user_id; ?>"></div>
    <div class="app">
        <aside class="sidebar">
            <img class="logo" src="image/logo.png" alt="logo">
            <button class="new-chat-btn" onclick="createNewChat()">+ Новый чат</button>
            <div class="chats-list" id="chatsList"></div>
            <a href="chat.php?action=logout">
                <button class = "exit-btn" type="button">Выйти</button>
            </a>

        </aside>

        <main class="main-content" id="mainContent">
            <div class="start-screen" id="startScreen">
                <div class="start-content">
                    <img class="logo_bot" src="image/logo.png" alt="logo">
                    <h1>Хахаха хехехе хухуху</h1>
                    <p>хухуху хехехе хахахаха... или нет..? или да... коробки...</p>
                    <div class="input-group-start">
                        <textarea
                            id="startMessageInput"
                            placeholder="Напишите сообщение..."
                            rows="1"
                            onkeydown="handleStartKeyDown(event)"
                        ></textarea>
                        <button onclick="sendStartMessage()" id="startSendBtn">➤</button>
                    </div>
                </div>
            </div>

            <div class="chat-container hidden" id="chatContainer">
                <div class="chat-header" id="chatHeader"></div>
                <div class="messages" id="messages"></div>

                <div class="input-group">
                    <textarea
                        id="chatMessageInput"
                        placeholder="Напишите сообщение..."
                        rows="1"
                        onkeydown="handleChatKeyDown(event)"
                    ></textarea>
                    <button onclick="sendChatMessage()" id="chatSendBtn">➤</button>
                </div>
            </div>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>
