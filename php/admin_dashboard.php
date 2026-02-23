<?php
include 'abreconexao.php';

$sql_users = "SELECT COUNT(*) AS total_users FROM user";
$sql_passengers = "SELECT COUNT(*) AS total_passengers FROM passageiros";
$sql_condutores = "SELECT COUNT(*) AS total_condutores FROM condutores";
$sql_viagens = "SELECT COUNT(*) AS total_viagens FROM viagem";

$total_users = $conn->query($sql_users)->fetch_assoc()['total_users'];
$total_passengers = $conn->query($sql_passengers)->fetch_assoc()['total_passengers'];
$total_condutores = $conn->query($sql_condutores)->fetch_assoc()['total_condutores'];
$total_viagens = $conn->query($sql_viagens)->fetch_assoc()['total_viagens'];

$sql_viagens_por_destino = "SELECT destino, COUNT(*) AS total_viagens FROM viagem GROUP BY destino";
$viagens_por_destino_result = $conn->query($sql_viagens_por_destino);

$destinos = [];
$viagens_por_destino = [];
while ($row = $viagens_por_destino_result->fetch_assoc()) {
    $destinos[] = $row['destino'];
    $viagens_por_destino[] = $row['total_viagens'];
}

$sql_media_precos = "SELECT AVG(preco) AS media_preco FROM viagem";
$media_preco = $conn->query($sql_media_precos)->fetch_assoc()['media_preco'];
$media_preco_formatada = $media_preco ? number_format($media_preco, 2) : '0.00';

$sql_lugares_disponiveis = "SELECT SUM(lugares_disponiveis) AS total_lugares FROM viagem";
$total_lugares = $conn->query($sql_lugares_disponiveis)->fetch_assoc()['total_lugares'];

$sql_partida_comum = "SELECT origem, COUNT(*) AS total FROM viagem GROUP BY origem ORDER BY total DESC LIMIT 1";
$partida_comum = $conn->query($sql_partida_comum)->fetch_assoc();
$partida_mais_comum = $partida_comum ? htmlspecialchars($partida_comum['origem']) : 'N/A';
$total_partidas = $partida_comum ? $partida_comum['total'] : 0;

$sql_destino_comum = "SELECT destino, COUNT(*) AS total FROM viagem GROUP BY destino ORDER BY total DESC LIMIT 1";
$destino_comum = $conn->query($sql_destino_comum)->fetch_assoc();
$destino_mais_comum = $destino_comum ? htmlspecialchars($destino_comum['destino']) : 'N/A';
$total_destinos = $destino_comum ? $destino_comum['total'] : 0;

$result = [
    "total_users" => $total_users,
    "total_passengers" => $total_passengers,
    "total_condutores" => $total_condutores,
    "total_viagens" => $total_viagens,
    "media_preco" => $media_preco_formatada,
    "total_lugares" => $total_lugares,
    "partida_mais_comum" => $partida_mais_comum,
    "total_partidas" => $total_partidas,
    "destino_mais_comum" => $destino_mais_comum,
    "total_destinos" => $total_destinos,
    "destinos" => $destinos,
    "viagens_por_destino" => $viagens_por_destino
];

header('Content-Type: application/json');
echo json_encode($result);
$conn->close();
?>