<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="views/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Seleções</title>
</head>
<body>
    <h1>Seleções da Copa</h1>

    <div class="cadastro">
    <p><a class="cadastrar" href="index.php?action=criar">+ Cadastrar Nova Seleção</a></p>
    </div>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupo</th>
                <th>Títulos</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($selecoes as $selecao): ?>
                <tr>
                    <td><?= htmlspecialchars($selecao['nome']) ?></td>
                    <td><?= htmlspecialchars($selecao['grupo']) ?></td>
                    <td><?= htmlspecialchars($selecao['titulos']) ?></td>
                    <td>
                        <a href="index.php?action=editar&id=<?= $selecao['id'] ?>">Editar</a>
                        <a href="index.php?action=deletar&id=<?= $selecao['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>