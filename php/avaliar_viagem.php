<?php
session_start();
include 'abreconexao.php';

if (!isset($_SESSION['NIF'])) {
    header("Location: login.html");
    exit();
}

$id_viagem = $_POST['id_viagem'];
$id_passageiro = $_SESSION['NIF'];
$rating = intval($_POST['rating']);
$comentario = trim($_POST['comentario']);

// Buscar o condutor da viagem
$sql_condutor = "SELECT condutor FROM viagem WHERE id_viagem = ?";
$stmt_condutor = $conn->prepare($sql_condutor);
$stmt_condutor->bind_param("i", $id_viagem);
$stmt_condutor->execute();
$result_condutor = $stmt_condutor->get_result();
$row_condutor = $result_condutor->fetch_assoc();
$condutor = $row_condutor['condutor'];

$sql = "INSERT INTO avaliacoes (id_viagem, passageiro, condutor, rating, comentario) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isiss", $id_viagem, $id_passageiro, $condutor, $rating, $comentario);
$stmt->execute();

header("Location: ../reservas.php?avaliado=1");
exit();