<?php
include 'abreconexao.php';
$sql_user_data = "SELECT NIF, name, email, phone, foto_de_perfil FROM user";
$user_data = $conn->query($sql_user_data);

$result = [];
while($row = $user_data->fetch_assoc()) {
    $result[] = $row;
}
header('Content-Type: application/json');
echo json_encode($result);
$conn->close();
?>