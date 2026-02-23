<?php
session_start();
header('Content-Type: application/json');
include 'abreconexao.php';
require_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    if (emptyInputLogin($email, $password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Por favor, preencha todos os campos.'
        ]);
        exit();
    }

    try {
        $result = loginUser($conn, $email, $password);
        echo json_encode($result);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erro no servidor. Tente novamente mais tarde.'
        ]);
    }
    exit();
}
?>
