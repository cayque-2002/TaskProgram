<?php

include 'services/perfilService.php';

$perfilService = new PerfilService();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $perfis = $perfilService->listarPerfis();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $perfilService->criar($_POST);
        header("Location: index.php?sucesso=1");
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}