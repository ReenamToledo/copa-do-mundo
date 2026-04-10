<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seleção</title>
</head>
<body>
    <h1>Nova Seleção</h1>
    <form method="post" action="index.php?action=salvar">
        <p>
            <label>Nome:</label><br>
            <input type="text" name="nome" required>
        </p>
        <p>
            <label>Grupo:</label><br>
            <input type="text" name="grupo" required>
        </p>
        <p>
            <label>Títulos:</label><br>
            <input type="number" name="titulos" required>
        </p>

        <button type="submit">Salvar Seleção</button>
        <a href="index.php">Voltar para a lista</a>
    </form>
</body>
</html>