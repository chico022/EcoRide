<?php
session_start();
include 'php/abreconexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

// Busca os dados do usuário no banco
$email = $_SESSION["email"];
$sql = "SELECT name, phone, NIF, email FROM user WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil | EcoRide</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .profile-container {
            background-color: #243D25;
            width: 50%;
            margin: auto;
            margin-top: 50px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #FFD700;
        }
        .info-card {
            background: white;
            color: black;
            padding: 10px;
            border-radius: 8px;
            margin: 10px auto;
            display: flex;
            align-items: center;
            justify-content: left;
            width: 80%;
        }
        .info-card input {
            border: none;
            background: none;
            font-size: 16px;
            width: 100%;
        }
        .edit-button, .save-button {
            background-color: #A67B5B;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .edit-button:hover, .save-button:hover {
            background-color: #8B5E3C;
        }

        .button-container {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex; /* Alinha os botões horizontalmente */
            gap: 10px; /* Espaçamento entre os botões */
            z-index: 1000;
        }

        .back-button {
            background-color: #243D25;
            color: white;
            padding: 10px 20px;
            font-size: 1em;
            border-radius: 5px;
            cursor: pointer;
            border: none;
        }


        .back-button:hover {
            background-color: #1E2F1E;
        }
    </style>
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

    
    <div class="profile-container">
        <h3><span id="user-name"><?php echo htmlspecialchars($user['name']); ?></span></h3>
        <img src="images/natureBackground.jpg" alt="Avatar" class="profile-avatar">

        <form id="profileForm">
            <div class="info-card">
                <i class="w3-small w3-opacity">&#128100;</i> 
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name']) ?>" disabled>
            </div>
            <div class="info-card">
                <i class="w3-small w3-opacity">&#9993;</i> 
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
            <div class="info-card">
                <i class="w3-small w3-opacity">&#9742;</i> 
                <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($user['phone']) ?>" disabled>
            </div>
            <div class="info-card">
                <i class="w3-small w3-opacity">&#128179;</i> 
                <input type="text" name="NIF" id="NIF" value="<?= htmlspecialchars($user['NIF']) ?>" disabled>
            </div>

            <button type="button" class="edit-button" id="editButton">Editar</button>
            <button type="submit" class="save-button" id="saveButton" style="display: none;">Salvar</button>
        </form>
    </div>

    <script src="scripts/perfil.js"></script>
</body>
</html>
