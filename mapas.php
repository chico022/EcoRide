<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Mapa de Viagens</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <link rel="stylesheet" href="styles/mapas.css">
</head>
<body>
  <div id="top-bar">
    <span><b>Origem:</b></span>
    <input type="text" id="origemInput" placeholder="Pesquisar origem...">
    <button onclick="pesquisarCidade('origem')">Pesquisar</button>
    <span><b>Destino:</b></span>
    <input type="text" id="destinoInput" placeholder="Pesquisar destino...">
    <button onclick="pesquisarCidade('destino')">Pesquisar</button>
    <label style="margin-left:20px;">Raio origem (km): <input type="number" id="raioOrigem" value="10" min="1" max="100" style="width:60px;"></label>
    <label>Raio destino (km): <input type="number" id="raioDestino" value="10" min="1" max="100" style="width:60px;"></label>
    <span style="font-size:14px;">(Ou clique no mapa para definir origem/destino)</span>
  </div>
  <div id="submit-bar">
    <button id="submeterViagemBtn" onclick="submeterViagem()" disabled>Submeter Viagem</button>
    <span id="infoMsg"></span>
  </div>
  <div id="mapa"></div>
  <div id="viagens-container"></div>
  <!-- Modal para criar viagem -->
  <div id="modalCriarViagem" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
    <form id="formCriarViagem" style="background:#fff; padding:32px 24px; border-radius:10px; min-width:320px; max-width:90vw; display:flex; flex-direction:column; gap:16px;">
      <h2 style="margin-top:0;">Criar Viagem</h2>
      <label>Preço (€): <input type="number" id="precoInput" min="0" step="0.01" required></label>
      <label>Data: <input type="date" id="dataInput" required></label>
      <label>Hora: <input type="time" id="horaInput" required></label>
      <label>Lugares disponíveis: <input type="number" id="lugaresInput" min="1" max="8" required></label>
      <label>Nome da Origem: <input type="text" id="nomeOrigemInput" required></label>
      <label>Nome do Destino: <input type="text" id="nomeDestinoInput" required></label>
      <div style="display:flex; gap:12px; justify-content:flex-end;">
        <button type="button" onclick="fecharModalCriarViagem()" style="background:#ccc; border:none; padding:8px 18px; border-radius:5px;">Cancelar</button>
        <button type="submit" style="background:#388e3c; color:#fff; border:none; padding:8px 18px; border-radius:5px;">Confirmar</button>
      </div>
    </form>
  </div>
  <!-- Modal para mostrar viagens encontradas -->
  <div id="modalViagens" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); z-index:3000; align-items:center; justify-content:center;">
    <div id="viagensModalContent" style="background:#fff; padding:32px 24px; border-radius:10px; min-width:320px; max-width:90vw; max-height:80vh; overflow:auto;">
      <h2 style="margin-top:0;">Viagens Encontradas</h2>
      <div id="listaViagens"></div>
      <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:20px;">
        <button type="button" onclick="fecharModalViagens()" style="background:#ccc; border:none; padding:8px 18px; border-radius:5px;">Fechar</button>
      </div>
    </div>
  </div>
  <script>
    // Passa o tipo de utilizador do PHP para JS
    <?php
      if (isset($_SESSION["tipo"])) {
        echo "window.tipoUtilizador = '" . addslashes($_SESSION["tipo"]) . "';";
      } else {
        echo "window.tipoUtilizador = 'passageiro';";
      }
    ?>
  </script>
  <script src="scripts/mapas.js"></script>
</body>
</html>