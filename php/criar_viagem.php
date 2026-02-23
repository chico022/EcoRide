<?php
header('Content-Type: application/json');
session_start();
include 'abreconexao.php';
include 'functions.php';

if (!isset($_SESSION['NIF']) || $_SESSION['tipo'] !== 'condutor') {
    echo json_encode(['sucesso' => false, 'erro' => 'Não autorizado']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

$origem = trim($data['origem']);
$destino = trim($data['destino']);
$preco = floatval($data['preco']);
$data_mysql = $data['data'];
$hora_mysql = $data['hora'];
$lugares = intval($data['lugares']);
$latitude_o = $data['latitude_o'];
$longitude_o = $data['longitude_o'];
$latitude_d = $data['latitude_d'];
$longitude_d = $data['longitude_d'];
$condutor_NIF = $_SESSION['NIF'];

$stmt = $conn->prepare("INSERT INTO viagem (
    id_viagem, preco, data, hora, origem, destino, condutor, 
    lugares_disponiveis, latitude_o, longitude_o, latitude_d, longitude_d
) VALUES (
    NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)");

$stmt->bind_param(
    "dssssiidddd",
    $preco,
    $data_mysql,
    $hora_mysql,
    $origem,
    $destino,
    $condutor_NIF,
    $lugares,
    $latitude_o,
    $longitude_o,
    $latitude_d,
    $longitude_d
);

$result = $stmt->execute();
echo json_encode(['sucesso' => $result]);