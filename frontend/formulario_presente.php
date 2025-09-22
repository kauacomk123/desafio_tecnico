<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Presente</title>
</head>
<body>
    <h1>Cadastro de Presente</h1>
    <form action="../backend/cadastrar_presente.php" method="POST" enctype="multipart/form-data">
        <label>Evento:</label><br>
        <input type="number" name="evento_id" placeholder="ID do evento" required><br><br>

        <label>Nome do presente:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Preço:</label><br>
        <input type="number" step="0.01" name="preco" required><br><br>

        <label>Limite máximo:</label><br>
        <input type="number" name="limite_maximo" required><br><br>

        <label>Categoria:</label><br>
        <input type="text" name="categoria" required><br><br>

        <label>Imagem do presente:</label><br>
        <input type="file" name="imagem" accept="image/*" required><br><br>

        <label>Tipo de pagamento:</label><br>
        <select name="tipo_pagamento" required>
            <option value="pix">Pix</option>
            <option value="link">Link</option>
            <option value="entrega">Entrega</option>
            <option value="cartao">Cartão de Crédito</option>
        </select><br><br>

        <button type="submit">Cadastrar Presente</button>
    </form>
</body>
</html>
