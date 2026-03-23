<?php
include_once __DIR__ . '/../config/database.php';

class PerfilRepository {

    public function listar() {
        $conn = Database::getConnection();

        $stmt = $conn->query("SELECT id, descricao FROM perfil");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            INSERT INTO perfil (descricao) 
            VALUES (:descricao)
        ");

        $stmt->bindParam(':descricao', $data['descricao']);
        $stmt->execute();
    }
}