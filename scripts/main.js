// Login handling
async function handleLogin(event) {
    event.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);

        // Corrigindo o caminho para login.php
        const response = await fetch('../php/login.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        console.log('Resposta:', data); // Para debug

        if (data.success) {
            window.location.href = '../projeto.php'; // Corrigindo o caminho do redirecionamento
        } else {
            alert(data.message || 'Erro ao fazer login. Verifique suas credenciais.');
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao tentar fazer login. Tente novamente.');
    }
}

// Viagens handling
async function pesquisarViagens() {
    const partida = document.getElementById('partida').value;
    const destino = document.getElementById('destino').value;
    const preco = document.getElementById('preco').value;
    const data = document.getElementById('data').value;

    try {
        const params = new URLSearchParams({
            partida: partida,
            destino: destino,
            preco: preco,
            data: data
        });

        const response = await fetch(`php/search_viagens.php?${params.toString()}`);
        const data = await response.json();
        renderizarViagens(data);
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao pesquisar viagens. Por favor, tente novamente.');
    }
}

function renderizarViagens(data) {
    const container = document.getElementById('viagens-container');
    container.innerHTML = '';
    
    if (data.length === 0) {
        container.innerHTML = '<p class="w3-center">Nenhuma viagem encontrada.</p>';
        return;
    }

    data.forEach(viagem => {
        // ...existing viagem rendering code...
    });
}

// Initialize page based on current path
document.addEventListener('DOMContentLoaded', function() {
    const path = window.location.pathname;
    
    if (path.includes('projeto.php')) {
        carregarTodasViagens();
    }
    
    // Add other initializations as needed
});

// Utility functions
function formatDate(date) {
    return new Date(date).toLocaleDateString('pt-PT');
}

function formatPrice(price) {
    return new Intl.NumberFormat('pt-PT', { 
        style: 'currency', 
        currency: 'EUR' 
    }).format(price);
}