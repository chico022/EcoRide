<?php
session_start();
include 'abreconexao.php';

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_SESSION["NIF"])) {
        throw new Exception('Usuário não autenticado');
    }

    $user_nif = $_SESSION["NIF"];
    
    $sql = "SELECT 
                u.NIF,
                u.name,
                c.mensagem as ultima_mensagem,
                c.data_envio,
                c.lida
            FROM user u
            INNER JOIN (
                SELECT 
                    CASE 
                        WHEN remetente = ? THEN destinatario 
                        ELSE remetente 
                    END as contact_nif,
                    mensagem,
                    data_envio,
                    lida
                FROM chat c1
                WHERE (remetente = ? OR destinatario = ?)
                AND data_envio = (
                    SELECT MAX(data_envio)
                    FROM chat c2
                    WHERE (
                        (c2.remetente = c1.remetente AND c2.destinatario = c1.destinatario)
                        OR (c2.remetente = c1.destinatario AND c2.destinatario = c1.remetente)
                    )
                )
            ) c ON u.NIF = c.contact_nif
            ORDER BY c.data_envio DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Database error");
    }

    $stmt->bind_param("iii", $user_nif, $user_nif, $user_nif);
    
    if (!$stmt->execute()) {
        throw new Exception("Database error");
    }

    $result = $stmt->get_result();
    $chats = [];

    while ($row = $result->fetch_assoc()) {
        $chats[] = [
            'NIF' => (int)$row['NIF'],
            'name' => mb_convert_encoding($row['name'], 'UTF-8', 'UTF-8'),
            'ultima_mensagem' => mb_convert_encoding($row['ultima_mensagem'], 'UTF-8', 'UTF-8'),
            'data_envio' => $row['data_envio'],
            'lida' => (bool)$row['lida']
        ];
    }

    echo json_encode([
        'success' => true,
        'chats' => $chats
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
exit();