<?php
session_start();
include 'abreconexao.php';

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/debug.log');

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_SESSION["NIF"]) || !isset($_GET['contact_nif'])) {
        throw new Exception('Parâmetros inválidos');
    }

    $user_nif = $_SESSION["NIF"];
    $contact_nif = $_GET['contact_nif'];
    
    $sql = "SELECT 
                c.*,
                u.name as sender_name
            FROM chat c
            INNER JOIN user u ON c.remetente = u.NIF
            WHERE (c.remetente = ? AND c.destinatario = ?)
               OR (c.remetente = ? AND c.destinatario = ?)
            ORDER BY c.data_envio ASC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        throw new Exception("Database error");
    }

    $stmt->bind_param("iiii", $user_nif, $contact_nif, $contact_nif, $user_nif);
    
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        throw new Exception("Database error");
    }

    $result = $stmt->get_result();
    $messages = [];

    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'id' => (int)$row['id_chat'],
            'remetente' => (int)$row['remetente'],
            'destinatario' => (int)$row['destinatario'],
            'mensagem' => mb_convert_encoding($row['mensagem'], 'UTF-8', 'UTF-8'),
            'data_envio' => $row['data_envio'],
            'lida' => (bool)$row['lida'],
            'sender_name' => mb_convert_encoding($row['sender_name'], 'UTF-8', 'UTF-8')
        ];
    }

    // Mark messages as read
    $update = "UPDATE chat 
               SET lida = 1 
               WHERE remetente = ? AND destinatario = ? AND lida = 0";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("ii", $contact_nif, $user_nif);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'messages' => $messages
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
exit();