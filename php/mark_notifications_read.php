<?php

session_start();
include 'abreconexao.php';
header('Content-Type: application/json');

try {
    if (!isset($_SESSION["NIF"])) {
        throw new Exception('Usuário não autenticado');
    }

    $user_nif = $_SESSION["NIF"];
    
    // Mark all notifications as read
    $sql = "UPDATE notificacoes 
            SET lida = 1 
            WHERE usuario_nif = ? 
            AND lida = 0";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("i", $user_nif);
    $stmt->execute();

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {
    error_log("Error in mark_notifications_read.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}