<?php
include "conexao.php";
session_start();

$cpf = $_POST['cpf'];
$senha_evento_digitada = $_POST['senha_evento'];

// Busca todos os eventos
$sql = "SELECT id, senha_evento FROM eventos";
$resultado = $conn->query($sql);

$evento_encontrado = false;

if ($resultado->num_rows > 0) {
    while ($evento = $resultado->fetch_assoc()) {
        // Verifica se a senha digitada bate com a do evento
        if (password_verify($senha_evento_digitada, $evento['senha_evento'])) {
            $evento_encontrado = true;
            $evento_id = $evento['id'];
            break;
        }
    }
}

if ($evento_encontrado) {
    // Salva o CPF e o evento_id na sessão
    $_SESSION['cpf_temp'] = $cpf;
    $_SESSION['evento_id_temp'] = $evento_id;

    header("Location: ../frontend/completar_cadastro.php");
    exit;
} else {
    echo "Senha do evento inválida!";
}
?>
