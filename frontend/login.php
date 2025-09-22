<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Convidado</title>
</head>
<body>
    <h1>Login do Convidado</h1>
    <form action="../backend/login_convidado.php" method="POST">
        <label>CPF:</label><br>
        <input type="text" name="cpf" required><br><br>

        <label>Senha do Evento:</label><br>
        <input type="password" name="senha_evento" required><br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
