<?php
session_start();
include '../backend/conexao.php';

// Busca presentes já escolhidos (sem a coluna formas_pagamento problemática)
$sql = "
    SELECT p.nome AS nome_presente, c.nome AS nome_convidado, p.descricao
    FROM presentes_escolhidos pe
    JOIN presentes p ON pe.presente_id = p.id
    JOIN convidados c ON pe.convidado_id = c.id
";

$result = $conn->query($sql);
?>

<h2>Presentes já reservados</h2>
<ul>
<?php while ($row = $result->fetch_assoc()) { ?>
    <li>
        <strong><?php echo htmlspecialchars($row['nome_presente']); ?></strong> - 
        <?php echo htmlspecialchars($row['descricao']); ?> <br>
        <em>Reservado por: <?php echo htmlspecialchars($row['nome_convidado']); ?></em>
    </li>
<?php } ?>
</ul>
