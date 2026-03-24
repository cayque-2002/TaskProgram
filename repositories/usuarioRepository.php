<?php
include_once __DIR__ . '/../config/database.php';

class usuarioRepository {

    public function buscarPorEmail($email) {
    $conn = Database::getConnection();

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function insert($data) {
        $conn = Database::getConnection();

        $stmt = $conn->prepare("
            INSERT INTO usuarios (nome, email, senha, perfilid) 
            VALUES (:nome, :email, :senha, :perfilid)
        ");

        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':senha', $data['senha']);
        $stmt->bindParam(':perfilid', $data['perfilid']);

        $stmt->execute();
    }
}