<?php
include "../backend/conexao.php";
session_start();

// Verifica se o CPF temporário está na sessão
if (!isset($_SESSION['cpf_temp'])) {
    // Caso não exista, redireciona para a tela de login
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['cpf_temp'];
$erro = '';
$sucesso = '';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    // Insere os dados no banco de dados
    // Pega o evento_id da sessão
$evento_id = $_SESSION['evento_id_temp'];

// Insere os dados no banco de dados incluindo evento_id
$stmt = $conn->prepare("INSERT INTO convidados (evento_id, cpf, nome, telefone, email) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $evento_id, $cpf, $nome, $telefone, $email);

if ($stmt->execute()) {
    // Remove CPF e evento temporários da sessão
    unset($_SESSION['cpf_temp']);
    unset($_SESSION['evento_id_temp']);

    // Cria sessão com o ID do convidado recém-criado
    $_SESSION['convidado_id'] = $conn->insert_id;

    // Redireciona para a lista de presentes
    header("Location: lista_presentes.php");
    exit;
} else {
    $erro = "Erro ao salvar os dados. Tente novamente: " . $stmt->error;
}

}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Completar Cadastro</title>
</head>
<body>
    <h1>Complete seu cadastro</h1>

    <?php if ($erro) echo "<p style='color:red;'>$erro</p>"; ?>

    <form action="" method="POST">
        <label>Nome completo:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Salvar cadastro</button>
    </form>
</body>
</html>
