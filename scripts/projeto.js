function showDashboard() {
    document.getElementById('dashboard').style.display = 'block';
    document.getElementById('viagem-data').style.display = 'none';
}

function showViagemData() {
    document.getElementById('dashboard').style.display = 'none';
    document.getElementById('viagem-data').style.display = 'block';
}

document.addEventListener('DOMContentLoaded', function() {
    // Carregar todas as viagens ao iniciar a página
    carregarTodasViagens();
});

function carregarTodasViagens() {
    fetch('php/search_viagens.php')
        .then(response => response.json())
        .then(data => {
            renderizarViagens(data);
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao carregar viagens. Por favor, recarregue a página.');
        });
}

function pesquisarViagens() {
    const partida = document.getElementById('partida').value;
    const destino = document.getElementById('destino').value;
    const preco = document.getElementById('preco').value;
    const data = document.getElementById('data').value;

    // Se não há filtros, carrega todas as viagens
    if (!partida && !destino && !preco && !data) {
        carregarTodasViagens();
        return;
    }

    const params = new URLSearchParams({
        partida: partida,
        destino: destino,
        preco: preco,
        data: data
    });

    fetch(`php/search_viagens.php?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            renderizarViagens(data);
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao pesquisar viagens. Por favor, tente novamente.');
        });
}

function renderizarViagens(data) {
    const container = document.getElementById('viagens-container');
    container.innerHTML = '';
    
    if (data.length === 0) {
        container.innerHTML = '<p class="w3-center">Nenhuma viagem encontrada.</p>';
        return;
    }

    data.forEach(viagem => {
        const userType = document.getElementById('profileBtn')?.dataset.userType || '';
        const isLoggedIn = document.getElementById('profileBtn') ? 'true' : 'false';
        
        let reservaForm = '';
        if (isLoggedIn === 'true' && userType === 'passageiro') {
            reservaForm = `
                <form onsubmit="fazerReserva(event, this, ${viagem.id_viagem}, '${viagem.condutor_nif}', '${viagem.origem}', '${viagem.destino}')">
                    <input type="hidden" name="id_viagem" value="${viagem.id_viagem}">
                    <label for="lugares_${viagem.id_viagem}">Número de Lugares:</label>
                    <input type="number" name="lugares" id="lugares_${viagem.id_viagem}" 
                           min="1" max="${viagem.lugares_disponiveis}" value="1" required>
                    <button type="submit" class="w3-button w3-green w3-block">Reservar</button>
                </form>
            `;
        } else if (isLoggedIn === 'false') {
            reservaForm = `<p class="w3-text-grey">Faça <a href="login.html">login</a> como passageiro para reservar.</p>`;
        } else {
            reservaForm = `<p class="w3-text-grey">Apenas passageiros podem reservar viagens.</p>`;
        }

        container.innerHTML += `
            <div class="w3-col m4 w3-margin-bottom">
                <div class="w3-card w3-white">
                    <div class="w3-container">
                        <h4><b>${viagem.origem} → ${viagem.destino}</b></h4>
                        <p><i class="fa fa-calendar"></i> ${viagem.data} | 
                           <i class="fa fa-clock-o"></i> ${viagem.hora}</p>
                        <p><i class="fa fa-user"></i> ${viagem.condutor} | 
                           <i class="fa fa-euro"></i> ${viagem.preco}</p>
                        <p><i class="fa fa-car"></i> Lugares disponíveis: ${viagem.lugares_disponiveis}</p>
                        ${reservaForm}
                    </div>
                </div>
            </div>
        `;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const profileBtn = document.getElementById('profileBtn');
    
    if (profileBtn) {
        // Função para criar o dropdown baseado no tipo de usuário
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
            if (!dropdown) {
                dropdown = createDropdown();
            }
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

function fazerReserva(event, form, id_viagem, condutor_nif, origem, destino) {
    // Previne o comportamento padrão do formulário
    event.preventDefault();
    
    const lugares = form.querySelector('input[name="lugares"]').value;
    
    // Faz a requisição POST para reservas.php
    fetch('reservas.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            'reservar': true,
            'id_viagem': id_viagem,
            'lugares': lugares
        })
    })
    .then(response => response.text())
    .then(data => {
        alert('Reserva realizada com sucesso!');
        // Recarrega as viagens para atualizar os lugares disponíveis
        carregarTodasViagens();
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao fazer reserva. Por favor, tente novamente.');
    });
}