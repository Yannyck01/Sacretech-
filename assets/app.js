import './bootstrap.js';
import './styles/app.css';

document.addEventListener('DOMContentLoaded', () => {
    const chatWindow = document.getElementById('chat-window');
    const chatMessages = document.getElementById('chat-messages');
    const msgInput = document.getElementById('msg-input');

    if (!chatWindow) return;

    window.toggleChat = function() {
        chatWindow.style.display = (chatWindow.style.display === 'none' || chatWindow.style.display === '') ? 'flex' : 'none';
        if (chatWindow.style.display === 'flex') setTimeout(() => msgInput.focus(), 100);
    };

    window.sendMessage = async function(e) {
        e.preventDefault();
        const text = msgInput.value.trim();
        if (!text) return;

        addBubble(text, 'user');
        msgInput.value = '';

        try {
            const response = await fetch('/api/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await response.json();
            addBubble(data.reply, 'bot');
            if (data.buttons) addButtons(data.buttons);
        } catch (e) {
            addBubble("Erreur de connexion.", 'bot');
        }
    };

    function addBubble(text, type) {
        const div = document.createElement('div');
        div.className = type === 'user' ? 'user-msg' : 'bot-msg';
        div.innerText = text;
        chatMessages.appendChild(div);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function addButtons(buttons) {
        buttons.forEach(btnData => {
            const btn = document.createElement('button');
            btn.className = 'option-btn';
            btn.innerText = btnData.label;
            btn.onclick = () => {
                chatMessages.innerHTML = '';
                chatMessages.innerHTML = '<div class="bot-msg">Redirection...</div>';
                window.location.href = btnData.url;
            };
            chatMessages.appendChild(btn);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
