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
            case 'emailtaken':
                errorMessage = 'O email já está em uso. Tente outro.';
                break;
            case 'phonetaken':
                errorMessage = 'O número de telefone já está em uso.';
                break;
            case 'NIFtaken':
                errorMessage = 'O NIF já está em uso.';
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

document.addEventListener('DOMContentLoaded', function() {
    const signupForm = document.getElementById('signup-form');
    
    signupForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Obter todos os valores do formulário
        const formData = new FormData();
        formData.append('name', document.getElementById('signup-name').value);
        formData.append('phone', document.getElementById('signup-phone').value);
        formData.append('NIF', document.getElementById('signup-NIF').value);
        formData.append('email', document.getElementById('signup-email').value);
        formData.append('password', document.getElementById('signup-password').value);
        formData.append('tipo', document.getElementById('signup-type').value);

        // Validar a confirmação da senha
        const passwordConfirm = document.getElementById('signup-password-confirm').value;
        if (formData.get('password') !== passwordConfirm) {
            alert('As senhas não coincidem!');
            return;
        }

        try {
            const response = await fetch('php/register.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            console.log('Resposta:', data);
            
            if (data.success) {
                alert('Registro realizado com sucesso!');
                window.location.href = 'login.html';
            } else {
                alert(data.message);
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao tentar registrar. Tente novamente.');
        }
    });
});