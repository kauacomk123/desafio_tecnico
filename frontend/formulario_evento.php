<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Evento</title>
</head>
<body>
    <h1>Cadastro de Eventos</h1>
    <form action="../backend/cadastrar_evento.php" method="POST">
        <label>Nome do evento:</label><br>
        <input type="text" name="nome_evento" required><br><br>

        <label>Data do evento:</label><br>
        <input type="date" name="data_evento" required><br><br>

        <label>Localização:</label><br>
        <input type="text" name="localizacao" required><br><br>

        <label>Anfitrião(ões):</label><br>
        <input type="text" name="anfitriao" required><br><br>

        <label>Senha do evento:</label><br>
        <input type="password" name="senha_evento" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
