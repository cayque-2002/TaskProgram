<?php

function inserirUsuario($conn, $nome) {
    $stmt = $conn->prepare("INSERT INTO usuarios (nome) VALUES (:nome)");
    $stmt->execute(['nome' => $nome]);
}

function listarUsuarios($conn) {
    return $conn->query("SELECT * FROM usuarios");
}

function deletarUsuario($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
}