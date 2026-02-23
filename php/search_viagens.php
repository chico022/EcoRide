<?php
header('Content-Type: application/json');
session_start();
include 'abreconexao.php'; // Removido 'php/' do caminho pois já estamos na pasta php

$partida = isset($_GET['partida']) ? $_GET['partida'] : '';
$destino = isset($_GET['destino']) ? $_GET['destino'] : '';
$preco = isset($_GET['preco']) ? $_GET['preco'] : '';
$data = isset($_GET['data']) ? $_GET['data'] : '';

$sql = "SELECT v.*, u.name as condutor, u.NIF as condutor_nif 
        FROM viagem v 
        JOIN user u ON v.condutor = u.NIF 
        WHERE 1=1";

if (!empty($partida)) {
    $sql .= " AND origem LIKE '%" . $conn->real_escape_string($partida) . "%'";
}
if (!empty($destino)) {
    $sql .= " AND destino LIKE '%" . $conn->real_escape_string($destino) . "%'";
}
if (!empty($preco)) {
    $sql .= " AND preco <= " . $conn->real_escape_string($preco);
}
if (!empty($data)) {
    $sql .= " AND data = '" . $conn->real_escape_string($data) . "'";
}

$result = $conn->query($sql);
$viagens = [];

while ($row = $result->fetch_assoc()) {
    $viagens[] = $row;
}

echo json_encode($viagens);
$conn->close();