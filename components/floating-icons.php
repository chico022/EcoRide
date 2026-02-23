<?php
if (isset($_SESSION["email"])) {
    echo '
    <div class="floating-icons">
        <div class="floating-icon" data-modal="chat">
            <i class="fa fa-comments"></i>
            <span class="notification-badge chat-count" style="display: none">0</span>
        </div>
        <div class="floating-icon" data-modal="notifications">
            <i class="fa fa-bell"></i>
            <span class="notification-badge notif-count" style="display: none">0</span>
        </div>
    </div>

    <div class="icon-modal" id="chat-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Chat</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body" id="chat-container"></div>
        </div>
    </div>

    <div class="icon-modal" id="notifications-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Notificações</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body" id="notifications-container"></div>
        </div>
    </div>';
}
?>