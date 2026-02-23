<?php
session_start();
header('Content-Type: application/json');
include 'abreconexao.php';

if (!isset($_SESSION['NIF']) || $_SESSION['tipo'] !== 'passageiro') {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$id_viagem = intval($data['id_viagem']);
$lugares = isset($data['lugares']) ? intval($data['lugares']) : 1;
$NIF_passageiro = $_SESSION['NIF'];
$data_reserva = date('Y-m-d');

$conn->begin_transaction();
try {
    // Verifica lugares disponíveis
    $stmt = $conn->prepare("SELECT lugares_disponiveis FROM viagem WHERE id_viagem = ?");
    $stmt->bind_param("i", $id_viagem);
    $stmt->execute();
    $result = $stmt->get_result();
    $viagem = $result->fetch_assoc();

    if (!$viagem || $viagem['lugares_disponiveis'] < $lugares) {
        throw new Exception("Não há lugares suficientes disponíveis.");
    }

    // Insere reserva
    $stmt = $conn->prepare("INSERT INTO reserva (id_viagem, passageiro, data_reserva) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_viagem, $NIF_passageiro, $data_reserva);
    $stmt->execute();

    // Atualiza lugares disponíveis
    $stmt = $conn->prepare("UPDATE viagem SET lugares_disponiveis = lugares_disponiveis - ? WHERE id_viagem = ?");
    $stmt->bind_param("ii", $lugares, $id_viagem);
    $stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}