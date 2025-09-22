<?php
$servidor = "localhost";
$usuario = "root";       
$senha = "password";    
$banco = "teste_conexao";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
} else {
    echo "Conectado com sucesso!";
}
?>
