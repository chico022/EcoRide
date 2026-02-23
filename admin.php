<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Administração | EcoRide</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        div#user-data, div#trip-data { margin-left: 220px; }
        body { background-color: #f4f4f4; font-family: Arial, sans-serif; }
        .sidebar { width: 200px; position: fixed; left: 0; top: 0; height: 100%; background-color: #243D25; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 10px; text-decoration: none; }
        .sidebar a:hover { background-color: #1E2F1E; }
        .content { margin-left: 220px; padding: 20px; }
        .stats-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); display: inline-block; width: 20%; margin: 10px; }
        .user-list, .trip-list { display: none; }
        .search-container { margin-bottom: 20px; }
        .search-container input { padding: 10px; width: 100%; font-size: 16px; border-radius: 5px; border: 1px solid #ccc; }
    </style>
    <script>
        function showUserData() {
            $('#dashboard').hide();
            $('#user-data').show();
            $('#trip-data').hide();
        }
        function showDashboard() {
            $('#dashboard').show();
            $('#user-data').hide();
            $('#trip-data').hide();
        }
        function showTripData() {
            $('#dashboard').hide();
            $('#user-data').hide();
            $('#trip-data').show();
        }

        // AJAX para dashboard
        $(document).ready(function() {
            showDashboard();
            $.getJSON('php/admin_dashboard.php', function(data) {
                $('#dashboard').html(`
                    <h2>Painel de Administração</h2>
                    <h3>Resumo da Plataforma</h3>
                    <div class="stats-card"><h3>👤 Utilizadores</h3><p><b>${data.total_users}</b></p></div>
                    <div class="stats-card"><h3>🚶 Passageiros</h3><p><b>${data.total_passengers}</b></p></div>
                    <div class="stats-card"><h3>🚗 Condutores</h3><p><b>${data.total_condutores}</b></p></div>
                    <div class="stats-card"><h3>📍 Viagens</h3><p><b>${data.total_viagens}</b></p></div>
                    <div class="stats-card"><h3>💰 Média de Preços</h3><p><b>${data.media_preco} €</b></p></div>
                    <div class="stats-card"><h3>🪑 Lugares Disponíveis</h3><p><b>${data.total_lugares}</b></p></div>
                    <div class="stats-card"><h3>🚏 Partida Mais Comum</h3><p><b>${data.partida_mais_comum}</b> (${data.total_partidas} viagens)</p></div>
                    <div class="stats-card"><h3>📍 Destino Mais Comum</h3><p><b>${data.destino_mais_comum}</b> (${data.total_destinos} viagens)</p></div>
                    <h3>📍 Viagens por Destino</h3>
                    <table class="w3-table w3-bordered w3-striped">
                        <tr><th>Destino</th><th>Total de Viagens</th></tr>
                        ${data.destinos.map((dest, i) => `<tr><td>${dest}</td><td>${data.viagens_por_destino[i]}</td></tr>`).join('')}
                    </table>
                    <canvas id="viagensPorDestinoChart" width="400" height="200"></canvas>
                `);
                // Gráfico
                const ctx = document.getElementById('viagensPorDestinoChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.destinos,
                        datasets: [{
                            label: 'Número de Viagens',
                            data: data.viagens_por_destino,
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {scales: {y: {beginAtZero: true}}}
                });
            });

            // AJAX para utilizadores
            $.getJSON('php/admin_users.php', function(users) {
                let rows = users.map(u => `
                    <tr>
                        <td><img src="images/natureBackground.jpg" width="50" height="50" style="border-radius: 50%;"></td>
                        <td>${u.name}</td>
                        <td>${u.email}</td>
                        <td>${u.phone}</td>
                        <td>${u.NIF}</td>
                    </tr>
                `).join('');
                $('#userTable tbody').html(rows);
            });

            // AJAX para viagens
            $.getJSON('php/admin_viagens.php', function(viagens) {
                let rows = viagens.map(v => `
                    <tr>
                        <td>${v.id_viagem}</td>
                        <td>${v.origem}</td>
                        <td>${v.destino}</td>
                        <td>${v.preco}</td>
                        <td>${v.data}</td>
                        <td>${v.hora}</td>
                        <td>${v.condutor}</td>
                        <td>${v.lugares_disponiveis}</td>
                        <td>
                            <form method="POST" action="php/remove_viagem.php" style="display: inline;">
                                <input type="hidden" name="id_viagem" value="${v.id_viagem}">
                                <button type="submit" class="w3-button w3-red">Remover</button>
                            </form>
                        </td>
                    </tr>
                `).join('');
                $('#tripTable tbody').html(rows);
            });
        });

        // Pesquisa utilizadores
        function searchUsers() {
            var input = document.getElementById("searchInput");
            var filter = input.value.toUpperCase();
            var table = document.getElementById("userTable");
            var rows = table.getElementsByTagName("tr");
            for (var i = 1; i < rows.length; i++) {
                var tds = rows[i].getElementsByTagName("td");
                var match = false;
                for (var j = 1; j < tds.length; j++) {
                    if (tds[j] && tds[j].textContent.toUpperCase().indexOf(filter) > -1) {
                        match = true;
                    }
                }
                rows[i].style.display = match ? "" : "none";
            }
        }
        window.searchUsers = searchUsers;
    </script>
</head>
<body>
<div class="sidebar">
    <h2>EcoRide</h2>
    <a href="#" onclick="showDashboard()">📊 Dashboard</a>
    <a href="#" onclick="showUserData()">👥 User Data</a>
    <a href="#" onclick="showTripData()">🚌 Viagens</a>
</div>
<div class="content">
    <div id="dashboard"></div>
    <div id="user-data" class="user-list">
        <h2>Lista de Utilizadores</h2>
        <div class="search-container">
            <input type="text" id="searchInput" onkeyup="searchUsers()" placeholder="Pesquisar utilizadores...">
        </div>
        <table id="userTable" class="w3-table w3-bordered w3-striped">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>NIF</th>
                </tr>
            </thead>
            <tbody>
                <!-- AJAX preenche aqui -->
            </tbody>
        </table>
    </div>
    <div id="trip-data" class="trip-list">
        <h2>Lista de Viagens</h2>
        <table id="tripTable" class="w3-table w3-bordered w3-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Origem</th>
                    <th>Destino</th>
                    <th>Preço</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Condutor</th>
                    <th>Lugares Disponíveis</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- AJAX preenche aqui -->
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
