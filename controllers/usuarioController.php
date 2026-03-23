<?php

include_once __DIR__ . '/../services/usuarioService.php';

$usuarioService = new UsuarioService();

try {
    $usuarioService->criar($_POST);

    header("Location: ../pages/cadastro.php?sucesso=1");
    exit;

} catch (Exception $e) {

    header("Location: ../pages/cadastro.php?erro=" . urlencode($e->getMessage()));
    exit;
}