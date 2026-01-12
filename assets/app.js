import './bootstrap.js';
import './styles/app.css';

window.toggleChat = function() {
    const win = document.getElementById('chat-window');
    if (win.style.display === 'none' || win.style.display === '') {
        win.style.display = 'flex';
        setTimeout(() => document.getElementById('msg-input').focus(), 100);
    } else {
        win.style.display = 'none';
    }
};

window.sendMessage = async function(e) {
    e.preventDefault();
    const input = document.getElementById('msg-input');
    const text = input.value.trim();

    if (!text) return;

    addBubble(text, 'user');
    input.value = '';

    try {
        const response = await fetch('/chatbot/ask', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: text })
        });

        const data = await response.json();
        addBubble(data.response, 'bot');

        if (data.buttons && data.buttons.length > 0) {
            addButtons(data.buttons);
        }
    } catch (error) {
        addBubble("Oups, une erreur est survenue.", 'bot');
    }
};

function addBubble(text, type) {
    const container = document.getElementById('chat-messages');
    if (!container) return;

    const div = document.createElement('div');
    div.className = type === 'user' ? 'user-msg' : 'bot-msg';
    div.style.whiteSpace = 'pre-line';
    div.innerText = text;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function addButtons(buttons) {
    const container = document.getElementById('chat-messages');
    if (!container) return;

    buttons.forEach(btnData => {
        const bouton = document.createElement('button');
        bouton.className = 'option-btn';
        bouton.innerText = btnData.label;
        bouton.onclick = () => { window.location.href = btnData.url; };
        container.appendChild(bouton);
    });
    container.scrollTop = container.scrollHeight;
}

document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});
