<?php
include_once __DIR__ . '/../config/database.php';

class tarefasRepository {

    public function listarTodas() {
        $conn = Database::getConnection();

        $stmt = $conn->query("SELECT * FROM tarefas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorUsuario($usuarioId) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("SELECT * FROM tarefas WHERE usuarioid = :id");
        $stmt->bindParam(':id', $usuarioId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $statusId) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("UPDATE tarefas SET statusid = :status WHERE id = :id");
        $stmt->bindParam(':status', $statusId);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function insert($data) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            INSERT INTO tarefas (titulo, descricao, usuarioid, statusid, esforcoid, tempo_gasto ) 
            VALUES (:titulo, :descricao, :usuarioid, :statusid, :esforcoid, :tempo_gasto)
        ");

        $stmt->bindParam(':titulo', $data['titulo']);
        $stmt->bindParam(':descricao', $data['descricao']);
        $stmt->bindParam(':usuarioid', $data['usuarioid']);
        $stmt->bindParam(':statusid', $data['statusid']);
        $stmt->bindParam(':esforcoid', $data['esforcoid']);
        $stmt->bindParam(':tempo_gasto', $data['tempo_gasto']);

        $stmt->execute();
    }
}
