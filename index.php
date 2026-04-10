<?php

require_once "./controllers/SelecaoController.php";

$app = new SelecaoController();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

// (salvar / atualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($action === 'atualizar') {
        $app->atualizarDados();
    } else {
        $app->salvar(); // Salvar dados no banco 
    }
} else {

    switch ($action) {

        case 'criar':
            require_once './views/create.php'; // mostrar formulário
            break;

        case 'editar':
            $app->editar($id);
            break;

        case 'deletar':
            $app->deletar($id);
            break;

        default:
            $app->index();
            break;
    }
}
?>