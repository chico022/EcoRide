document.addEventListener('DOMContentLoaded', function() {
    loadChats();
    setInterval(loadChats, 5000); // Atualiza a lista de chats a cada 5 segundos
});

let currentContact = null;
let messageRefreshInterval = null;

async function loadChats() {
    try {
        const response = await fetch('php/get_chats.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            const chatList = document.querySelector('.chat-list');
            chatList.innerHTML = '';
            
            if (data.chats && Array.isArray(data.chats) && data.chats.length > 0) {
                data.chats.forEach(chat => {
                    const contact = createContactElement(chat);
                    chatList.appendChild(contact);
                });
            } else {
                chatList.innerHTML = '<div class="no-chats">Nenhuma conversa encontrada</div>';
            }
        } else {
            throw new Error(data.message || 'Unknown server error');
        }
    } catch (error) {
        document.querySelector('.chat-list').innerHTML = 
            `<div class="error-message">Erro ao carregar conversas: ${error.message}</div>`;
    }
}

function createContactElement(chat) {
    const div = document.createElement('div');
    div.className = 'chat-contact';
    div.setAttribute('data-nif', chat.NIF);
    
    const isUnread = !chat.lida;
    if (isUnread) div.classList.add('unread');
    
    // Limitar o preview da mensagem a 30 caracteres
    const previewMessage = chat.ultima_mensagem.length > 30 
        ? chat.ultima_mensagem.substring(0, 30) + '...' 
        : chat.ultima_mensagem;
    
    div.innerHTML = `
        <div class="chat-contact-info">
            <div class="chat-contact-avatar">
                ${chat.name.charAt(0).toUpperCase()}
            </div>
            <div class="chat-contact-details">
                <div class="chat-contact-name">${chat.name}</div>
                <div class="chat-contact-preview">${previewMessage}</div>
            </div>
        </div>
    `;
    
    div.addEventListener('click', () => openChat(chat.NIF, chat.name));
    
    return div;
}

async function openChat(contactNif, contactName) {
    currentContact = contactNif;
    
    // Clear any existing interval
    if (messageRefreshInterval) {
        clearInterval(messageRefreshInterval);
    }
    
    // Set up new refresh interval
    messageRefreshInterval = setInterval(() => {
        if (currentContact) {
            loadMessages(currentContact);
        }
    }, 500); // Refresh every 3 seconds

    document.querySelectorAll('.chat-contact').forEach(el => {
        el.classList.remove('active');
        if (el.getAttribute('data-nif') === contactNif.toString()) {
            el.classList.add('active');
        }
    });

    const messagesContainer = document.querySelector('.chat-messages');
    messagesContainer.style.display = 'flex';
    messagesContainer.innerHTML = `
        <div id="messages-container" class="messages-container"></div>
        <div class="message-input">
            <input type="text" id="message-text" placeholder="Digite sua mensagem...">
            <button id="send-message">Enviar</button>
        </div>
    `;

    await loadMessages(contactNif);

    const messageInput = document.getElementById('message-text');
    const sendButton = document.getElementById('send-message');

    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    sendButton.addEventListener('click', sendMessage);
}

async function loadMessages(contactNif) {
    try {
        const response = await fetch(`php/get_messages.php?contact_nif=${contactNif}`);
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.success) {
            const container = document.getElementById('messages-container');
            container.innerHTML = '';
            
            if (data.messages.length === 0) {
                container.innerHTML = '<div class="no-messages">Nenhuma mensagem ainda</div>';
                return;
            }

            data.messages.forEach(message => {
                const messageEl = document.createElement('div');
                messageEl.className = `message ${message.remetente === currentContact ? 'received' : 'sent'}`;
                messageEl.innerHTML = `
                    <div class="message-content">
                        ${message.mensagem}
                    </div>
                    <div class="message-time">
                        ${new Date(message.data_envio).toLocaleTimeString()}
                    </div>
                `;
                container.appendChild(messageEl);
            });

            container.scrollTop = container.scrollHeight;
        } else {
            throw new Error(data.message || 'Error loading messages');
        }
    } catch (error) {
        document.getElementById('messages-container').innerHTML = 
            `<div class="error-message">Erro ao carregar mensagens: ${error.message}</div>`;
    }
}

async function sendMessage() {
    const messageInput = document.getElementById('message-text');
    const message = messageInput.value.trim();
    
    if (!message || !currentContact) return;

    try {
        const formData = new FormData();
        formData.append('destinatario', currentContact);
        formData.append('mensagem', message);

        const response = await fetch('php/send_message.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            messageInput.value = '';
            await loadMessages(currentContact);
        } else {
            throw new Error(data.message || 'Error sending message');
        }
    } catch (error) {
        console.error('Erro ao enviar mensagem:', error);
    }
}