<?php
session_start();
include 'php/abreconexao.php';
include 'php/functions.php';

if (!isset($_SESSION['email'])) {
    header("Location:  php/login.php");
    exit();
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $origem = trim($_POST['origem']);
    $destino = trim($_POST['destino']);
    $partida = $_POST['partida']; // Formato esperado: 2023-05-25T14:30
    $preco = floatval($_POST['preco']);
    $lugares = intval($_POST['lugares']);
    $condutor_NIF = $_SESSION['NIF'];

    if (empty($origem) || empty($destino) || empty($partida) || $preco <= 0 || $lugares <= 0) {
        $mensagem = "Preencha todos os campos corretamente.";
    } else {
        // Separar a data e hora do valor datetime-local
        $datetime = new DateTime($partida);
        $data = $datetime->format('Y-m-d'); // Formato para MySQL DATE
        $hora = $datetime->format('H:i:s'); // Formato para MySQL TIME
        
        $stmt = $conn->prepare("INSERT INTO viagem (origem, destino, data, hora, preco, lugares_disponiveis, condutor)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdii", $origem, $destino, $data, $hora, $preco, $lugares, $condutor_NIF);

        if ($stmt->execute()) {
            header("Location: boleias.php?sucesso=1");
            exit();
        } else {
            $mensagem = "Erro ao publicar viagem: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Viagem</title>
    <link rel="stylesheet" href="styles/publicar_viagens.css">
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
        <h1>Publicar Nova Viagem</h1>

        <?php if ($mensagem): ?>
            <div class="mensagem-erro"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Origem:
                <input type="text" name="origem" required>
            </label>

            <label>Destino:
                <input type="text" name="destino" required>
            </label>

            <label>Data e Hora de Partida:
                <input type="datetime-local" name="partida" required>
            </label>

            <label>Preço (€):
                <input type="number" name="preco" step="0.01" required>
            </label>

            <label>Lugares Disponíveis:
                <input type="number" name="lugares" required>
            </label>

            <button type="submit">Publicar Viagem</button>
        </form>
    </div>
</body>
</html>
