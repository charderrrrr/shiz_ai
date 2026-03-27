const API_URL = 'http://localhost:8080';

let currentChatId = null;
let currentUserId = null;
let chats = [];

document.addEventListener('DOMContentLoaded', () => {
    const userData = document.getElementById('user-data');
    if (userData) {
        currentUserId = userData.dataset.userId;
        console.log('Current user ID:', currentUserId);

        if (currentUserId) {
            loadUserChats();

            loadChatsList();
            checkApiConnection();

            const lastChatId = localStorage.getItem(`lastChatId_${currentUserId}`);
            if (lastChatId && chats.some(chat => chat.id === lastChatId)) {
                openChat(lastChatId);
            } else {
                showStartScreen();
            }
        } else {
            console.error('Пользователь не авторизован');
            window.location.href = 'login.php';
        }
    } else {
        console.error('user-data элемент не найден');
    }
});

function loadUserChats() {
    const userChatsKey = `chats_${currentUserId}`;
    chats = JSON.parse(localStorage.getItem(userChatsKey)) || [];
    console.log(`Загружено ${chats.length} чатов для пользователя ${currentUserId}`);
}

function saveChats() {
    if (currentUserId) {
        const userChatsKey = `chats_${currentUserId}`;
        localStorage.setItem(userChatsKey, JSON.stringify(chats));
        console.log(`Сохранено ${chats.length} чатов для пользователя ${currentUserId}`);
    }
}

async function checkApiConnection() {
    try {
        const response = await fetch(`${API_URL}/health`);
        if (response.ok) {
            console.log('API подключен');
        } else {
            console.error('ошибка API');
        }
    } catch (error) {
        console.error('Не удалось подключиться к API. Убедитесь, что сервер запущен на http://localhost:8000');
    }
}

function showStartScreen() {
    document.getElementById('startScreen').style.display = 'flex';
    document.getElementById('chatContainer').classList.add('hidden');
    document.getElementById('startMessageInput').value = '';
}

function showChatScreen() {
    document.getElementById('startScreen').style.display = 'none';
    document.getElementById('chatContainer').classList.remove('hidden');
}

function loadChatsList() {
    const chatsList = document.getElementById('chatsList');
    chatsList.innerHTML = '';

    if (chats.length === 0) {
        chatsList.innerHTML = '<div class="empty-state">Нет активных чатов</div>';
        return;
    }

    chats.forEach(chat => {
        const lastMessage = chat.messages.length > 0
            ? chat.messages[chat.messages.length - 1].text.substring(0, 30) + '...'
            : 'Новый чат';

        const chatItem = document.createElement('div');
        chatItem.className = `chat-item ${chat.id === currentChatId ? 'active' : ''}`;
        chatItem.onclick = () => openChat(chat.id);

        chatItem.innerHTML = `
            <div class="chat-item-content">
                <div class="chat-item-title">${chat.title || 'Новый чат'}</div>
                <div class="chat-item-preview">${lastMessage}</div>
            </div>
            <button class="delete-chat-btn" onclick="deleteChat('${chat.id}', event)">×</button>
        `;

        chatsList.appendChild(chatItem);
    });
}

function createNewChat() {
    if (!currentUserId) {
        console.error('Нет ID пользователя');
        window.location.href = 'login.php';
        return;
    }

    const chatId = Date.now().toString();
    const newChat = {
        id: chatId,
        title: 'Новый чат',
        messages: [],
        userId: currentUserId,
        createdAt: new Date().toISOString()
    };

    chats.push(newChat);
    saveChats();
    loadChatsList();

    showStartScreen();

    currentChatId = chatId;
    localStorage.setItem(`lastChatId_${currentUserId}`, chatId);

    return chatId;
}

function openChat(chatId) {
    const chat = chats.find(c => c.id === chatId);
    if (!chat) return;

    currentChatId = chatId;
    localStorage.setItem(`lastChatId_${currentUserId}`, chatId);

    showChatScreen();

    document.getElementById('chatHeader').textContent = chat.title || 'Новый чат';

    loadMessages(chat.messages);

    loadChatsList();
}

function loadMessages(messages) {
    const messagesContainer = document.getElementById('messages');
    messagesContainer.innerHTML = '';

    messages.forEach(msg => {
        addMessageToUI(msg.text, msg.isUser);
    });

    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

async function sendStartMessage() {
    const input = document.getElementById('startMessageInput');
    const message = input.value.trim();

    if (!message) return;

    if (!currentChatId) {
        if (!currentUserId) {
            console.error('Нет ID пользователя');
            window.location.href = 'login.php';
            return;
        }

        currentChatId = Date.now().toString();
        const newChat = {
            id: currentChatId,
            title: 'Новый чат',
            messages: [],
            userId: currentUserId,
            createdAt: new Date().toISOString()
        };
        chats.push(newChat);
        saveChats();
        loadChatsList();
        localStorage.setItem(`lastChatId_${currentUserId}`, currentChatId);
    }

    input.value = '';

    showChatScreen();

    const chat = chats.find(c => c.id === currentChatId);
    if (chat) {
        document.getElementById('chatHeader').textContent = chat.title || 'Новый чат';
        loadMessages(chat.messages);
    }

    await sendMessage(message);
}

async function sendChatMessage() {
    const input = document.getElementById('chatMessageInput');
    const message = input.value.trim();

    if (!message || !currentChatId) return;

    input.value = '';

    await sendMessage(message);
}

async function sendMessage(message) {
    addMessageToUI(message, true);

    const chat = chats.find(c => c.id === currentChatId);
    if (chat) {
        chat.messages.push({
            text: message,
            isUser: true
        });

        if (chat.messages.length === 1) {
            chat.title = message.substring(0, 30) + (message.length > 30 ? '...' : '');
            document.getElementById('chatHeader').textContent = chat.title;
        }

        saveChats();
        loadChatsList();
    }

    showTypingIndicator();

    try {
        const response = await fetch(`${API_URL}/chat`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                message: message
            })
        });

        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            throw new Error(errorData.detail || `Ошибка HTTP: ${response.status}`);
        }

        const data = await response.json();

        hideTypingIndicator();

        addMessageToUI(data.response, false);

        if (chat) {
            chat.messages.push({
                text: data.response,
                isUser: false
            });

            saveChats();
            loadChatsList();
        }

    } catch (error) {
        console.error('Ошибка:', error);
        hideTypingIndicator();

        let errorMessage = 'В палате на удивление слишком тихо... Возможно, с ним что-то случилось.';

        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Кажется сервер палаты лег или не запущен.';
        }

        addMessageToUI(errorMessage, false);

        if (chat) {
            chat.messages.push({
                text: errorMessage,
                isUser: false
            });
            saveChats();
            loadChatsList();
        }
    }
}

function addMessageToUI(text, isUser) {
    const messagesContainer = document.getElementById('messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${isUser ? 'user' : 'assistant'}`;

    const avatar = !isUser ? '<div class="message-avatar">.</div>' : '';

    messageDiv.innerHTML = `
        ${avatar}
        <div class="message-content">
            <div class="message-text">${formatMessageText(text)}</div>
        </div>
    `;

    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function formatMessageText(text) {
    const urlRegex = /(https?:\/\/[^\s]+)/g;
    text = text.replace(urlRegex, url => `<a href="${url}" target="_blank">${url}</a>`);
    text = text.replace(/\n/g, '<br>');
    text = text.replace(/```(.*?)```/gs, '<pre><code>$1</code></pre>');

    return text;
}

function showTypingIndicator() {
    const messagesContainer = document.getElementById('messages');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'message assistant';
    typingDiv.id = 'typingIndicator';
    typingDiv.innerHTML = `
        <div class="message-avatar">.</div>
        <div class="typing-indicator">
            <span></span>
            <span></span>
            <span></span>
        </div>
    `;
    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function hideTypingIndicator() {
    const typingIndicator = document.getElementById('typingIndicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

function deleteChat(chatId, event) {
    event.stopPropagation();

    if (confirm('Вы уверены, что хотите удалить этот чат?')) {
        chats = chats.filter(chat => chat.id !== chatId);
        saveChats();

        if (currentChatId === chatId) {
            currentChatId = null;
            localStorage.removeItem(`lastChatId_${currentUserId}`);
            showStartScreen();
            document.getElementById('messages').innerHTML = '';
        }

        loadChatsList();
    }
}

function handleStartKeyDown(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendStartMessage();
    }
}
