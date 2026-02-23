<?php
header('Content-Type: application/json');
include 'abreconexao.php';

// Recebe os dados do JS
$data = json_decode(file_get_contents('php://input'), true);
$origem = $data['origem']; // [lat, lon]
$destino = $data['destino']; // [lat, lon]
$raioOrigem = $data['raioOrigem']; // em km
$raioDestino = $data['raioDestino']; // em km

// Só considerar viagens com coordenadas válidas
$sql = "
SELECT *, 
    (6371 * acos(
        cos(radians(?)) * cos(radians(latitude_o)) * cos(radians(longitude_o) - radians(?)) + 
        sin(radians(?)) * sin(radians(latitude_o))
    )) AS distancia_origem,
    (6371 * acos(
        cos(radians(?)) * cos(radians(latitude_d)) * cos(radians(longitude_d) - radians(?)) + 
        sin(radians(?)) * sin(radians(latitude_d))
    )) AS distancia_destino
FROM viagem
WHERE latitude_o IS NOT NULL AND longitude_o IS NOT NULL 
  AND latitude_d IS NOT NULL AND longitude_d IS NOT NULL
HAVING distancia_origem <= ? AND distancia_destino <= ?
ORDER BY distancia_origem, distancia_destino
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ddddddii", 
    $origem[0], $origem[1], $origem[0],
    $destino[0], $destino[1], $destino[0],
    $raioOrigem, $raioDestino
);
$stmt->execute();
$result = $stmt->get_result();
$viagens = [];
while ($row = $result->fetch_assoc()) {
    $viagens[] = $row;
}
echo json_encode($viagens);