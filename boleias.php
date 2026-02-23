<?php
session_start();
include_once './php/abreconexao.php';

if (!isset($_SESSION['NIF'])) {
    header("Location: login.html");
    exit();
}

$NIF = $_SESSION['NIF'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_viagem'])) {
    $id_viagem = $_POST['id_viagem'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];
    $origem = $_POST['origem'];
    $destino = $_POST['destino'];
    $preco = $_POST['preco'];
    $lugares = $_POST['lugares_disponiveis'];

    $stmt = $conn->prepare("UPDATE viagem SET data=?, hora=?, origem=?, destino=?, preco=?, lugares_disponiveis=? WHERE id_viagem=? AND condutor=?");
    $stmt->bind_param("ssssdiii", $data, $hora, $origem, $destino, $preco, $lugares, $id_viagem, $NIF);
    $stmt->execute();
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM viagem WHERE condutor = ?");
$stmt->bind_param("i", $NIF);
$stmt->execute();
$result = $stmt->get_result();

$viagens = [];
while ($row = $result->fetch_assoc()) {
    $viagens[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minhas Viagens</title>
    <link rel="stylesheet" href="boleias.css">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<script>
        function showDashboard() {
            document.getElementById('dashboard').style.display = 'block';
            document.getElementById('viagem-data').style.display = 'none';
        }

        function showViagemData() {
            document.getElementById('dashboard').style.display = 'none';
            document.getElementById('viagem-data').style.display = 'block';
        }

        // Função para filtrar as viagens com base no texto da pesquisa
        function pesquisarViagens() {
            var partida = document.getElementById('partida').value;
            var destino = document.getElementById('destino').value;

            // Redireciona a página para aplicar os filtros de pesquisa
            window.location.href = '?partida=' + encodeURIComponent(partida) + '&destino=' + encodeURIComponent(destino);
        }

        document.addEventListener('DOMContentLoaded', function() {
    // Verificar se o elemento profileBtn existe
    const profileBtn = document.getElementById('profileBtn');
    
    if (profileBtn) {
        // Função para criar o dropdown baseado no tipo de usuário
        const createDropdown = () => {
            // Obter o tipo de usuário do atributo data
            const userType = profileBtn.getAttribute('data-user-type') || 'passageiro';
            
            // Remover qualquer dropdown existente antes de criar um novo
            const existingDropdown = document.getElementById('profileDropdown');
            if (existingDropdown) existingDropdown.remove();
            
            // Criar o container do dropdown
            const dropdown = document.createElement('div');
            dropdown.id = 'profileDropdown';
            dropdown.className = 'w3-dropdown-content w3-bar-block w3-card-4';
            
            // Estilos para posicionar o dropdown
            dropdown.style.position = 'fixed';
            dropdown.style.display = 'none';
            dropdown.style.zIndex = '1000';
            
            // Definir os itens do menu com base no tipo de usuário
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
            
            // Adicionar o dropdown ao body
            document.body.appendChild(dropdown);
            
            // Função para posicionar o dropdown abaixo do botão
            const positionDropdown = () => {
                const rect = profileBtn.getBoundingClientRect();
                dropdown.style.top = (rect.bottom) + 'px';
                dropdown.style.right = (window.innerWidth - rect.right) + 'px';
            };
            
            // Posicionar o dropdown inicialmente
            positionDropdown();
            
            // Reposicionar o dropdown quando a janela é redimensionada
            window.addEventListener('resize', positionDropdown);
            
            return dropdown;
        };
        
        let dropdown = null;
        
        // Mostrar o dropdown ao passar o mouse sobre o botão
        profileBtn.addEventListener('mouseover', () => {
            if (!dropdown) {
                dropdown = createDropdown();
            }
            const rect = profileBtn.getBoundingClientRect();
            dropdown.style.top = (rect.bottom) + 'px';
            dropdown.style.right = (window.innerWidth - rect.right) + 'px';
            dropdown.style.display = 'block';
        });
        
        // Esconder o dropdown quando o mouse sai do botão
        profileBtn.addEventListener('mouseout', (event) => {
            if (dropdown && !dropdown.contains(event.relatedTarget)) {
                setTimeout(() => {
                    if (dropdown && !dropdown.matches(':hover')) {
                        dropdown.style.display = 'none';
                    }
                }, 100);
            }
        });
        
        // Lidar com o mouseenter e mouseleave no dropdown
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
<body>
    <!-- Navigation Bar -->
    <div class="w3-bar w3-white w3-border-bottom w3-large">
        <a href="aboutus.html" class="w3-bar-item w3-button w3-text-green"><b><i class="fa fa-car w3-margin-right"></i>EcoRide</b></a>
        <?php
            if (isset($_SESSION["email"])) {
                echo "<a href='php/logout.php' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Logout</a>";
                echo "<a id='profileBtn' class='w3-bar-item w3-button w3-right w3-text-grey' data-user-type='" . ($_SESSION["tipo"] ?? "passageiro") . "'><i class='fa fa-user'></i> " . ($_SESSION["name"]) . "</a>";
            } else {
                echo "<a href='login.html' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Login</a>";
                echo "<a href='register.html' class='w3-bar-item w3-button w3-right w3-text-grey'><i class='fa fa-user'></i> Register</a>";
            }
        ?>
    </div>
    <div class="container">
        <h1>As minhas boleias</h1>



        <?php foreach ($viagens as $viagem): ?>
            <div class="viagem-card">
                <div class="viagem-header">
                    <span class="viagem-data"><?= date("l, j F", strtotime($viagem['data'])) ?></span>
                </div>
                <div class="viagem-detalhes">
                    <div class="horario">

                        <p><strong>Hora: </strong><?= substr($viagem['hora'], 0, 5) ?> </p>

                        <p><strong>Partida: </strong> <?= htmlspecialchars($viagem['origem']) ?> </p>

                        <p><strong>Destino: </strong> <?= htmlspecialchars($viagem['destino']) ?> </p>
                    </div>
                   
                    <p><strong>Lugares disponíveis:</strong> <?= $viagem['lugares_disponiveis'] ?> | <strong>Preço:</strong> <?= $viagem['preco'] ?>€</p>
                </div>
                <div class="viagem-actions">
                    <form method="POST">
                        <input type="hidden" name="id_viagem" value="<?= $viagem['id_viagem'] ?>">
                        <input type="date" name="data" value="<?= $viagem['data'] ?>">
                        <input type="time" name="hora" value="<?= $viagem['hora'] ?>">
                        <input type="text" name="origem" value="<?= $viagem['origem'] ?>">
                        <input type="text" name="destino" value="<?= $viagem['destino'] ?>">
                        <input type="number" step="0.01" name="preco" value="<?= $viagem['preco'] ?>">
                        <input type="number" name="lugares_disponiveis" value="<?= $viagem['lugares_disponiveis'] ?>">
                        <button type="submit" name="atualizar_viagem">Atualizar</button>
                    </form>
                </div>
                <div class="reserva-lista">
                    <h4>Passageiros</h4>
                    <ul>
                    <?php
                        $stmt = $conn->prepare("
                            SELECT r.*, u.name 
                            FROM reserva r
                            JOIN passageiros p ON r.passageiro = p.NIF
                            JOIN user u ON u.NIF = p.NIF
                            WHERE r.id_viagem = ?
                        ");
                        $stmt->bind_param("i", $viagem['id_viagem']);
                        $stmt->execute();
                        $res = $stmt->get_result();

                        if ($res->num_rows > 0):
                            while ($reserva = $res->fetch_assoc()):
                    ?>
                        <li><?= htmlspecialchars($reserva['name']) ?> - <?= $reserva['data_reserva'] ?></li>
                    <?php
                            endwhile;
                        else:
                            echo "<li>Sem reservas</li>";
                        endif;
                        $stmt->close();
                    ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
