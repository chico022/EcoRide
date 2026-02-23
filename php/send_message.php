<?php
session_start();
include 'abreconexao.php';
header('Content-Type: application/json');

try {
    if (!isset($_SESSION["NIF"]) || !isset($_POST['destinatario']) || !isset($_POST['mensagem'])) {
        throw new Exception('Parâmetros inválidos');
    }

    $remetente = $_SESSION["NIF"];
    $destinatario = $_POST['destinatario'];
    $mensagem = $_POST['mensagem'];
    
    $sql = "INSERT INTO chat (remetente, destinatario, mensagem, data_envio, lida) 
            VALUES (?, ?, ?, NOW(), 0)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $remetente, $destinatario, $mensagem);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Mensagem enviada com sucesso'
        ]);
    } else {
        throw new Exception('Erro ao enviar mensagem');
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}