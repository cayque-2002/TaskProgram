<?php
include_once __DIR__ . '/../config/database.php';

class StatusRepository {

    public function listar() {
        $conn = Database::getConnection();

        $stmt = $conn->query("SELECT id, descricao, data_criacao FROM status");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            INSERT INTO status (descricao) 
            VALUES (:descricao)
        ");

        $stmt->bindParam(':descricao', $data['descricao']);
        $stmt->execute();
    }
}