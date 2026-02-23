<?php
include 'abreconexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_viagem'])) {
    $id_viagem = intval($_POST['id_viagem']);

    $sql = "DELETE FROM viagem WHERE id_viagem = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_viagem);

    if ($stmt->execute()) {
        header("Location: ../admin.php?message=viagem_removida");
    } else {
        header("Location: ../admin.php?error=erro_remover_viagem");
    }

    $stmt->close();
    $conn->close();
    exit();
} else {
    header("Location: ../admin.php?error=invalid_request");
    exit();
}
?>

<?php if (isset($_GET['message']) && $_GET['message'] === 'viagem_removida'): ?>
    <div class="w3-panel w3-green">
        <p>Viagem removida com sucesso!</p>
    </div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="w3-panel w3-red">
        <p>Erro: <?= htmlspecialchars($_GET['error']) ?></p>
    </div>
<?php endif; ?>