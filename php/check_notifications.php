<?php

session_start();
include 'abreconexao.php';
header('Content-Type: application/json');

try {
    if (!isset($_SESSION["NIF"])) {
        throw new Exception('Usuário não autenticado');
    }

    $user_nif = $_SESSION["NIF"];
    
    // Count unread notifications
    $sql = "SELECT COUNT(*) as count FROM notificacoes 
            WHERE usuario_nif = ? 
            AND lida = 0";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("i", $user_nif);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'count' => (int)$row['count']
    ]);

} catch (Exception $e) {
    error_log("Error in check_notifications.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'count' => 0
    ]);
}