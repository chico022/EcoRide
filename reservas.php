<?php
session_start();
include 'php/abreconexao.php';

// Apenas definir Content-Type como JSON se for uma requisição AJAX
if (isset($_POST['reservar']) || (isset($_POST['cancelar']) && isset($_SERVER['HTTP_X_REQUESTED_WITH']))) {
    header('Content-Type: application/json');
} 

// Verificar se o usuário está logado
if (!isset($_SESSION['email']) || $_SESSION['tipo'] !== 'passageiro') {
    if (isset($_POST['reservar'])) {
        // Se for AJAX, retorna JSON
        die(json_encode([
            "success" => false,
            "message" => "Você precisa estar logado como passageiro para fazer reservas."
        ]));
    } else {
        // Se não for AJAX, redireciona
        header("Location: login.html");
        exit();
    }
}

// Processar a reserva
if (isset($_POST['reservar'])) {
    $id_viagem = $_POST['id_viagem'];
    $lugares = $_POST['lugares'];
    $NIF_passageiro = $_SESSION['NIF'];
    $data_reserva = date('Y-m-d');

    try {
        // Iniciar transação
        $conn->begin_transaction();

        // Verificar lugares disponíveis
        $stmt = $conn->prepare("SELECT lugares_disponiveis, condutor FROM viagem WHERE id_viagem = ?");
        $stmt->bind_param("i", $id_viagem);
        $stmt->execute();
        $result = $stmt->get_result();
        $viagem = $result->fetch_assoc();

        if ($viagem['lugares_disponiveis'] < $lugares) {
            throw new Exception("Não há lugares suficientes disponíveis.");
        }

        // Inserir a reserva
        $stmt = $conn->prepare("INSERT INTO reserva (id_viagem, passageiro, data_reserva) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_viagem, $NIF_passageiro, $data_reserva);
        $stmt->execute();

        // Atualizar lugares disponíveis
        $stmt = $conn->prepare("UPDATE viagem SET lugares_disponiveis = lugares_disponiveis - ? WHERE id_viagem = ?");
        $stmt->bind_param("ii", $lugares, $id_viagem);
        $stmt->execute();

        // Commit da transação
        $conn->commit();

        echo json_encode([
            "success" => true,
            "message" => "Reserva realizada com sucesso!"
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }
    exit(); // Importante: sair após completar a requisição AJAX
}

// Cancelar reserva
if (isset($_POST['cancelar'])) {
    $id_reserva = $_POST['id_reserva'];

    // Buscar o ID da viagem associado à reserva
    $stmt = $conn->prepare("SELECT r.id_viagem 
                            FROM reserva r 
                            WHERE r.id_reserva = ?");
    $stmt->bind_param("i", $id_reserva);
    $stmt->execute();
    $result = $stmt->get_result();
    $reserva_info = $result->fetch_assoc();

    if ($reserva_info) {
        $id_viagem = $reserva_info['id_viagem'];

        // Atualizar os lugares disponíveis na viagem (adicionando 1 lugar de volta)
        // Aqui você pode ajustar o número de lugares a ser adicionado, se necessário
        $stmt = $conn->prepare("UPDATE viagem SET lugares_disponiveis = lugares_disponiveis + 1 WHERE id_viagem = ?");
        $stmt->bind_param("i", $id_viagem);
        if (!$stmt->execute()) {
            die("Erro ao atualizar lugares disponíveis: " . $stmt->error);
        }

        // Remover a reserva do banco de dados
        $stmt = $conn->prepare("DELETE FROM reserva WHERE id_reserva = ?");
        $stmt->bind_param("i", $id_reserva);
        if (!$stmt->execute()) {
            die("Erro ao cancelar a reserva: " . $stmt->error);
        }
    }

    // Redirecionar para a página de reservas sem exibir pop-up
    header("Location: reservas.php?success=1");
    exit();
}

// Buscar reservas do passageiro logado
$stmt = $conn->prepare("SELECT r.id_reserva, r.id_viagem, v.origem, v.destino, v.data, v.hora, v.preco, v.lugares_disponiveis 
                        FROM reserva r 
                        JOIN viagem v ON r.id_viagem = v.id_viagem 
                        WHERE r.passageiro = ?");
$stmt->bind_param("i", $_SESSION['NIF']);
$stmt->execute();
$reservas = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>EcoRide - Carpooling</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/reserva.css">
</head>
<body style="background-image: url('images/natureBackground.jpg'); cover-background: no-repeat; background-size: cover;">
    <!-- Navigation Bar -->
    <div class="w3-bar w3-white w3-border-bottom w3-large">
        <a href="aboutus.html" class="w3-bar-item w3-button w3-text-green">
            <b><i class="fa fa-car w3-margin-right"></i>EcoRide</b>
        </a>
        <?php
            if (isset($_SESSION["email"])) {
                echo "<a href='php/logout.php' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Logout</a>";
                echo "<a id='profileBtn' class='w3-bar-item w3-button w3-right w3-text-grey' data-user-type='" . ($_SESSION["tipo"] ?? "passageiro") . "'><i class='fa fa-user'></i> " . htmlspecialchars($_SESSION["name"]) . "</a>";
            } else {
                echo "<a href='login.html' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Login</a>";
                echo "<a href='register.html' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Register</a>";
            }
        ?>
    </div>

<div class="minhas-viagens-container" style="max-width:900px;">

    <?php
    // Reservas futuras
    $stmt = $conn->prepare("SELECT r.id_reserva, r.id_viagem, v.origem, v.destino, v.data, v.hora, v.preco, v.lugares_disponiveis 
                            FROM reserva r 
                            JOIN viagem v ON r.id_viagem = v.id_viagem 
                            WHERE r.passageiro = ? AND v.data >= CURDATE()
                            ORDER BY v.data, v.hora");
    $stmt->bind_param("i", $_SESSION['NIF']);
    $stmt->execute();
    $reservas_futuras = $stmt->get_result();

    // Viagens concluídas
    $stmt = $conn->prepare("SELECT r.id_reserva, r.id_viagem, v.origem, v.destino, v.data, v.hora, v.preco, v.lugares_disponiveis 
                            FROM reserva r 
                            JOIN viagem v ON r.id_viagem = v.id_viagem 
                            WHERE r.passageiro = ? AND v.data < CURDATE()
                            ORDER BY v.data DESC, v.hora DESC");
    $stmt->bind_param("i", $_SESSION['NIF']);
    $stmt->execute();
    $reservas_concluidas = $stmt->get_result();
    ?>

    <!-- Reservas Futuras -->
    <h3 style="color:#257b2f; margin-top:30px;">Reservas Futuras</h3>
    <?php if ($reservas_futuras->num_rows > 0): ?>
        <?php while ($reserva = $reservas_futuras->fetch_assoc()): ?>
            <div class="viagem-card" style="margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <b><?= htmlspecialchars($reserva['origem']) ?> → <?= htmlspecialchars($reserva['destino']) ?></b>
                        <span style="color:#257b2f; margin-left: 10px;"><?= $reserva['data'] ?> <i class="fa fa-clock-o"></i> <?= $reserva['hora'] ?></span>
                    </div>
                    <form method="POST" action="reservas.php" style="margin:0;">
                        <input type="hidden" name="id_reserva" value="<?= $reserva['id_reserva'] ?>">
                        <button type="submit" name="cancelar" class="cancel-button w3-button w3-red w3-small">Cancelar</button>
                    </form>
                </div>
                <div style="margin-top: 8px;">
                    <span><i class="fa fa-euro"></i> <?= htmlspecialchars($reserva['preco']) ?></span> &nbsp;|&nbsp;
                    <span><i class="fa fa-car"></i> Lugares disponíveis: <?= htmlspecialchars($reserva['lugares_disponiveis']) ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="w3-center">Não tem reservas futuras.</p>
    <?php endif; ?>

    <!-- Viagens Concluídas -->
    <h3 style="color:#257b2f; margin-top:40px;">Viagens Concluídas</h3>
    <?php if ($reservas_concluidas->num_rows > 0): ?>
        <?php while ($reserva = $reservas_concluidas->fetch_assoc()): ?>
            <div class="viagem-card" style="margin-bottom: 24px; background: #e8f5e9;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <b><?= htmlspecialchars($reserva['origem']) ?> → <?= htmlspecialchars($reserva['destino']) ?></b>
                        <span style="color:#257b2f; margin-left: 10px;"><?= $reserva['data'] ?> <i class="fa fa-clock-o"></i> <?= $reserva['hora'] ?></span>
                    </div>
                </div>
                <div style="margin-top: 8px;">
                    <span><i class="fa fa-euro"></i> <?= htmlspecialchars($reserva['preco']) ?></span> &nbsp;|&nbsp;
                    <span><i class="fa fa-car"></i> Lugares disponíveis: <?= htmlspecialchars($reserva['lugares_disponiveis']) ?></span>
                </div>
                <?php
                // Verificar se já existe avaliação para esta viagem
                $sql_avaliacao = "SELECT * FROM avaliacoes WHERE id_viagem = ? AND passageiro = ?";
                $stmt2 = $conn->prepare($sql_avaliacao);
                $stmt2->bind_param("is", $reserva['id_viagem'], $_SESSION['NIF']);
                $stmt2->execute();
                $avaliacao = $stmt2->get_result()->fetch_assoc();
                ?>
                <?php if ($avaliacao): ?>
                    <div class="avaliacao-info" style="margin-top:12px;">
                        <b>Avaliação:</b> <?= $avaliacao['rating'] ?> ⭐<br>
                        <b>Comentário:</b> <?= htmlspecialchars($avaliacao['comentario']) ?>
                    </div>
                <?php else: ?>
                    <form class="avaliacao-form" action="php/avaliar_viagem.php" method="POST" style="margin-top:12px;">
                        <input type="hidden" name="id_viagem" value="<?= $reserva['id_viagem'] ?>">
                        <label for="rating">Avaliação:</label>
                        <select name="rating" required>
                            <option value="">Escolha</option>
                            <?php for ($i=1; $i<=5; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> ⭐</option>
                            <?php endfor; ?>
                        </select>
                        <label for="comentario">Comentário:</label>
                        <textarea name="comentario" rows="2" cols="30"></textarea>
                        <button type="submit" class="w3-button w3-green" style="margin-top:8px;">Enviar Avaliação</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="w3-center">Ainda não concluiu nenhuma viagem.</p>
    <?php endif; ?>
</div>

<?php if (isset($_GET['success'])): ?>
<script>
    alert('Reserva realizada com sucesso!');
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileBtn = document.getElementById('profileBtn');
    if (profileBtn) {
        const createDropdown = () => {
            const userType = profileBtn.getAttribute('data-user-type') || 'passageiro';
            const existingDropdown = document.getElementById('profileDropdown');
            if (existingDropdown) existingDropdown.remove();

            const dropdown = document.createElement('div');
            dropdown.id = 'profileDropdown';
            dropdown.className = 'w3-dropdown-content w3-bar-block w3-card-4';
            dropdown.style.position = 'fixed';
            dropdown.style.display = 'none';
            dropdown.style.zIndex = '1000';

            let menuItems = `
                <a href="profile.php" class="w3-bar-item w3-button">
                    <i class="fa fa-id-card" style="width: 20px; text-align: center; margin-right: 8px;"></i> Editar Perfil
                </a>
            `;
            if (userType === 'condutor') {
                menuItems += `
                    <a href="publicar_viagem.php" class="w3-bar-item w3-button">
                        <i class="fa fa-plus-circle" style="width: 20px; text-align: center; margin-right: 8px;"></i> Criar Viagem
                    </a>
                    <a href="boleias.php" class="w3-bar-item w3-button">
                        <i class="fa fa-car" style="width: 20px; text-align: center; margin-right: 8px;"></i> Minhas Viagens
                    </a>
                `;
            } else {
                menuItems += `
                    <a href="reservas.php" class="w3-bar-item w3-button">
                        <i class="fa fa-ticket" style="width: 20px; text-align: center; margin-right: 8px;"></i> Minhas Boleias
                    </a>
                `;
            }
            dropdown.innerHTML = menuItems;
            document.body.appendChild(dropdown);

            const positionDropdown = () => {
                const rect = profileBtn.getBoundingClientRect();
                dropdown.style.top = (rect.bottom) + 'px';
                dropdown.style.right = (window.innerWidth - rect.right) + 'px';
            };
            positionDropdown();
            window.addEventListener('resize', positionDropdown);
            return dropdown;
        };

        let dropdown = null;
        profileBtn.addEventListener('mouseover', () => {
            if (!dropdown) dropdown = createDropdown();
            const rect = profileBtn.getBoundingClientRect();
            dropdown.style.top = (rect.bottom) + 'px';
            dropdown.style.right = (window.innerWidth - rect.right) + 'px';
            dropdown.style.display = 'block';
        });
        profileBtn.addEventListener('mouseout', (event) => {
            if (dropdown && !dropdown.contains(event.relatedTarget)) {
                setTimeout(() => {
                    if (dropdown && !dropdown.matches(':hover')) {
                        dropdown.style.display = 'none';
                    }
                }, 100);
            }
        });
        document.body.addEventListener('mouseover', function(event) {
            if (dropdown && dropdown.contains(event.target)) {
                dropdown.style.display = 'block';
            }
        });
        document.body.addEventListener('mouseout', function(event) {
            if (dropdown && dropdown.contains(event.target) && !profileBtn.contains(event.relatedTarget) && !dropdown.contains(event.relatedTarget)) {
                dropdown.style.display = 'none';
            }
        });
    }
});
</script>
</body>
</html>