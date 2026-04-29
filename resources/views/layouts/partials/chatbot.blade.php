<!-- Chatbot Assistant -->
<div class="chatbot-container">
    <button class="chatbot-toggle" id="chatbotToggle">
        <i class="fas fa-comment-dots"></i>
    </button>
    
    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
            <h3>
                <i class="fas fa-robot"></i> Assistant ANP Legal
            </h3>
            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot">
                <div class="message-content">
                    Bonjour ! Je suis votre assistant virtuel. Comment puis-je vous aider aujourd'hui ?
                </div>
            </div>
        </div>
        <div class="chatbot-input">
            <input type="text" id="chatbotInput" placeholder="Écrivez votre message..." onkeypress="handleChatKeyPress(event)">
            <button onclick="sendMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
    /* ============================================
       CHATBOT ASSISTANT STYLES
    ============================================ */
    .chatbot-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }

    .chatbot-toggle {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        border: none;
        color: white;
        font-size: 1.5rem;
    }

    .chatbot-toggle:hover {
        transform: scale(1.1);
    }

    .chatbot-window {
        position: absolute;
        bottom: 80px;
        right: 0;
        width: 380px;
        height: 500px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.3s ease;
    }

    .chatbot-window.open {
        display: flex;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chatbot-header {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chatbot-header h3 {
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .chatbot-close {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 1.2rem;
    }

    .chatbot-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .message {
        display: flex;
        gap: 10px;
        animation: messageIn 0.3s ease;
    }

    @keyframes messageIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .message.bot {
        justify-content: flex-start;
    }

    .message.user {
        justify-content: flex-end;
    }

    .message-content {
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 15px;
        font-size: 0.85rem;
        line-height: 1.4;
    }

    .message.bot .message-content {
        background: white;
        color: #334155;
        border-top-left-radius: 5px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .message.user .message-content {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border-top-right-radius: 5px;
    }

    .chatbot-input {
        padding: 15px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
        background: white;
    }

    .chatbot-input input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 25px;
        outline: none;
        font-family: inherit;
        font-size: 0.85rem;
    }

    .chatbot-input input:focus {
        border-color: #1e3a6e;
        box-shadow: 0 0 0 2px rgba(30,58,110,0.1);
    }

    .chatbot-input button {
        background: linear-gradient(135deg, #1e3a6e, #2952a3);
        color: white;
        border: none;
        padding: 0 20px;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chatbot-input button:hover {
        transform: scale(1.02);
    }

    @media (max-width: 480px) {
        .chatbot-window {
            width: calc(100vw - 40px);
            right: 20px;
            left: 20px;
        }
    }
</style>

<script>
    // Chatbot functionality
    document.addEventListener('DOMContentLoaded', function() {
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWindow = document.getElementById('chatbotWindow');
        const chatbotClose = document.getElementById('chatbotClose');
        const chatbotMessages = document.getElementById('chatbotMessages');
        const chatbotInput = document.getElementById('chatbotInput');
        
        if (chatbotToggle) {
            chatbotToggle.addEventListener('click', () => {
                chatbotWindow.classList.add('open');
            });
        }
        
        if (chatbotClose) {
            chatbotClose.addEventListener('click', () => {
                chatbotWindow.classList.remove('open');
            });
        }
        
        // Make functions global
        window.sendMessage = function() {
            const message = chatbotInput.value.trim();
            if (!message) return;
            
            // Add user message
            const userMessageDiv = document.createElement('div');
            userMessageDiv.className = 'message user';
            userMessageDiv.innerHTML = `<div class="message-content">${escapeHtml(message)}</div>`;
            chatbotMessages.appendChild(userMessageDiv);
            
            // Clear input
            chatbotInput.value = '';
            
            // Scroll to bottom
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            
            // Simulate bot response
            setTimeout(() => {
                const botMessageDiv = document.createElement('div');
                botMessageDiv.className = 'message bot';
                botMessageDiv.innerHTML = `<div class="message-content">Merci pour votre message. Un conseiller vous répondra dans les plus brefs délais.</div>`;
                chatbotMessages.appendChild(botMessageDiv);
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            }, 500);
        };
        
        window.handleChatKeyPress = function(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        };
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    });
</script>