<?php

include 'services/statusService.php';

$statusService = new StatusService();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $status = $statusService->listarStatus();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $statusService->criar($_POST);
        header("Location: status.php?sucesso=1");
    } catch (Exception $e) {
        echo $e->getMessage();
    }
}