<?php
include "conexao.php";

// Pegando dados do formulário
$evento_id     = $_POST['evento_id'];
$nome          = $_POST['nome'];
$preco         = $_POST['preco'];
$limite_maximo = $_POST['limite_maximo'];
$categoria     = $_POST['categoria'];
$tipo_pagamento = $_POST['tipo_pagamento'];

// Upload da imagem
$diretorio = "../uploads/";
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0777, true);
}

$nome_arquivo = time() . "_" . basename($_FILES["imagem"]["name"]);
$caminho = $diretorio . $nome_arquivo;

if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $caminho)) {
    // Inserindo no banco
    $sql = "INSERT INTO presentes (evento_id, nome, preco, limite_maximo, categoria, imagem, tipo_pagamento) 
            VALUES ('$evento_id', '$nome', '$preco', '$limite_maximo', '$categoria', '$nome_arquivo', '$tipo_pagamento')";

    if ($conn->query($sql) === TRUE) {
        echo "Presente cadastrado com sucesso!";
        echo "<br><a href='../frontend/formulario_presente.php'>Voltar</a>";
    } else {
        echo "Erro ao cadastrar presente: " . $conn->error;
    }
} else {
    echo "Erro no upload da imagem.";
}

$conn->close();
?>
