<?php
session_start();
include '../backend/conexao.php';

if (!isset($_SESSION['convidado_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $convidado_id = $_SESSION['convidado_id'];
    $presente_id = $_POST['presente_id'];
    $forma_pagamento_id = $_POST['forma_pagamento_id'];

    $stmt = $conn->prepare("
        INSERT INTO presentes_escolhidos (convidado_id, presente_id, forma_pagamento_id, data_escolha)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->bind_param("iii", $convidado_id, $presente_id, $forma_pagamento_id);

    if ($stmt->execute()) {
        header("Location: lista_presente.php?sucesso=1");
        exit;
    } else {
        echo "Erro ao reservar presente: " . $stmt->error;
    }
}
