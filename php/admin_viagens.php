<?php
include 'abreconexao.php';
$sql_viagens = "SELECT id_viagem, origem, destino, preco, data, hora, condutor, lugares_disponiveis FROM viagem";
$viagens = $conn->query($sql_viagens);

$result = [];
while($row = $viagens->fetch_assoc()) {
    $result[] = $row;
}
header('Content-Type: application/json');
echo json_encode($result);
$conn->close();
?>