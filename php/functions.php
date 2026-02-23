<?php
    function emptyInputSignup($name, $phone, $email, $username, $pwd) {
        $result = null;
        if (empty($name) || empty($email) || empty($username) || empty($pwd) ||  empty($phone)) {
            $result = true;
        } else {
            $result = false;
        }
        return $result;
    }

    function emailExists($conn, $email) {
        $sql = "SELECT * FROM user WHERE email = ?;";
        $stmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception('Erro ao preparar a consulta.');
        }
        
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        
        $resultData = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($resultData)) {
            return $row;
        }
        
        return false;
        
        mysqli_stmt_close($stmt);
    }

    function phoneExists($conn, $phone) {
        $sql = "SELECT * FROM user WHERE phone = ?;";
        $stmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception('Erro ao preparar a consulta.');
        }
        
        mysqli_stmt_bind_param($stmt, "s", $phone);
        mysqli_stmt_execute($stmt);
        
        $resultData = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($resultData)) {
            return $row;
        }
        
        return false;
        
        mysqli_stmt_close($stmt);
    }

    function NIFExists($conn, $NIF) {
        $sql = "SELECT * FROM user WHERE NIF = ?;";
        $stmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception('Erro ao preparar a consulta.');
        }
        
        mysqli_stmt_bind_param($stmt, "s", $NIF);
        mysqli_stmt_execute($stmt);
        
        $resultData = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($resultData)) {
            return $row;
        }
        
        return false;
        
        mysqli_stmt_close($stmt);
    }

    function createUser($conn, $name, $phone, $NIF, $email, $password, $tipo) {
        mysqli_begin_transaction($conn);
        try {
            $sql = "INSERT INTO user (name, phone, NIF, email, password, tipo) VALUES (?, ?, ?, ?, ?, ?);";
            $stmt = mysqli_stmt_init($conn);
            
            if (!mysqli_stmt_prepare($stmt, $sql)) {
                throw new Exception("Erro ao preparar a consulta.");
            }
            
            $hashedPwd = password_hash($password, PASSWORD_DEFAULT);
            
            mysqli_stmt_bind_param($stmt, "ssssss", $name, $phone, $NIF, $email, $hashedPwd, $tipo);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            if ($tipo === "condutor") {
                $sql_condutor = "INSERT INTO condutores (NIF) VALUES (?);";
                $stmt_condutor = mysqli_stmt_init($conn);
                
                if (!mysqli_stmt_prepare($stmt_condutor, $sql_condutor)) {
                    throw new Exception("Erro ao registrar condutor.");
                }
                
                mysqli_stmt_bind_param($stmt_condutor, "s", $NIF);
                mysqli_stmt_execute($stmt_condutor);
                mysqli_stmt_close($stmt_condutor);
            } else if ($tipo === "passageiro") {
                $sql_passageiro = "INSERT INTO passageiros (NIF) VALUES (?);";
                $stmt_passageiro = mysqli_stmt_init($conn);
                
                if (!mysqli_stmt_prepare($stmt_passageiro, $sql_passageiro)) {
                    throw new Exception("Erro ao registrar passageiro.");
                }
                
                mysqli_stmt_bind_param($stmt_passageiro, "s", $NIF);
                mysqli_stmt_execute($stmt_passageiro);
                mysqli_stmt_close($stmt_passageiro);
            }
            
            mysqli_commit($conn);
            return [
                'success' => true,
                'message' => 'Usuário registrado com sucesso!'
            ];
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    function emptyInputLogin($email, $password) {
        $result = null;
        if (empty($email) || empty($password)) {
            $result = true;
        } else {
            $result = false;
        }
        return $result;
    }

    function loginUser($conn, $email, $password) {
        $sql = "SELECT * FROM user WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION["tipo"] = $row["tipo"];
                $_SESSION["email"] = $row["email"]; 
                $_SESSION["name"] = $row["name"];
                $_SESSION["tipo"] = $row["tipo"];
                $_SESSION["NIF"] = $row["NIF"];
                
                return [
                    'success' => true,
                    'message' => 'Login realizado com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Senha incorreta.'
                ];
            }
        }
        
        return [
            'success' => false,
            'message' => 'Usuário não encontrado.'
        ];
    }

    function dd() {
        $args = func_get_args();
        
        echo '<pre style="
            background-color: #1a1a1a;
            color: #4CAF50;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
            line-height: 1.5;
            border: 1px solid #333;
            overflow: auto;
            max-height: 80vh;
        ">';
        
        echo '<div style="padding: 5px; margin-bottom: 10px; background-color: #333; color: #fff; border-radius: 3px;">🔍 DEBUG DUMP</div>';
        
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
        $file = isset($backtrace[0]['file']) ? $backtrace[0]['file'] : 'unknown';
        $line = isset($backtrace[0]['line']) ? $backtrace[0]['line'] : 'unknown';
        
        echo '<div style="padding: 5px; margin-bottom: 10px; font-size: 12px; color: #aaa;">Called from: ' . $file . ' (line ' . $line . ')</div>';
        
        // Processar cada argumento
        foreach ($args as $i => $arg) {
            echo '<div style="border-left: 3px solid #4CAF50; padding-left: 10px; margin-bottom: 10px;">';
            if ($i > 0) {
                echo '<div style="height: 10px;"></div>'; // Espaço entre argumentos
            }
            
            // Verifica se é um objeto ou array antes de chamar var_export
            if (is_object($arg) || is_array($arg)) {
                print_r($arg);
            } else {
                var_export($arg);
            }
            echo '</div>';
        }
        
        echo '</pre>';
        
        // Encerra o script
        die(1);
    }

/**
 * Creates a new notification in the database
 * 
 * @param mysqli $conn Database connection
 * @param array $data Notification data containing:
 *                    - usuario_nif (required)
 *                    - tipo (required)
 *                    - mensagem (required)
 *                    - viagem_id (optional)
 *                    - dados_adicionais (optional)
 * @return array Response with success status and message
 */
function notify($conn, $data) {
    try {
        // Required fields validation
        if (!isset($data['usuario_nif']) || !isset($data['tipo']) || !isset($data['mensagem'])) {
            throw new Exception('Campos obrigatórios faltando');
        }

        $sql = "INSERT INTO notificacoes (
            usuario_nif, 
            tipo, 
            viagem_id, 
            mensagem, 
            dados_adicionais,
            lida, 
            data_criacao
        ) VALUES (?, ?, ?, ?, ?, 0, CURRENT_TIMESTAMP)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception('Erro ao preparar query: ' . $conn->error);
        }

        $stmt->bind_param(
            "isiss",
            $data['usuario_nif'],
            $data['tipo'],
            $data['viagem_id'] ?? null,
            $data['mensagem'],
            $data['dados_adicionais'] ?? null
        );

        if (!$stmt->execute()) {
            throw new Exception('Erro ao criar notificação: ' . $stmt->error);
        }

        return [
            'success' => true,
            'message' => 'Notificação criada com sucesso',
            'id' => $stmt->insert_id
        ];

    } catch (Exception $e) {
        error_log("Erro ao criar notificação: " . $e->getMessage());
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// Example usage:
/*
$notification = notify($conn, [
    'usuario_nif' => 123456788,
    'tipo' => 'reserva',
    'viagem_id' => 15,
    'mensagem' => 'Nova reserva na sua viagem',
    'dados_adicionais' => json_encode(['origem' => 'Porto', 'destino' => 'Lisboa'])
]);

if ($notification['success']) {
    // Notification created successfully
} else {
    // Handle error
}
*/