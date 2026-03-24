<?php

include 'services/esforcoService.php';

$esforcoService = new EsforcoService();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $esforcos = $esforcoService->listarEsforcos();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $perfilService->criar($_POST);
        header("Location: esforco.php?sucesso=1");
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}