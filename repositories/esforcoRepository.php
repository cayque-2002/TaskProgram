<?php
include_once __DIR__ . '/../config/database.php';

class EsforcoRepository {

    public function listar() {
        $conn = Database::getConnection();

        $stmt = $conn->query("SELECT id, descricao, data_criacao FROM esforcostarefas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            INSERT INTO esforcostarefas (descricao) 
            VALUES (:descricao)
        ");

        $stmt->bindParam(':descricao', $data['descricao']);
        $stmt->execute();
    }
}