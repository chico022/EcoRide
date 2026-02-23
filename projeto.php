<?php
    session_start();
    include 'php/abreconexao.php';
    include 'php/functions.php';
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
    <link rel="stylesheet" href="styles/icons.css">
    <script src="scripts/projeto.js"></script>
    <script src="scripts/floating-icons.js"></script>
</head>
<body class="w3-light-grey">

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

<!-- Hero Section -->
<header class="hero">
    <div class="hero-content w3-center w3-text-white">
        <h1 class="w3-xxlarge">Viaje de forma económica e sustentável</h1>
        <p>Encontre uma viagem</p>
        <div class="search-box">
            <input class="w3-input w3-border" type="text" id="partida" placeholder="De">
            <input class="w3-input w3-border" type="text" id="destino" placeholder="Para">
            <input class="w3-input w3-border" type="text" id="preco" placeholder="Preço Máximo">
            <input class="w3-input w3-border" type="date" id="data" placeholder="Data">
            <button onclick="pesquisarViagens()" class="w3-button w3-green w3-block">Pesquisar</button>
        </div>
    </div>
</header>

<!-- Available Rides Section -->
<div class="w3-content w3-padding-32" style="max-width:1100px;">
    <div class="w3-center" style="margin-bottom: 16px;">
        <a href="mapas.php" class="w3-button w3-green w3-round-large" style="font-size:18px; padding:10px 32px;">Mapa</a>
    </div>
    <h3 class="w3-center">Viagens disponíveis</h3>
    <div class="w3-row-padding w3-center">
        <div id="viagens-container">
            <!-- O JavaScript irá preencher este container -->
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="w3-container w3-center w3-padding-16 w3-dark-green">
    <p>EcoRide © 2025 - Compartilhe sua viagem e economize</p>
</footer>

<?php include 'components/floating-icons.php'; ?>

</body>
</html>
