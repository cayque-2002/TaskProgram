<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/../services/usuarioService.php';

$usuarioService = new UsuarioService();
$action = $_GET['action'] ?? null;

switch ($action) {

    case 'criar':
        try {
            $usuarioService->criar($_POST);

            header("Location: ../pages/cadastro.php?sucesso=1");
            exit;

        } catch (Exception $e) {
            header("Location: ../pages/cadastro.php?erro=" . urlencode($e->getMessage()));
            exit;
        }
        break;

    case 'login':
        try {
            $usuario = $usuarioService->login($_POST);

            $_SESSION['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'perfilid' => $usuario['perfilid']
            ];

            header("Location: ../controllers/tarefasController.php?action=listar");
            exit;

        } catch (Exception $e) {
            header("Location: ../pages/login.php?erro=" . urlencode($e->getMessage()));
            exit;
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: ../pages/login.php");
        exit;
        break;

    default:
        echo "Ação inválida";
        break;
}