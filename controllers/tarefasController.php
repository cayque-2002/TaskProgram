<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/../services/tarefasService.php';

$taskService = new TarefasService();
$usuario = $_SESSION['usuario'];

$action = $_GET['action'] ?? null;

switch ($action) {

    case 'listar':
        $tarefas = $taskService->listarTarefas($usuario);
        include_once __DIR__ . '/../pages/taskboard.php';
        break;

    case 'criar':
        try {
            $taskService->criar($usuario, $_POST);

            header("Location: ../pages/taskboard.php?sucesso=1");
            exit;

        } catch (Exception $e) {
            header("Location: ../pages/taskboard.php?erro=" . urlencode($e->getMessage()));
            exit;
        }
        break;
    
    case 'atualizarStatus':
        $taskService->atualizarStatus($usuario, $_POST);
        break;

    default:
        echo "Ação inválida";
        break;
}