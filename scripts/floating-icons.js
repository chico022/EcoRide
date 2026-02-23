document.addEventListener('DOMContentLoaded', function() {
    const icons = document.querySelectorAll('.floating-icon');
    
    icons.forEach(icon => {
        icon.addEventListener('click', function() {
            const modalType = this.dataset.modal;
            
            if (modalType === 'chat') {
                // Redirect to chat.html instead of opening modal
                window.location.href = 'chat.html';
                return;
            }
            
            const modal = document.getElementById(`${modalType}-modal`);
            
            // Reset icon state when opening modal
            if (modalType === 'notifications') {
                this.style.backgroundColor = '#4CAF50';
                updateBadge('notif-count', 0);
                markAllNotificationsAsRead();
            } else if (modalType === 'chat') {
                this.style.backgroundColor = '#4CAF50';
                updateBadge('chat-count', 0);
                markAllMessagesAsRead();
            }

            // Fecha qualquer modal aberto
            document.querySelectorAll('.icon-modal.active').forEach(m => {
                if (m !== modal) m.classList.remove('active');
            });

            // Abre o modal clicado
            modal.classList.add('active');
            
            // Carrega o conteúdo
            if (modalType === 'chat') {
                loadChats();
            } else {
                loadNotifications();
            }
        });
    });

    // Configurar botões de fechar
    document.querySelectorAll('.close-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.icon-modal').classList.remove('active');
        });
    });

    // Fechar ao clicar fora
    document.querySelectorAll('.icon-modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });

    // Create toast container
    toastContainer = document.createElement('div');
    toastContainer.className = 'toast-container';
    document.body.appendChild(toastContainer);

    // Start checking for updates every second
    setInterval(checkUpdatesWithAnimation, 1000);
});

let lastNotificationCount = 0;
let lastMessageCount = 0;

async function checkUpdatesWithAnimation() {
    try {
        const [chatResponse, notifResponse] = await Promise.all([
            fetch('php/check_messages.php'),
            fetch('php/check_notifications.php')
        ]);
        
        const chatData = await chatResponse.json();
        const notifData = await notifResponse.json();
        
        // Check for new messages
        if (chatData.count > lastMessageCount) {
            const chatIcon = document.querySelector('[data-modal="chat"]');
            chatIcon.style.backgroundColor = '#ff4444';
            animateIcon(chatIcon);
            showToast('Nova mensagem recebida!', 'message');
        }
        
        // Check for new notifications
        if (notifData.count > lastNotificationCount) {
            const notifIcon = document.querySelector('[data-modal="notifications"]');
            notifIcon.style.backgroundColor = '#ff4444';
            animateIcon(notifIcon);
            showToast('Nova notificação recebida!', 'notification');
        }
        
        // Update badges
        updateBadge('chat-count', chatData.count);
        updateBadge('notif-count', notifData.count);
        
        // Update last counts
        lastMessageCount = chatData.count;
        lastNotificationCount = notifData.count;
        
    } catch (error) {
        console.error('Erro ao verificar atualizações:', error);
    }
}

function animateIcon(icon) {
    icon.classList.add('shake');
    
    // Remove shake class after animation completes
    setTimeout(() => {
        icon.classList.remove('shake');
    }, 500);
}

function updateBadge(className, count) {
    const badge = document.querySelector('.' + className);
    if (count > 0) {
        badge.style.display = 'block';
        badge.textContent = count;
    } else {
        badge.style.display = 'none';
    }
}

async function loadChats() {
    const container = document.getElementById('chat-container');
    // Implementar carregamento do chat
}

async function loadNotifications() {
    const container = document.getElementById('notifications-container');
    
    try {
        console.log('Iniciando carregamento de notificações...');
        
        const response = await fetch('php/get_notifications.php');
        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries([...response.headers]));
        
        const text = await response.text();
        console.log('Raw response:', text);
        
        // Validate if response is empty
        if (!text.trim()) {
            throw new Error('Empty response from server');
        }
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Error parsing JSON:', e);
            console.error('Invalid JSON text:', text);
            throw new Error(`Invalid JSON response: ${e.message}`);
        }
        
        console.log('Parsed data:', data);

        if (data.success) {
            if (!data.notifications || data.notifications.length === 0) {
                container.innerHTML = '<p class="w3-center">Nenhuma notificação</p>';
                return;
            }

            const notificationsHTML = data.notifications.map(notif => `
                <div class="notification-item ${!notif.lida ? 'unread' : ''}" data-id="${notif.id}">
                    <div class="notification-header">
                        <span class="notification-type">${getNotificationType(notif.tipo)}</span>
                        <span class="notification-time">${formatDateTime(notif.data_criacao)}</span>
                    </div>
                    <div class="notification-message">${notif.mensagem}</div>
                    ${notif.viagem ? `
                        <div class="notification-trip">
                            <div>Viagem: ${notif.viagem.origem} → ${notif.viagem.destino}</div>
                            <div>Data: ${formatDate(notif.viagem.data)} ${notif.viagem.hora}</div>
                        </div>
                    ` : ''}
                </div>
            `).join('');

            container.innerHTML = notificationsHTML;
        } else {
            console.error('Erro na resposta:', data.message);
            container.innerHTML = `
                <p class="w3-center w3-text-red">
                    Erro ao carregar notificações:<br>
                    ${data.message || 'Erro desconhecido'}
                </p>`;
        }
    } catch (error) {
        console.error('Erro ao carregar notificações:', error);
        container.innerHTML = `
            <p class="w3-center w3-text-red">
                Erro ao carregar notificações:<br>
                ${error.message}<br>
                <small>Verifique o console para mais detalhes</small>
            </p>`;
    }
}

function getNotificationType(tipo) {
    const tipos = {
        'reserva': '<i class="fa fa-ticket-alt"></i> Nova Reserva',
        'alteracao_viagem': '<i class="fa fa-edit"></i> Alteração na Viagem',
        'chat': '<i class="fa fa-comments"></i> Nova Mensagem'
    };
    return tipos[tipo] || tipo;
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('pt-BR', { 
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR');
}

async function markAsRead(notificationId) {
    try {
        const response = await fetch('php/mark_notification_read.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: notificationId })
        });
        const data = await response.json();
        if (data.success) {
            document.querySelector(`.notification-item[data-id="${notificationId}"]`)
                .classList.remove('unread');
        }
    } catch (error) {
        console.error('Erro ao marcar notificação como lida:', error);
    }
}

async function markAllNotificationsAsRead() {
    if (await markAsReadEndpoint('php/mark_notifications_read.php')) {
        lastNotificationCount = 0;
    }
}

async function markAllMessagesAsRead() {
    if (await markAsReadEndpoint('php/mark_messages_read.php')) {
        lastMessageCount = 0;
    }
}

function showToast(message, type = 'notification') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        ${message}
        <button class="toast-close">&times;</button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Force reflow to trigger animation
    toast.offsetHeight;
    toast.style.opacity = '1';
    
    // Add close button functionality
    toast.querySelector('.toast-close').addEventListener('click', () => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    });
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }
    }, 3000);
}

// Add these helper functions
async function fetchJSON(url, options = {}) {
    const response = await fetch(url, options);
    const text = await response.text();
    
    if (!text.trim()) {
        throw new Error('Empty response from server');
    }
    
    try {
        return JSON.parse(text);
    } catch (e) {
        console.error('Error parsing JSON:', e);
        throw new Error(`Invalid JSON response: ${e.message}`);
    }
}

async function markAsReadEndpoint(endpoint) {
    try {
        await fetchJSON(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        return true;
    } catch (error) {
        console.error(`Error marking as read:`, error);
        return false;
    }
}