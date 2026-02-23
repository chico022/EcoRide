<?php
session_start();
include 'abreconexao.php';

// Create or open log file
$log_file = __DIR__ . '/notifications_debug.log';
file_put_contents($log_file, "\n\n--- New Request " . date('Y-m-d H:i:s') . " ---\n", FILE_APPEND);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

try {
    if (!isset($_SESSION["NIF"])) {
        throw new Exception('Usuário não autenticado');
    }

    $user_nif = $_SESSION["NIF"];
    
    $sql = "SELECT n.*, v.origem, v.destino, v.data, v.hora 
            FROM notificacoes n 
            LEFT JOIN viagem v ON n.viagem_id = v.id_viagem 
            WHERE n.usuario_nif = ? 
            ORDER BY n.data_criacao DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Erro na preparação da consulta');
    }

    $stmt->bind_param("i", $user_nif);
    $stmt->execute();
    $result = $stmt->get_result();
    $notifications = [];

    while ($row = $result->fetch_assoc()) {
        // Convert encoding of message before assignment
        $mensagem = mb_convert_encoding($row['mensagem'], 'UTF-8', 'ISO-8859-1');
        
        $notification = [
            'id' => (int)$row['id'],
            'tipo' => $row['tipo'] ?? '',
            'mensagem' => $mensagem,
            'data_criacao' => $row['data_criacao'],
            'lida' => (bool)$row['lida']
        ];

        if ($row['viagem_id']) {
            $notification['viagem'] = [
                'id' => (int)$row['viagem_id'],
                'origem' => $row['origem'] ?: '',
                'destino' => $row['destino'] ?: '',
                'data' => $row['data'],
                'hora' => $row['hora']
            ];
        }

        $notifications[] = $notification;
    }

    $response = [
        'success' => true,
        'count' => count($notifications),
        'notifications' => $notifications
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_IGNORE);

} catch (Exception $e) {
    file_put_contents($log_file, "Error: " . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
exit();