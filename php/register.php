<?php
//header('Content-Type: application/json');
// Incluir o arquivo de conexão com o banco de dados
include 'abreconexao.php';



// Verificar se a requisição é do tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Receber os dados do formulário
        $name = isset($_POST["name"]) ? $_POST["name"] : '';
        $phone = isset($_POST["phone"]) ? $_POST["phone"] : '';
        $NIF = isset($_POST["NIF"]) ? $_POST["NIF"] : '';
        $email = isset($_POST["email"]) ? $_POST["email"] : '';
        $password = isset($_POST["password"]) ? $_POST["password"] : '';
        $tipo = isset($_POST["tipo"]) ? $_POST["tipo"] : '';

        require_once 'functions.php';
        
        // Validar os dados recebidos (exemplo básico)
        if (emptyInputSignup($name, $phone, $NIF, $email, $password) !== false) {
            throw new Exception('Por favor, preencha todos os campos.');
        }

        if (emailExists($conn, $email) !== false) {
            throw new Exception('Este email já está em uso.');
        }

        if (phoneExists($conn, $phone) !== false) {
            throw new Exception('Este número de telefone já está em uso.');
        }

        if (NIFExists($conn, $NIF) !== false) {
            throw new Exception('Este NIF já está em uso.');
        }

        createUser($conn, $name, $phone, $NIF, $email, $password, $tipo);
        
        echo json_encode([
            'success' => true,
            'message' => 'Usuário registrado com sucesso!'
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
    exit();
} else {
    // Se não for uma requisição POST
    header("Location: ../projeto.php");
}
?>
