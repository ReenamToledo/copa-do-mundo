<?php
require_once './models/Selecao.php';
require_once './config/Database.php';

class SelecaoController {
    private $db;
    private $selecao;

    public function __construct() {
        // Conexão com o banco
        $database = new Database();
        $this->db = $database->getConnection();

        // Instanciar Model
        $this->selecao = new Selecao($this->db);
    }

    // Listar (index)
    public function index() {
        $selecoes = $this->selecao->read();

        require_once './views/lista.php';
    }

    // Salvar (Create)
    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
            ];

            // Validação
            if (empty($dados['nome']) || empty($dados['grupo'])) {
                header("Location: index.php?status=erro&msg=Preencha todos os campos");
                exit;
            }

            // Salvar no banco
            if ($this->selecao->create($dados)) {
                header("Location: index.php?status=sucesso");
                exit;
            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
                exit;
            }
        }
    }

    // Exibir Formulário de Criação
    public function criar() {
        require_once './views/cadastro.php';
    }

    // Editar (buscar dados)
    public function editar($id) {
        $selecao = $this->selecao->readOne($id);

        if ($selecao) {
            require_once './views/edit.php';
        } else {
            header("Location: index.php?status=erro&msg=Seleção não encontrada");
        }
    }

    // Atualizar (Update)
    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id' => (int) $_POST['id'],
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
            ];

            if ($this->selecao->update($dados)) {
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            } else {
                header("Location: index.php?status=erro&msg=Erro ao atualizar");
            }
        }
    }

    // Deletar
    public function deletar($id) {
        if ($this->selecao->delete($id)) {
            header("Location: index.php?status=sucesso&msg=Excluído!");
        } else {
            header("Location: index.php?status=erro&msg=Erro ao excluir");
        }
    }
}
?>