<?php
class Selecao {
    private $conn;
    private $table = "selecoes";

    public function __construct($db){
        $this->conn = $db;
    }

    // Read (listar)
    public function read(){
        $query = "SELECT * FROM " . $this->table . " ORDER BY nome ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create (salvar)
    public function create($dados){
        $query = "INSERT INTO " . $this->table . " (nome, grupo, titulos) 
                  VALUES (:nome, :grupo, :titulos)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':grupo', $dados['grupo']);
        $stmt->bindParam(':titulos', $dados['titulos']);

        return $stmt->execute();
    }

    // Update
    public function update($dados){
        $query = "UPDATE " . $this->table . "
                  SET nome = :nome, grupo = :grupo, titulos = :titulos
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':grupo', $dados['grupo']);
        $stmt->bindParam(':titulos', $dados['titulos']);
        $stmt->bindParam(':id', $dados['id']);

        return $stmt->execute();
    }

    // Read one (por ID)
    public function readOne($id){
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Delete
    public function delete($id){
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);

        return $stmt->execute();
    }
}
?>