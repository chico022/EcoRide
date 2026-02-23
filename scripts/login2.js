document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const formData = new FormData();
            formData.append('email', email);
            formData.append('password', password);

            const response = await fetch('php/login.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            console.log('Resposta:', data); // Para debug
            
            if (data.success) {
                window.location.href = 'projeto.php';
            } else {
                // Se não for sucesso, mostra a mensagem de erro
                alert(data.message);
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao tentar fazer login. Tente novamente.');
        }
    });
});

window.onload = function() {
    // Obter os parâmetros da URL
    const params = new URLSearchParams(window.location.search);
    const error = params.get('error');

    // Verificar se o parâmetro "error" existe
    if (error) {
        let errorMessage = '';

        // Mapear os erros para mensagens amigáveis
        switch (error) {
            case 'emptyinput':
                errorMessage = 'Por favor, preencha todos os campos.';
                break;
            case 'wronglogin':
                errorMessage = 'Email ou senha incorretos. Tente novamente.';
                break;
            case 'stmtfailed':
                errorMessage = 'Ocorreu um erro no servidor. Tente novamente mais tarde.';
                break;
            default:
                errorMessage = 'Ocorreu um erro desconhecido.';
        }

        // Exibir o alerta com a mensagem de erro
        alert(errorMessage);
    }
};