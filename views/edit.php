<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Seleção</title>
</head>
<body>
    <h2>Editar Seleção</h2>

    <form method="POST" action="index.php?action=atualizar">
        <input type="hidden" name="id" value="<?= $selecao['id'] ?>">

        <p>
            Nome: <input type="text" name="nome" value="<?= htmlspecialchars($selecao['nome']) ?>" required>
        </p>
        <p>
            Grupo: <input type="text" name="grupo" value="<?= htmlspecialchars($selecao['grupo']) ?>" required>
        </p>
        <p>
            Títulos: <input type="number" name="titulos" value="<?= htmlspecialchars($selecao['titulos']) ?>" required>
        </p>

        <button type="submit">Salvar Alterações</button>  
    </form> 
</body>
</html>